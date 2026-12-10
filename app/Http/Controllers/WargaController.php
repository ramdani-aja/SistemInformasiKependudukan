<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Keluarga;
use App\Models\Komplek;
use App\Models\Rumah;
use App\Models\Warga;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Yajra\DataTables\Facades\DataTables;

class WargaController extends Controller
{
    private const EXPORT_SECTIONS = [
        'Data Pribadi' => [
            'ID Warga',
            'NIK',
            'Nama Lengkap',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Agama',
            'Nomor HP',
            'Alamat Warga',
            'Status Perkawinan',
            'Hubungan Keluarga',
            'Asal Warga',
            'Asal Daerah',
            'Tahun Mulai Tinggal',
        ],
        'Data Keluarga' => [
            'Nomor KK',
            'Nama Kepala Keluarga',
            'Anggota Keluarga',
        ],
        'Data Rumah dan Komplek' => [
            'Nama Komplek',
            'Nomor Rumah',
            'Alamat Rumah',
            'Latitude',
            'Longitude',
        ],
        'Dokumen' => [
            'Dokumen Warga',
            'Dokumen Keluarga',
            'Dokumen KK Tersimpan',
        ],
        'Informasi Tambahan' => [
            'Dibuat Pada',
            'Diperbarui Pada',
        ],
    ];

    // Menampilkan semua data warga
    public function index(Request $request)
    {
        $isAdmin = $request->user()?->role === 'admin';

        if ($isAdmin) {
            return view('admin.data-warga.data-warga');
        }

        $query = Warga::query()
            ->select(['id', 'keluarga_id', 'nama', 'jenis_kelamin'])
            ->with([
                'keluarga:id,rumah_id',
                'keluarga.rumah:id,komplek_id',
                'keluarga.rumah.komplek:id,nama_komplek',
            ]);

        if (in_array($request->query('komplek'), ['E1', 'E2', 'E3'])) {
            $kode = $request->query('komplek');

            $query->whereHas('keluarga.rumah.komplek', function ($q) use ($kode) {
                $q->where('nama_komplek', $kode);
            });
        }

        if ($request->filled('cari')) {
            $cari = $request->query('cari');

            $query->where('nama', 'like', "%{$cari}%");
        }

        $warga = $query->latest()->paginate(10)->withQueryString();

        return view('warga.data-warga', compact('warga'));
    }

    public function datatable(Request $request)
    {
        $query = Warga::query()
            ->leftJoin('keluarga', 'warga.keluarga_id', '=', 'keluarga.id')
            ->leftJoin('rumah', 'keluarga.rumah_id', '=', 'rumah.id')
            ->leftJoin('komplek', 'rumah.komplek_id', '=', 'komplek.id')
            ->select([
                'warga.id',
                'warga.nama',
                'warga.nik',
                'warga.hubungan_keluarga',
                'keluarga.no_kk',
                'rumah.nomor_rumah',
                'komplek.nama_komplek',
            ]);

        if (in_array($request->query('komplek'), ['E1', 'E2', 'E3'], true)) {
            $query->where('komplek.nama_komplek', $request->query('komplek'));
        }

        return DataTables::eloquent($query)
            ->filter(function ($query) use ($request): void {
                $keyword = trim((string) $request->input('search.value', ''));

                if ($keyword === '') {
                    return;
                }

                $query->where(function ($query) use ($keyword): void {
                    $query->where('warga.nama', 'like', "%{$keyword}%")
                        ->orWhere('warga.nik', 'like', "%{$keyword}%")
                        ->orWhere('keluarga.no_kk', 'like', "%{$keyword}%");
                });
            })
            ->addColumn('aksi', fn (Warga $warga): string => $this->actionButtons($warga))
            ->rawColumns(['aksi'])
            ->toJson();
    }

    private function actionButtons(Warga $warga): string
    {
        $detailUrl = route('data-warga.show', $warga->id);
        $editUrl = route('data-warga.edit', $warga->id);
        $deleteUrl = route('data-warga.destroy', $warga->id);
        $csrfToken = e(csrf_token());

        return <<<HTML
            <div class="d-flex justify-content-center gap-2">
                <a href="{$detailUrl}" class="btn btn-light border btn-sm"
                    title="Lihat detail" aria-label="Lihat detail warga">
                    <i class="fa-solid fa-eye text-primary"></i>
                </a>
                <a href="{$editUrl}" class="btn btn-warning btn-sm text-dark"
                    title="Edit identitas warga" aria-label="Edit data warga">
                    <i class="fa-solid fa-pen-to-square"></i>
                </a>
                <form action="{$deleteUrl}" method="POST" class="m-0"
                    onsubmit="return confirm('Yakin ingin menghapus data warga ini?')">
                    <input type="hidden" name="_token" value="{$csrfToken}">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-danger btn-sm text-white"
                        title="Hapus warga" aria-label="Hapus data warga">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>
            </div>
            HTML;
    }

    public function myProfile(Request $request): View
    {
        $user = $request->user();
        $keluarga = $user
            ->keluarga()
            ->select(['keluarga.id', 'rumah_id', 'no_kk', 'nama_kk'])
            ->with([
                'rumah:id,komplek_id,nomor_rumah,alamat',
                'rumah.komplek:id,nama_komplek',
                'warga:id,keluarga_id,nama,jenis_kelamin,tempat_lahir,tanggal_lahir,agama,status_nikah,hubungan_keluarga',
            ])
            ->first();
        $warga = null;

        if ($keluarga && $user->warga_id) {
            $warga = Warga::query()
                ->whereKey($user->warga_id)
                ->where('keluarga_id', $keluarga->id)
                ->first([
                    'id',
                    'keluarga_id',
                    'nama',
                    'nik',
                    'jenis_kelamin',
                    'tempat_lahir',
                    'tanggal_lahir',
                    'agama',
                    'no_hp',
                    'alamat',
                    'status_nikah',
                    'hubungan_keluarga',
                    'asal_warga',
                    'asal_daerah',
                    'tahun_mulai_tinggal',
                ]);
        }

        return view('warga.profil', compact('warga', 'keluarga'));
    }

    // Menampilkan form tambah warga
    public function create()
    {
        return view('admin.data-warga.tambah-data-warga');
    }

    public function store(Request $request)
    {
        // 1. Validasi data kepala keluarga dan rumah.
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100', 'regex:/^(?=.*[\p{L}\p{M}])[\p{L}\p{M}\s\'.-]+$/u'],
            'nik' => ['required', 'string', 'regex:/^[0-9]{16}$/', 'unique:warga,nik'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'agama' => ['nullable', 'string', 'max:30'],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^\+62[0-9]{8,13}$/'],

            'status_pernikahan' => [
                'required',
                'in:Belum Menikah,Menikah',
            ],

            'asal_warga' => ['required', 'in:Asli Ciburuy,Pendatang'],
            'asal_daerah' => [
                'exclude_unless:asal_warga,Pendatang',
                'required_if:asal_warga,Pendatang',
                'string',
                'max:100',
            ],
            'tahun_mulai_tinggal' => [
                'nullable', 'integer', 'digits:4',
            ],

            // Rumah dan keluarga.
            'komplek' => ['required', 'in:E1,E2,E3'],
            'nomor_rumah' => ['required', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'no_kk' => ['required', 'string', 'regex:/^[0-9]{16}$/', 'unique:keluarga,no_kk'],

            // Pasangan.
            'nama_pasangan' => [
                'nullable', 'required_if:status_pernikahan,Menikah',
                'string', 'max:100', 'regex:/^(?=.*[\p{L}\p{M}])[\p{L}\p{M}\s\'.-]+$/u',
            ],
            'nik_pasangan' => [
                'nullable', 'required_if:status_pernikahan,Menikah',
                'string', 'regex:/^[0-9]{16}$/', 'unique:warga,nik',
            ],
            'tanggal_lahir_pasangan' => [
                'nullable',
                'required_if:status_pernikahan,Menikah',
                'date',
                'before:today',
            ],
            'foto_ktp_pasangan' => [
                'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048',
            ],

            // Anak. Form menggunakan array anak[nama][], dan seterusnya.
            'anak' => ['nullable', 'array'],
            'anak.nama' => ['nullable', 'array'],
            'anak.nama.*' => [
                'nullable', 'string', 'max:100',
                'regex:/^(?=.*[\p{L}\p{M}])[\p{L}\p{M}\s\'.-]+$/u',
            ],
            'anak.nik' => ['nullable', 'array'],
            'anak.nik.*' => [
                'nullable', 'required_with:anak.nama.*',
                'string', 'regex:/^[0-9]{16}$/', 'distinct', 'unique:warga,nik',
            ],
            'anak.tanggal_lahir' => ['nullable', 'array'],
            'anak.tanggal_lahir.*' => [
                'nullable', 'required_with:anak.nama.*', 'date', 'before:today',
            ],
            'anak.jenis_kelamin' => ['nullable', 'array'],
            'anak.jenis_kelamin.*' => [
                'nullable', 'in:Laki-laki,Perempuan',
            ],
            'anak.foto_ktp' => ['nullable', 'array'],
            'anak.foto_ktp.*' => [
                'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048',
            ],

            // Dokumen.
            'foto_ktp' => [
                'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048',
            ],
            'foto_kk' => [
                'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048',
            ],
        ], [
            'nama_lengkap.regex' => 'Nama hanya boleh berisi huruf dan tanda pemisah nama.',
            'nik.regex' => 'NIK harus tepat 16 digit angka.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'no_hp.required' => 'Nomor handphone wajib diisi.',
            'no_hp.regex' => 'Nomor handphone harus diawali +62 dan diikuti angka.',
            'no_kk.required' => 'Nomor KK wajib diisi.',
            'no_kk.regex' => 'Nomor KK harus tepat 16 digit angka.',
            'asal_daerah.required_if' => 'Asal daerah wajib diisi untuk warga pendatang.',
            'nama_pasangan.regex' => 'Nama pasangan hanya boleh berisi huruf dan tanda pemisah nama.',
            'nik_pasangan.regex' => 'NIK pasangan harus tepat 16 digit angka.',
            'tanggal_lahir_pasangan.required_if' => 'Tanggal lahir pasangan wajib diisi.',
            'tanggal_lahir_pasangan.before' => 'Tanggal lahir pasangan harus sebelum hari ini.',
            'anak.nama.*.regex' => 'Nama anak hanya boleh berisi huruf dan tanda pemisah nama.',
            'anak.nik.*.regex' => 'NIK anak harus tepat 16 digit angka.',
            'anak.tanggal_lahir.*.required_with' => 'Tanggal lahir anak wajib diisi.',
            'anak.tanggal_lahir.*.before' => 'Tanggal lahir anak harus sebelum hari ini.',
        ]);

        $dataAnak = $data['anak'] ?? [];
        $indeksAnakDenganData = array_unique(array_merge(
            array_keys($dataAnak['nik'] ?? []),
            array_keys($dataAnak['tanggal_lahir'] ?? []),
            array_keys($dataAnak['jenis_kelamin'] ?? []),
            array_keys($dataAnak['foto_ktp'] ?? [])
        ));

        foreach ($indeksAnakDenganData as $index) {
            $namaAnak = trim($dataAnak['nama'][$index] ?? '');
            $adaDataAnak = ! empty($dataAnak['nik'][$index])
                || ! empty($dataAnak['tanggal_lahir'][$index])
                || ! empty($dataAnak['jenis_kelamin'][$index])
                || ! empty($dataAnak['foto_ktp'][$index]);

            if ($adaDataAnak && $namaAnak === '') {
                return back()
                    ->withErrors([
                        "anak.nama.{$index}" => 'Nama anak wajib diisi jika data anak lainnya diisi.',
                    ])
                    ->withInput();
            }
        }

        // Jangan membuat anggota keluarga tanpa nama.
        $anak = collect($dataAnak['nama'] ?? [])
            ->map(function ($nama, $index) use ($data) {
                return [
                    'nama' => trim($nama ?? ''),
                    'nik' => $data['anak']['nik'][$index] ?? null,
                    'tanggal_lahir' => $data['anak']['tanggal_lahir'][$index] ?? null,
                    'jenis_kelamin' => $data['anak']['jenis_kelamin'][$index] ?? null,
                    'foto_ktp' => $data['anak']['foto_ktp'][$index] ?? null,
                ];
            })
            ->filter(fn ($item) => $item['nama'] !== '');

        // Periksa kembali agar setiap anak yang diisi memiliki NIK.
        foreach ($anak as $index => $item) {
            if (empty($item['nik'])) {
                return back()
                    ->withErrors([
                        "anak.nik.{$index}" => 'NIK setiap anak wajib diisi.',
                    ])
                    ->withInput();
            }
        }

        if (
            $request->hasFile('foto_ktp_pasangan')
            && ! $this->isOverSeventeen($data['tanggal_lahir_pasangan'] ?? null)
        ) {
            return back()
                ->withErrors([
                    'foto_ktp_pasangan' => 'KTP hanya dapat diunggah untuk pasangan yang berusia lebih dari 17 tahun.',
                ])
                ->withInput();
        }

        foreach ($anak as $index => $item) {
            if (
                $item['foto_ktp']
                && ! $this->isAtLeastSeventeen($item['tanggal_lahir'])
            ) {
                return back()
                    ->withErrors([
                        "anak.foto_ktp.{$index}" => 'KTP hanya dapat diunggah untuk anak yang berusia minimal 17 tahun.',
                    ])
                    ->withInput();
            }
        }

        $filePaths = [];

        DB::beginTransaction();

        try {
            (function () use (
                $request, $data, $anak, &$filePaths
            ) {
                // 2. Cari komplek.
                $komplek = Komplek::firstOrCreate([
                    'nama_komplek' => $data['komplek'],
                ]);

                // 3. Cari rumah atau buat jika belum tersedia.
                $rumah = Rumah::firstOrCreate(
                    [
                        'komplek_id' => $komplek->id,
                        'nomor_rumah' => $data['nomor_rumah'],
                    ],
                    [
                        'alamat' => $data['alamat'] ?? null,
                        'latitude' => $data['latitude'] ?? null,
                        'longitude' => $data['longitude'] ?? null,
                    ]
                );
                $dataRumah = array_filter([
                    'alamat' => $data['alamat'] ?? null,
                    'latitude' => $data['latitude'] ?? null,
                    'longitude' => $data['longitude'] ?? null,
                ], fn ($value) => $value !== null && $value !== '');
                if ($dataRumah !== []) {
                    $rumah->update($dataRumah);
                }

                // 4. Buat SATU data keluarga.
                $keluarga = Keluarga::create([
                    'rumah_id' => $rumah->id,
                    'no_kk' => $data['no_kk'],
                    'nama_kk' => $data['nama_lengkap'],
                ]);

                // 5. Simpan kepala keluarga.
                $kepala = Warga::create([
                    'keluarga_id' => $keluarga->id,
                    'nama' => $data['nama_lengkap'],
                    'nik' => $data['nik'],
                    'tempat_lahir' => $data['tempat_lahir'] ?? null,
                    'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
                    'jenis_kelamin' => $data['jenis_kelamin'] ?? null,
                    'agama' => $data['agama'] ?? null,
                    'no_hp' => $data['no_hp'] ?? null,
                    'alamat' => $data['alamat'] ?? null,
                    'status_nikah' => $data['status_pernikahan'],
                    'hubungan_keluarga' => 'Kepala Keluarga',
                    'asal_warga' => $data['asal_warga'] ?? null,
                    'asal_daerah' => $data['asal_daerah'] ?? null,
                    'tahun_mulai_tinggal' => $data['tahun_mulai_tinggal'] ?? null,
                ]);

                // 6. Simpan pasangan jika statusnya menikah.
                $pasangan = null;
                if (
                    $data['status_pernikahan'] === 'Menikah'
                    && ! empty($data['nama_pasangan'])
                ) {
                    $pasangan = Warga::create([
                        'keluarga_id' => $keluarga->id,
                        'nama' => $data['nama_pasangan'],
                        'nik' => $data['nik_pasangan'],
                        'tanggal_lahir' => $data['tanggal_lahir_pasangan'] ?? null,
                        'alamat' => $data['alamat'] ?? null,
                        'status_nikah' => 'Menikah',
                        'hubungan_keluarga' => 'Pasangan',
                        'asal_warga' => $data['asal_warga'] ?? null,
                        'asal_daerah' => $data['asal_daerah'] ?? null,
                        'tahun_mulai_tinggal' => $data['tahun_mulai_tinggal'] ?? null,
                    ]);
                }

                if ($pasangan && $request->hasFile('foto_ktp_pasangan')) {
                    $this->storeDocument(
                        $request->file('foto_ktp_pasangan'),
                        'KTP',
                        ['warga_id' => $pasangan->id],
                        $filePaths
                    );
                }

                // 7. Simpan semua anak dengan keluarga_id yang sama.
                foreach ($anak as $item) {
                    $anggota = Warga::create([
                        'keluarga_id' => $keluarga->id,
                        'nama' => $item['nama'],
                        'nik' => $item['nik'],
                        'tanggal_lahir' => $item['tanggal_lahir'],
                        'jenis_kelamin' => $item['jenis_kelamin'],
                        'alamat' => $data['alamat'] ?? null,
                        'status_nikah' => 'Belum Menikah',
                        'hubungan_keluarga' => 'Anak',
                        'asal_warga' => $data['asal_warga'] ?? null,
                        'asal_daerah' => $data['asal_daerah'] ?? null,
                        'tahun_mulai_tinggal' => $data['tahun_mulai_tinggal'] ?? null,
                    ]);

                    if ($item['foto_ktp']) {
                        $this->storeDocument(
                            $item['foto_ktp'],
                            'KTP',
                            ['warga_id' => $anggota->id],
                            $filePaths
                        );
                    }
                }

                // 8. Simpan dokumen yang tersedia.
                if ($request->hasFile('foto_ktp')) {
                    $this->storeDocument(
                        $request->file('foto_ktp'),
                        'KTP',
                        ['warga_id' => $kepala->id],
                        $filePaths
                    );
                }

                if ($request->hasFile('foto_kk')) {
                    $this->storeDocument(
                        $request->file('foto_kk'),
                        'KK',
                        ['keluarga_id' => $keluarga->id],
                        $filePaths
                    );
                }

            })();

            DB::commit();
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            if (! $this->deleteStoredFiles($filePaths)) {
                throw new RuntimeException(
                    'Penyimpanan data gagal dan file dokumen sementara gagal dibersihkan.',
                    0,
                    $e
                );
            }

            if ($e instanceof RuntimeException) {
                return back()->withInput()->with('error', $e->getMessage());
            }

            throw $e;
        }

        return redirect()
            ->route('data-warga')
            ->with('success', 'Data keluarga berhasil ditambahkan.');
    }

    private function isAtLeastSeventeen(?string $tanggalLahir): bool
    {
        return $tanggalLahir !== null && Carbon::parse($tanggalLahir)->age >= 17;
    }

    private function isOverSeventeen(?string $tanggalLahir): bool
    {
        return $tanggalLahir !== null && Carbon::parse($tanggalLahir)->age > 17;
    }

    private function storeDocument(
        UploadedFile $file,
        string $jenis,
        array $pemilik,
        array &$filePaths
    ): void {
        $path = $file->store('dokumen-warga', 'public');

        if ($path === false) {
            throw new RuntimeException('Gagal menyimpan dokumen warga.');
        }

        $filePaths[] = $path;

        Dokumen::create([
            ...$pemilik,
            'jenis_dokumen' => $jenis,
            'nama_file' => $file->getClientOriginalName(),
            'file_path' => $path,
        ]);
    }

    private function replaceDocument(
        UploadedFile $file,
        string $jenis,
        array $pemilik,
        array &$filePaths
    ): ?string {
        $path = $file->store('dokumen-warga', 'public');

        if ($path === false) {
            throw new RuntimeException('Gagal menyimpan dokumen warga.');
        }

        $filePaths[] = $path;
        $dokumen = Dokumen::where($pemilik)
            ->where('jenis_dokumen', $jenis)
            ->first();
        $pathLama = $dokumen?->file_path;
        $dataDokumen = [
            'jenis_dokumen' => $jenis,
            'nama_file' => $file->getClientOriginalName(),
            'file_path' => $path,
        ];

        if ($dokumen) {
            $dokumen->update($dataDokumen);
        } else {
            Dokumen::create([
                ...$pemilik,
                ...$dataDokumen,
            ]);
        }

        return $pathLama;
    }

    private function deleteStoredFiles(array $filePaths): bool
    {
        $disk = Storage::disk('public');

        foreach (array_unique($filePaths) as $path) {
            if ($disk->exists($path) && ! $disk->delete($path)) {
                return false;
            }
        }

        return true;
    }

    public function show(string $id): View
    {
        $warga = Warga::with([
            'keluarga.rumah.komplek',
            'keluarga.dokumen',
            'keluarga.warga.dokumen',
            'dokumen',
        ])->findOrFail($id);

        return view('admin.data-warga.show', compact('warga'));
    }

    // Menampilkan form edit warga
    public function edit(string $id)
    {
        $warga = Warga::with([
            'keluarga.rumah.komplek',
            'keluarga.dokumen',
            'dokumen',
        ])->findOrFail($id);

        return view('admin.data-warga.edit-data-warga', compact('warga'));
    }

    // Menyimpan perubahan data warga
    public function update(Request $request, string $id)
    {
        $warga = Warga::with('keluarga.rumah')->findOrFail($id);
        $keluarga = $warga->keluarga;

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'regex:/^(?=.*[\p{L}\p{M}])[\p{L}\p{M}\s\'.-]+$/u'],
            'nik' => [
                'required',
                'string',
                'regex:/^[0-9]{16}$/',
                'unique:warga,nik,'.$warga->id,
            ],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'agama' => ['nullable', 'string', 'max:30'],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^\+62[0-9]{8,13}$/'],
            'alamat' => ['nullable', 'string'],
            'status_nikah' => ['nullable', 'in:Belum Menikah,Menikah'],
            'hubungan_keluarga' => ['nullable', 'string', 'max:30'],
            'asal_warga' => ['required', 'in:Asli Ciburuy,Pendatang'],
            'asal_daerah' => [
                'exclude_unless:asal_warga,Pendatang',
                'required_if:asal_warga,Pendatang',
                'string',
                'max:100',
            ],
            'tahun_mulai_tinggal' => ['nullable', 'integer', 'digits:4'],
            'no_kk' => [
                'required',
                'string',
                'regex:/^[0-9]{16}$/',
                'unique:keluarga,no_kk,'.$keluarga->id,
            ],
            'komplek' => ['required', 'in:E1,E2,E3'],
            'nomor_rumah' => ['required', 'string', 'max:20'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'foto_ktp' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'foto_kk' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'nama.regex' => 'Nama hanya boleh berisi huruf dan tanda pemisah nama.',
            'nik.regex' => 'NIK harus tepat 16 digit angka.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'no_hp.required' => 'Nomor handphone wajib diisi.',
            'no_hp.regex' => 'Nomor handphone harus diawali +62 dan diikuti angka.',
            'asal_daerah.required_if' => 'Asal daerah wajib diisi untuk warga pendatang.',
            'no_kk.required' => 'Nomor KK wajib diisi.',
            'no_kk.regex' => 'Nomor KK harus tepat 16 digit angka.',
        ]);

        if ($data['asal_warga'] !== 'Pendatang') {
            $data['asal_daerah'] = null;
        }

        if (
            $request->hasFile('foto_ktp')
            && $warga->hubungan_keluarga === 'Anak'
            && ! $this->isAtLeastSeventeen($data['tanggal_lahir'] ?? null)
        ) {
            return back()
                ->withErrors([
                    'foto_ktp' => 'KTP anak hanya dapat diunggah mulai usia 17 tahun.',
                ])
                ->withInput();
        }

        if (
            $request->hasFile('foto_ktp')
            && $warga->hubungan_keluarga === 'Pasangan'
            && ! $this->isOverSeventeen($data['tanggal_lahir'] ?? null)
        ) {
            return back()
                ->withErrors([
                    'foto_ktp' => 'KTP pasangan hanya dapat diunggah jika berusia lebih dari 17 tahun.',
                ])
                ->withInput();
        }

        $filePaths = [];
        $oldFilePaths = [];

        DB::beginTransaction();

        try {
            (function () use (
                $request,
                $data,
                $warga,
                $keluarga,
                &$filePaths,
                &$oldFilePaths,
            ) {
                $komplek = Komplek::firstOrCreate([
                    'nama_komplek' => $data['komplek'],
                ]);

                $rumah = $keluarga->rumah;
                $rumah->update([
                    'komplek_id' => $komplek->id,
                    'nomor_rumah' => $data['nomor_rumah'],
                    'alamat' => $data['alamat'] ?? null,
                    'latitude' => $data['latitude'] ?? null,
                    'longitude' => $data['longitude'] ?? null,
                ]);

                $keluarga->update([
                    'no_kk' => $data['no_kk'],
                    'nama_kk' => ($data['hubungan_keluarga'] ?? null) === 'Kepala Keluarga'
                        ? $data['nama']
                        : $keluarga->nama_kk,
                ]);

                $warga->update([
                    'nama' => $data['nama'],
                    'nik' => $data['nik'],
                    'tempat_lahir' => $data['tempat_lahir'] ?? null,
                    'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
                    'jenis_kelamin' => $data['jenis_kelamin'] ?? null,
                    'agama' => $data['agama'] ?? null,
                    'no_hp' => $data['no_hp'],
                    'alamat' => $data['alamat'] ?? null,
                    'status_nikah' => $data['status_nikah'] ?? null,
                    'hubungan_keluarga' => $data['hubungan_keluarga'] ?? null,
                    'asal_warga' => $data['asal_warga'],
                    'asal_daerah' => $data['asal_daerah'] ?? null,
                    'tahun_mulai_tinggal' => $data['tahun_mulai_tinggal'] ?? null,
                ]);

                if ($request->hasFile('foto_ktp')) {
                    $oldFilePath = $this->replaceDocument(
                        $request->file('foto_ktp'),
                        'KTP',
                        ['warga_id' => $warga->id],
                        $filePaths
                    );

                    $oldFilePaths[] = $oldFilePath;
                }

                if ($request->hasFile('foto_kk')) {
                    $oldFilePath = $this->replaceDocument(
                        $request->file('foto_kk'),
                        'KK',
                        ['keluarga_id' => $keluarga->id],
                        $filePaths
                    );

                    $oldFilePaths[] = $oldFilePath;
                }

            })();

            DB::commit();
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            if (! $this->deleteStoredFiles($filePaths)) {
                throw new RuntimeException(
                    'Perubahan data gagal dan file dokumen sementara gagal dibersihkan.',
                    0,
                    $e
                );
            }

            if ($e instanceof RuntimeException) {
                return back()->withInput()->with('error', $e->getMessage());
            }

            throw $e;
        }

        foreach (array_filter($oldFilePaths) as $path) {
            $disk = Storage::disk('public');
            if ($disk->exists($path) && ! $disk->delete($path)) {
                throw new RuntimeException('Data diperbarui, tetapi file dokumen lama gagal dihapus.');
            }
        }

        return redirect()
            ->route('data-warga')
            ->with('success', 'Data warga, keluarga, rumah, dan dokumen berhasil diperbarui.');
    }

    // Menghapus data warga
    public function destroy(string $id)
    {
        DB::beginTransaction();

        try {
            $filePaths = (function () use ($id): array {
                $warga = Warga::query()
                    ->lockForUpdate()
                    ->findOrFail($id);
                $keluarga = Keluarga::query()
                    ->lockForUpdate()
                    ->findOrFail($warga->keluarga_id);
                $rumah = Rumah::query()
                    ->lockForUpdate()
                    ->findOrFail($keluarga->rumah_id);
                $dokumenWarga = Dokumen::query()
                    ->where('warga_id', $warga->id)
                    ->lockForUpdate()
                    ->get();
                $filePaths = [];

                foreach ($dokumenWarga as $dokumen) {
                    $keluargaId = $dokumen->keluarga_id ?? (
                        $dokumen->jenis_dokumen === 'KK'
                            ? $warga->keluarga_id
                            : null
                    );

                    if ($keluargaId !== null) {
                        if (! $dokumen->update([
                            'warga_id' => null,
                            'keluarga_id' => $keluargaId,
                        ])) {
                            throw new RuntimeException(
                                'Gagal menghubungkan dokumen keluarga sebelum menghapus warga.'
                            );
                        }

                        continue;
                    }

                    if ($dokumen->file_path) {
                        $filePaths[] = $dokumen->file_path;
                    }
                }

                if (! $warga->delete()) {
                    throw new RuntimeException('Gagal menghapus data warga.');
                }

                if (! $keluarga->warga()->exists()) {
                    $dokumenKeluarga = $keluarga->dokumen()
                        ->lockForUpdate()
                        ->get();

                    foreach ($dokumenKeluarga as $dokumen) {
                        if ($dokumen->file_path) {
                            $filePaths[] = $dokumen->file_path;
                        }
                    }

                    if ($keluarga->dokumen_kk) {
                        $filePaths[] = $keluarga->dokumen_kk;
                    }

                    if (! $keluarga->delete()) {
                        throw new RuntimeException('Gagal menghapus data keluarga.');
                    }

                    if (! Keluarga::where('rumah_id', $rumah->id)->exists() && ! $rumah->delete()) {
                        throw new RuntimeException('Gagal menghapus data rumah yang sudah tidak digunakan.');
                    }
                }

                return array_values(array_unique($filePaths));
            })();

            DB::commit();
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            if ($e instanceof RuntimeException) {
                return back()->with('error', $e->getMessage());
            }

            throw $e;
        }

        $disk = Storage::disk('public');

        foreach ($filePaths as $path) {
            if (
                Dokumen::where('file_path', $path)->exists()
                || Keluarga::where('dokumen_kk', $path)->exists()
            ) {
                continue;
            }

            if ($disk->exists($path) && ! $disk->delete($path)) {
                throw new RuntimeException(
                    'Data warga berhasil dihapus, tetapi file dokumen gagal dihapus.'
                );
            }
        }

        return redirect()
            ->route('data-warga')
            ->with('success', 'Data warga berhasil dihapus. Data keluarga dan rumah yang tidak lagi digunakan juga dibersihkan.');
    }

    public function exportExcel()
    {
        $records = $this->getExportRecords();
        $headers = ['No.'];

        foreach (self::EXPORT_SECTIONS as $fields) {
            $headers = array_merge($headers, $fields);
        }

        $fileName = 'data-warga-rt0511-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($records, $headers): void {
            $file = fopen('php://output', 'w');

            if ($file === false) {
                throw new RuntimeException('File ekspor tidak dapat dibuat.');
            }

            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, $headers, ',', '"', '\\');

            foreach ($records as $index => $record) {
                $row = [$index + 1];

                foreach (self::EXPORT_SECTIONS as $section => $fields) {
                    foreach ($fields as $field) {
                        $row[] = $this->prepareCsvValue($record[$section][$field], $field);
                    }
                }

                fputcsv($file, $row, ',', '"', '\\');
            }

            fclose($file);
        }, $fileName, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportPdf(): View
    {
        return view('admin.data-warga.pdf', [
            'records' => $this->getExportRecords(),
            'sections' => self::EXPORT_SECTIONS,
            'exportedAt' => now(),
        ]);
    }

    private function getExportRecords(): array
    {
        return $this->getWargaForExport()
            ->map(fn (Warga $warga): array => [
                'Data Pribadi' => $this->personalExportData($warga),
                'Data Keluarga' => $this->familyExportData($warga),
                'Data Rumah dan Komplek' => $this->homeExportData($warga),
                'Dokumen' => $this->documentExportData($warga),
                'Informasi Tambahan' => [
                    'Dibuat Pada' => $this->exportValue($warga->created_at?->format('d-m-Y H:i')),
                    'Diperbarui Pada' => $this->exportValue($warga->updated_at?->format('d-m-Y H:i')),
                ],
            ])
            ->all();
    }

    private function getWargaForExport(): Collection
    {
        return Warga::query()
            ->with([
                'dokumen:id,warga_id,jenis_dokumen,nama_file,created_at',
                'keluarga:id,rumah_id,no_kk,nama_kk,dokumen_kk',
                'keluarga.dokumen:id,keluarga_id,jenis_dokumen,nama_file,created_at',
                'keluarga.warga:id,keluarga_id,nama,nik,hubungan_keluarga',
                'keluarga.rumah:id,komplek_id,nomor_rumah,alamat,latitude,longitude',
                'keluarga.rumah.komplek:id,nama_komplek',
            ])
            ->orderBy('nama')
            ->get();
    }

    private function personalExportData(Warga $warga): array
    {
        return [
            'ID Warga' => $this->exportValue($warga->id),
            'NIK' => $this->exportValue($warga->nik),
            'Nama Lengkap' => $this->exportValue($warga->nama),
            'Jenis Kelamin' => $this->exportValue($warga->jenis_kelamin),
            'Tempat Lahir' => $this->exportValue($warga->tempat_lahir),
            'Tanggal Lahir' => $this->exportValue($warga->tanggal_lahir?->format('d-m-Y')),
            'Agama' => $this->exportValue($warga->agama),
            'Nomor HP' => $this->exportValue($warga->no_hp),
            'Alamat Warga' => $this->exportValue($warga->alamat),
            'Status Perkawinan' => $this->exportValue($warga->status_nikah),
            'Hubungan Keluarga' => $this->exportValue($warga->hubungan_keluarga),
            'Asal Warga' => $this->exportValue($warga->asal_warga),
            'Asal Daerah' => $this->exportValue($warga->asal_daerah),
            'Tahun Mulai Tinggal' => $this->exportValue($warga->tahun_mulai_tinggal),
        ];
    }

    private function familyExportData(Warga $warga): array
    {
        $keluarga = $warga->keluarga;

        return [
            'Nomor KK' => $this->exportValue($keluarga?->no_kk),
            'Nama Kepala Keluarga' => $this->exportValue($keluarga?->nama_kk),
            'Anggota Keluarga' => $this->familyMemberSummary($keluarga?->warga ?? collect()),
        ];
    }

    private function homeExportData(Warga $warga): array
    {
        $rumah = $warga->keluarga?->rumah;

        return [
            'Nama Komplek' => $this->exportValue($rumah?->komplek?->nama_komplek),
            'Nomor Rumah' => $this->exportValue($rumah?->nomor_rumah),
            'Alamat Rumah' => $this->exportValue($rumah?->alamat),
            'Latitude' => $this->exportValue($rumah?->latitude),
            'Longitude' => $this->exportValue($rumah?->longitude),
        ];
    }

    private function documentExportData(Warga $warga): array
    {
        $keluarga = $warga->keluarga;

        return [
            'Dokumen Warga' => $this->documentSummary($warga->dokumen),
            'Dokumen Keluarga' => $this->documentSummary($keluarga?->dokumen ?? collect()),
            'Dokumen KK Tersimpan' => $this->exportValue(
                $keluarga?->dokumen_kk ? basename($keluarga->dokumen_kk) : null
            ),
        ];
    }

    private function exportValue(mixed $value): string
    {
        if ($value === null || trim((string) $value) === '') {
            return 'Belum ada data';
        }

        return (string) $value;
    }

    private function familyMemberSummary(Collection $members): string
    {
        if ($members->isEmpty()) {
            return 'Belum ada data';
        }

        return $members
            ->map(fn (Warga $member) => implode(' | ', [
                'Nama: '.$this->exportValue($member->nama),
                'NIK: '.$this->exportValue($member->nik),
                'Hubungan: '.$this->exportValue($member->hubungan_keluarga),
            ]))
            ->implode("\n");
    }

    private function documentSummary(Collection $documents): string
    {
        if ($documents->isEmpty()) {
            return 'Belum ada data';
        }

        return $documents
            ->map(fn (Dokumen $document) => implode(' - ', [
                $this->exportValue($document->jenis_dokumen),
                $this->exportValue($document->nama_file),
                $this->exportValue($document->file_path ? basename($document->file_path) : null),
                $this->exportValue($document->created_at?->format('d-m-Y H:i')),
            ]))
            ->implode("\n");
    }

    private function prepareCsvValue(string $value, string $field): string
    {
        if (
            $value !== 'Belum ada data'
            && in_array($field, ['NIK', 'Nomor KK', 'Nomor HP'], true)
        ) {
            return "'".$value;
        }

        if (! is_numeric($value) && preg_match('/^[\x00-\x20]*[=+\-@]/', $value) === 1) {
            return "'".$value;
        }

        return $value;
    }
}
