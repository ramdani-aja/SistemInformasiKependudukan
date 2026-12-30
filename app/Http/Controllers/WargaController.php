<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Keluarga;
use App\Models\Komplek;
use App\Models\Rumah;
use App\Models\Warga;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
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
                'warga.status_data',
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
        $approveUrl = route('data-warga.approve', $warga->id);
        $rejectUrl = route('data-warga.reject', $warga->id);
        $csrfToken = e(csrf_token());

        $statusBadge = '';
        $approvalButtons = '';

        if ($warga->status_data === 'pending') {
            $statusBadge = '<span class="badge bg-warning-subtle text-warning border me-2">Pending Data</span>';
            $approvalButtons = <<<HTML
                <form action="{$approveUrl}" method="POST" class="m-0">
                    <input type="hidden" name="_token" value="{$csrfToken}">
                    <button type="submit" class="btn btn-success btn-sm" title="Setujui Data">
                        <i class="fa-solid fa-check"></i>
                    </button>
                </form>
                <form action="{$rejectUrl}" method="POST" class="m-0">
                    <input type="hidden" name="_token" value="{$csrfToken}">
                    <button type="submit" class="btn btn-danger btn-sm" title="Tolak Data">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </form>
            HTML;
        }

        return <<<HTML
            <div class="d-flex justify-content-center align-items-center gap-2">
                {$statusBadge}
                {$approvalButtons}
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
        // 1. Validasi data dasar kepala keluarga dan rumah (oleh RT).
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100', 'regex:/^(?=.*[\p{L}\p{M}])[\p{L}\p{M}\s\'.-]+$/u'],
            'nik' => ['required', 'string', 'regex:/^[0-9]{16}$/', 'unique:warga,nik'],
            'no_hp' => ['required', 'string', 'max:20'],
            'komplek' => ['required', 'in:E1,E2,E3'],
            'nomor_rumah' => ['required', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'no_kk' => ['required', 'string', 'regex:/^[0-9]{16}$/', 'unique:keluarga,no_kk'],
        ], [
            'nama_lengkap.regex' => 'Nama hanya boleh berisi huruf dan tanda pemisah nama.',
            'nik.regex' => 'NIK harus tepat 16 digit angka.',
            'no_kk.regex' => 'Nomor KK harus tepat 16 digit angka.',
        ]);

        DB::beginTransaction();

        try {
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
                ]
            );

            // 4. Buat data keluarga dengan status_pendataan 'belum_lengkap'.
            $keluarga = Keluarga::create([
                'rumah_id' => $rumah->id,
                'no_kk' => $data['no_kk'],
                'nama_kk' => $data['nama_lengkap'],
                'status_pendataan' => 'belum_lengkap',
            ]);

            // 5. Simpan kepala keluarga dasar.
            Warga::create([
                'keluarga_id' => $keluarga->id,
                'nama' => $data['nama_lengkap'],
                'nik' => $data['nik'],
                'no_hp' => $data['no_hp'] ?? null,
                'alamat' => $data['alamat'] ?? null,
                'hubungan_keluarga' => 'Kepala Keluarga',
                'status_data' => 'approved',
            ]);

            DB::commit();

            return redirect()
                ->route('data-warga')
                ->with('success', 'Data dasar kepala keluarga berhasil disimpan. Warga dapat melakukan registrasi dan melengkapi data keluarganya.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Gagal menyimpan data: '.$e->getMessage()])->withInput();
        }
    }

    private function isAtLeastSeventeen(?string $tanggalLahir): bool
    {
        return $tanggalLahir !== null && Carbon::parse($tanggalLahir)->age >= 17;
    }

    private function isOverSeventeen(?string $tanggalLahir): bool
    {
        return $tanggalLahir !== null && Carbon::parse($tanggalLahir)->age > 17;
    }

    public function approveData($id)
    {
        $warga = Warga::findOrFail($id);
        $warga->update(['status_data' => 'approved']);

        if ($warga->keluarga) {
            $warga->keluarga->update(['status_pendataan' => 'terverifikasi']);
        }

        return back()->with('success', 'Data warga berhasil disetujui dan terverifikasi.');
    }

    public function rejectData($id)
    {
        $warga = Warga::findOrFail($id);
        $warga->update(['status_data' => 'rejected']);

        if ($warga->keluarga) {
            $warga->keluarga->update(['status_pendataan' => 'perlu_perbaikan']);
        }

        return back()->with('success', 'Data warga ditolak dan perlu perbaikan.');
    }

    public function wargaCreate()
    {
        return view('warga.tambah-data');
    }

    public function wargaStore(Request $request)
    {
        // Reuse store logic but set status_data = 'pending'
        $request->merge(['status_data' => 'pending']);

        // Call store or implement custom logic
        return $this->storeWithStatus($request, 'pending');
    }

    public function wargaEdit()
    {
        $user = auth()->user();
        $warga = Warga::find($user->warga_id);

        return view('warga.edit-profil', compact('warga'));
    }

    public function wargaUpdate(Request $request)
    {
        $user = auth()->user();
        $warga = Warga::findOrFail($user->warga_id);

        $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
        ]);

        $warga->update([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'status_data' => 'pending', // Pending verification by admin
        ]);

        return redirect()->route('warga.profil')->with('success', 'Perubahan data berhasil dikirim dan menunggu verifikasi admin.');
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
            'nama_file' => $this->safeOriginalFileName($file),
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
            'nama_file' => $this->safeOriginalFileName($file),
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

    private function safeOriginalFileName(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $baseName = preg_replace('/[^A-Za-z0-9 _.-]+/', '', $baseName) ?: 'dokumen';
        $baseName = trim(preg_replace('/\s+/', ' ', $baseName), ' .');

        return ($baseName !== '' ? $baseName : 'dokumen').($extension ? '.'.$extension : '');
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

    public function lengkapiDataForm(Request $request)
    {
        $user = $request->user();
        $keluarga = $user->keluarga()->with('warga.dokumen', 'dokumen')->first();

        if (! $keluarga) {
            return redirect()->route('warga.dashboard')->with('error', 'Data keluarga belum terhubung.');
        }

        $kepalaKeluarga = $keluarga->warga->firstWhere('hubungan_keluarga', 'Kepala Keluarga') ?? $keluarga->warga->first();
        $pasangan = $keluarga->warga->firstWhere('hubungan_keluarga', 'Pasangan');
        $anak = $keluarga->warga->where('hubungan_keluarga', 'Anak')->values();

        return view('warga.lengkapi-data', compact('keluarga', 'kepalaKeluarga', 'pasangan', 'anak'));
    }

    public function lengkapiDataSubmit(Request $request)
    {
        $user = $request->user();
        $keluarga = $user->keluarga;

        if (! $keluarga) {
            return redirect()->route('warga.dashboard')->with('error', 'Data keluarga tidak ditemukan.');
        }

        $data = $request->validate([
            'kepala.nama' => ['required', 'string', 'max:100'],
            'kepala.nik' => ['required', 'string', 'regex:/^[0-9]{16}$/'],
            'kepala.tempat_lahir' => ['nullable', 'string', 'max:100'],
            'kepala.tanggal_lahir' => ['nullable', 'date'],
            'kepala.jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'kepala.agama' => ['nullable', 'string', 'max:30'],
            'kepala.no_hp' => ['nullable', 'string', 'max:20'],
            'kepala.status_nikah' => ['nullable', 'in:Belum Menikah,Menikah'],
            'kepala.foto_ktp' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],

            'pasangan.nama' => ['nullable', 'string', 'max:100'],
            'pasangan.nik' => ['nullable', 'string', 'regex:/^[0-9]{16}$/'],
            'pasangan.tempat_lahir' => ['nullable', 'string', 'max:100'],
            'pasangan.tanggal_lahir' => ['nullable', 'date'],
            'pasangan.jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'pasangan.agama' => ['nullable', 'string', 'max:30'],
            'pasangan.foto_ktp' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],

            'anak' => ['nullable', 'array'],
            'anak.*.nama' => ['nullable', 'string', 'max:100'],
            'anak.*.nik' => ['nullable', 'string', 'regex:/^[0-9]{16}$/'],
            'anak.*.tanggal_lahir' => ['nullable', 'date'],
            'anak.*.jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'anak.*.foto_ktp' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],

            'foto_kk' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        DB::beginTransaction();
        $filePaths = [];
        $oldFilePaths = [];

        try {
            // 1. Update Kepala Keluarga
            $kepala = Warga::where('keluarga_id', $keluarga->id)
                ->where('hubungan_keluarga', 'Kepala Keluarga')
                ->first();

            if ($kepala) {
                $kepala->update([
                    'nama' => $data['kepala']['nama'],
                    'nik' => $data['kepala']['nik'],
                    'tempat_lahir' => $data['kepala']['tempat_lahir'] ?? null,
                    'tanggal_lahir' => $data['kepala']['tanggal_lahir'] ?? null,
                    'jenis_kelamin' => $data['kepala']['jenis_kelamin'] ?? null,
                    'agama' => $data['kepala']['agama'] ?? null,
                    'no_hp' => $data['kepala']['no_hp'] ?? null,
                    'status_nikah' => $data['kepala']['status_nikah'] ?? null,
                ]);

                if ($request->hasFile('kepala.foto_ktp')) {
                    $oldPath = $this->replaceDocument(
                        $request->file('kepala.foto_ktp'),
                        'KTP',
                        ['warga_id' => $kepala->id],
                        $filePaths
                    );
                    if ($oldPath) {
                        $oldFilePaths[] = $oldPath;
                    }
                }
            }

            // 2. Pasangan
            if (! empty($data['pasangan']['nama'])) {
                $pasangan = Warga::updateOrCreate(
                    [
                        'keluarga_id' => $keluarga->id,
                        'hubungan_keluarga' => 'Pasangan',
                    ],
                    [
                        'nama' => $data['pasangan']['nama'],
                        'nik' => $data['pasangan']['nik'] ?? null,
                        'tempat_lahir' => $data['pasangan']['tempat_lahir'] ?? null,
                        'tanggal_lahir' => $data['pasangan']['tanggal_lahir'] ?? null,
                        'jenis_kelamin' => $data['pasangan']['jenis_kelamin'] ?? null,
                        'agama' => $data['pasangan']['agama'] ?? null,
                        'status_nikah' => 'Menikah',
                    ]
                );

                if ($request->hasFile('pasangan.foto_ktp')) {
                    $oldPath = $this->replaceDocument(
                        $request->file('pasangan.foto_ktp'),
                        'KTP',
                        ['warga_id' => $pasangan->id],
                        $filePaths
                    );
                    if ($oldPath) {
                        $oldFilePaths[] = $oldPath;
                    }
                }
            } else {
                $pasanganLama = Warga::with('dokumen')
                    ->where('keluarga_id', $keluarga->id)
                    ->where('hubungan_keluarga', 'Pasangan')
                    ->get();
                foreach ($pasanganLama as $itemPasangan) {
                    foreach ($itemPasangan->dokumen as $dok) {
                        if ($dok->file_path) {
                            $oldFilePaths[] = $dok->file_path;
                        }
                    }
                }
                Warga::where('keluarga_id', $keluarga->id)->where('hubungan_keluarga', 'Pasangan')->delete();
            }

            // 3. Anak
            $anakLama = Warga::with('dokumen')
                ->where('keluarga_id', $keluarga->id)
                ->where('hubungan_keluarga', 'Anak')
                ->get();
            foreach ($anakLama as $itemAnak) {
                foreach ($itemAnak->dokumen as $dok) {
                    if ($dok->file_path) {
                        $oldFilePaths[] = $dok->file_path;
                    }
                }
            }
            Warga::where('keluarga_id', $keluarga->id)->where('hubungan_keluarga', 'Anak')->delete();

            if (! empty($data['anak'])) {
                foreach ($data['anak'] as $index => $item) {
                    if (! empty($item['nama'])) {
                        $anakItem = Warga::create([
                            'keluarga_id' => $keluarga->id,
                            'nama' => $item['nama'],
                            'nik' => $item['nik'] ?? null,
                            'tanggal_lahir' => $item['tanggal_lahir'] ?? null,
                            'jenis_kelamin' => $item['jenis_kelamin'] ?? null,
                            'hubungan_keluarga' => 'Anak',
                            'status_nikah' => 'Belum Menikah',
                        ]);

                        if ($request->hasFile("anak.{$index}.foto_ktp")) {
                            $this->storeDocument(
                                $request->file("anak.{$index}.foto_ktp"),
                                'KTP',
                                ['warga_id' => $anakItem->id],
                                $filePaths
                            );
                        }
                    }
                }
            }

            // 4. Upload dokumen KK
            if ($request->hasFile('foto_kk')) {
                $oldPath = $this->replaceDocument(
                    $request->file('foto_kk'),
                    'KK',
                    ['keluarga_id' => $keluarga->id],
                    $filePaths
                );
                if ($oldPath) {
                    $oldFilePaths[] = $oldPath;
                }
            }

            // 5. Update status pendataan keluarga menjadi 'diajukan'
            $keluarga->update([
                'status_pendataan' => 'diajukan',
                'catatan_admin' => null,
            ]);

            DB::commit();

            foreach (array_unique($oldFilePaths) as $oldPath) {
                if (! Dokumen::where('file_path', $oldPath)->exists()
                    && ! Keluarga::where('dokumen_kk', $oldPath)->exists()
                    && Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            return redirect()
                ->route('warga.dashboard')
                ->with('success', 'Data keluarga berhasil dilengkapi dan diajukan ke Admin untuk diverifikasi.');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->deleteStoredFiles($filePaths);

            return back()->withErrors(['error' => 'Gagal menyimpan data: '.$e->getMessage()])->withInput();
        }
    }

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

        $fileName = 'data-warga-rt0411-'.now()->format('Y-m-d').'.csv';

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
