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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class WargaController extends Controller
{
    // Menampilkan semua data warga
    public function index(Request $request)
    {
        $isAdmin = $request->user()?->role === 'admin';
        $query = Warga::with('keluarga.rumah.komplek');

        if ($isAdmin) {
            $query->with(['dokumen', 'keluarga.dokumen']);
        }

        if (in_array($request->query('komplek'), ['E1', 'E2', 'E3'])) {
            $kode = $request->query('komplek');

            $query->whereHas('keluarga.rumah.komplek', function ($q) use ($kode) {
                $q->where('nama_komplek', $kode);
            })();
        }

        if ($request->filled('cari')) {
            $cari = $request->query('cari');

            $query->where(function ($q) use ($cari, $isAdmin) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->when(
                        $isAdmin,
                        fn ($q) => $q->orWhere('nik', 'like', "%{$cari}%")
                    );
            });
        }

        $warga = $query->latest()->paginate(10)->withQueryString();

        return view(
            $isAdmin ? 'admin.data-warga.data-warga' : 'warga.data-warga',
            compact('warga')
        );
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
            $saved = (function () use (
                $request, $data, $anak, &$filePaths
            ): bool {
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
                    if (! $this->storeDocument(
                        $request->file('foto_ktp_pasangan'),
                        'KTP',
                        ['warga_id' => $pasangan->id],
                        $filePaths
                    )) {
                        return false;
                    }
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
                        if (! $this->storeDocument(
                            $item['foto_ktp'],
                            'KTP',
                            ['warga_id' => $anggota->id],
                            $filePaths
                        )) {
                            return false;
                        }
                    }
                }

                // 8. Simpan dokumen yang tersedia.
                if ($request->hasFile('foto_ktp')) {
                    if (! $this->storeDocument(
                        $request->file('foto_ktp'),
                        'KTP',
                        ['warga_id' => $kepala->id],
                        $filePaths
                    )) {
                        return false;
                    }
                }

                if ($request->hasFile('foto_kk')) {
                    if (! $this->storeDocument(
                        $request->file('foto_kk'),
                        'KK',
                        ['keluarga_id' => $keluarga->id],
                        $filePaths
                    )) {
                        return false;
                    }
                }

                return true;
            })();

            if (! $saved) {
                return $this->rollbackAndReturnError(
                    $filePaths,
                    'Gagal menyimpan dokumen warga.'
                );
            }

            DB::commit();
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            if (! $this->deleteStoredFiles($filePaths)) {
                report($e);

                return back()->with(
                    'error',
                    'Penyimpanan data gagal dan file dokumen sementara gagal dibersihkan.'
                );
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
    ): bool {
        $path = $file->store('dokumen-warga', 'public');

        if ($path === false) {
            return false;
        }

        $filePaths[] = $path;

        Dokumen::create([
            ...$pemilik,
            'jenis_dokumen' => $jenis,
            'nama_file' => $file->getClientOriginalName(),
            'file_path' => $path,
        ]);

        return true;
    }

    private function replaceDocument(
        UploadedFile $file,
        string $jenis,
        array $pemilik,
        array &$filePaths
    ): string|false|null {
        $path = $file->store('dokumen-warga', 'public');

        if ($path === false) {
            return false;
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

    private function rollbackAndReturnError(array $filePaths, string $message): RedirectResponse
    {
        DB::rollBack();

        if (! $this->deleteStoredFiles($filePaths)) {
            $message .= ' File dokumen sementara gagal dibersihkan.';
        }

        return back()->withInput()->with('error', $message);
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

    // Menampilkan detail warga
    public function show(string $id)
    {
        $warga = Warga::findOrFail($id);

        return view('detail-warga', compact('warga'));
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
                Rule::unique('warga', 'nik')->ignore($warga->id),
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
                Rule::unique('keluarga', 'no_kk')->ignore($keluarga->id),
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
            $updated = (function () use (
                $request,
                $data,
                $warga,
                $keluarga,
                &$filePaths,
                &$oldFilePaths
            ): bool {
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

                    if ($oldFilePath === false) {
                        return false;
                    }

                    $oldFilePaths[] = $oldFilePath;
                }

                if ($request->hasFile('foto_kk')) {
                    $oldFilePath = $this->replaceDocument(
                        $request->file('foto_kk'),
                        'KK',
                        ['keluarga_id' => $keluarga->id],
                        $filePaths
                    );

                    if ($oldFilePath === false) {
                        return false;
                    }

                    $oldFilePaths[] = $oldFilePath;
                }

                return true;
            })();

            if (! $updated) {
                return $this->rollbackAndReturnError(
                    $filePaths,
                    'Gagal menyimpan dokumen warga.'
                );
            }

            DB::commit();
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            if (! $this->deleteStoredFiles($filePaths)) {
                report($e);

                return back()->with(
                    'error',
                    'Perubahan data gagal dan file dokumen sementara gagal dibersihkan.'
                );
            }

            throw $e;
        }

        foreach (array_filter($oldFilePaths) as $path) {
            $disk = Storage::disk('public');
            if ($disk->exists($path) && ! $disk->delete($path)) {
                return back()->with('error', 'Data diperbarui, tetapi file dokumen lama gagal dihapus.');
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
            $filePaths = (function () use ($id): array|false {
                $warga = Warga::query()
                    ->lockForUpdate()
                    ->findOrFail($id);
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
                            return false;
                        }

                        continue;
                    }

                    if ($dokumen->file_path) {
                        $filePaths[] = $dokumen->file_path;
                    }
                }

                if (! $warga->delete()) {
                    return false;
                }

                return array_values(array_unique($filePaths));
            })();

            if ($filePaths === false) {
                DB::rollBack();

                return back()->with('error', 'Gagal menghapus data warga atau mempertahankan dokumen keluarga.');
            }

            DB::commit();
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            throw $e;
        }

        $disk = Storage::disk('public');

        foreach ($filePaths as $path) {
            if (Dokumen::where('file_path', $path)->exists()) {
                continue;
            }

            if ($disk->exists($path) && ! $disk->delete($path)) {
                return back()->with(
                    'error',
                    'Data warga berhasil dihapus, tetapi file dokumen gagal dihapus.'
                );
            }
        }

        return redirect()
            ->route('data-warga')
            ->with('success', 'Data warga berhasil dihapus.');
    }

    public function exportExcel(Request $request)
    {
        $fileName = 'data-warga-rt0411-'.date('Y-m-d').'.csv';
        $warga = Warga::with('keluarga.rumah.komplek')->get();

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$fileName",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($warga) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Nama Warga', 'NIK', 'Jenis Kelamin', 'Tempat Lahir', 'Tanggal Lahir', 'Agama', 'No HP', 'Komplek', 'No Rumah', 'Hubungan Keluarga']);

            foreach ($warga as $index => $item) {
                fputcsv($file, [
                    $index + 1,
                    $item->nama,
                    $item->nik,
                    $item->jenis_kelamin,
                    $item->tempat_lahir,
                    $item->tanggal_lahir?->format('d-m-Y'),
                    $item->agama,
                    $item->no_hp,
                    $item->keluarga?->rumah?->komplek?->nama_komplek ?? '-',
                    $item->keluarga?->rumah?->nomor_rumah ?? '-',
                    $item->hubungan_keluarga,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $warga = Warga::with('keluarga.rumah.komplek')->get();

        return view('admin.data-warga.pdf', compact('warga'));
    }
}
