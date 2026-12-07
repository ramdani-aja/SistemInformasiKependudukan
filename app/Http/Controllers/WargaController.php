<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Keluarga;
use App\Models\Komplek;
use App\Models\Rumah;
use App\Models\Warga;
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
            });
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
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'nik' => ['required', 'string', 'max:20', 'unique:warga,nik'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'agama' => ['nullable', 'string', 'max:30'],
            'no_hp' => ['nullable', 'string', 'max:20'],

            'status_pernikahan' => [
                'required',
                'in:Belum Menikah,Menikah',
            ],

            'asal_warga' => ['nullable', 'in:Asli Ciburuy,Pendatang'],
            'asal_daerah' => ['nullable', 'string', 'max:100'],
            'tahun_mulai_tinggal' => [
                'nullable', 'integer', 'digits:4',
            ],

            // Rumah dan keluarga.
            'komplek' => ['required', 'in:E1,E2,E3'],
            'nomor_rumah' => ['required', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'no_kk' => ['required', 'string', 'max:20', 'unique:keluarga,no_kk'],

            // Pasangan.
            'nama_pasangan' => [
                'nullable', 'required_if:status_pernikahan,Menikah',
                'string', 'max:100',
            ],
            'nik_pasangan' => [
                'nullable', 'required_if:status_pernikahan,Menikah',
                'string', 'max:20', 'unique:warga,nik',
            ],
            'tanggal_lahir_pasangan' => ['nullable', 'date'],

            // Anak. Form menggunakan array anak[nama][], dan seterusnya.
            'anak' => ['nullable', 'array'],
            'anak.nama' => ['nullable', 'array'],
            'anak.nama.*' => ['nullable', 'string', 'max:100'],
            'anak.nik' => ['nullable', 'array'],
            'anak.nik.*' => [
                'nullable', 'required_with:anak.nama.*',
                'string', 'max:20', 'distinct', 'unique:warga,nik',
            ],
            'anak.tanggal_lahir' => ['nullable', 'array'],
            'anak.tanggal_lahir.*' => ['nullable', 'date'],
            'anak.jenis_kelamin' => ['nullable', 'array'],
            'anak.jenis_kelamin.*' => [
                'nullable', 'in:Laki-laki,Perempuan',
            ],

            // Dokumen.
            'foto_ktp' => [
                'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048',
            ],
            'foto_kk' => [
                'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048',
            ],
        ]);

        // Jangan membuat anggota keluarga tanpa nama.
        $anak = collect($data['anak']['nama'] ?? [])
            ->map(function ($nama, $index) use ($data) {
                return [
                    'nama' => trim($nama ?? ''),
                    'nik' => $data['anak']['nik'][$index] ?? null,
                    'tanggal_lahir' => $data['anak']['tanggal_lahir'][$index] ?? null,
                    'jenis_kelamin' => $data['anak']['jenis_kelamin'][$index] ?? null,
                ];
            })
            ->filter(fn ($item) => $item['nama'] !== '')
            ->values();

        // Periksa kembali agar setiap anak yang diisi memiliki NIK.
        foreach ($anak as $item) {
            if (empty($item['nik'])) {
                return back()
                    ->withErrors(['anak' => 'NIK setiap anak wajib diisi.'])
                    ->withInput();
            }
        }

        $filePaths = [];

        try {
            DB::transaction(function () use (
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
                if (
                    $data['status_pernikahan'] === 'Menikah'
                    && ! empty($data['nama_pasangan'])
                ) {
                    Warga::create([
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

                // 7. Simpan semua anak dengan keluarga_id yang sama.
                foreach ($anak as $item) {
                    Warga::create([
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
                }

                // 8. Simpan dokumen yang tersedia.
                foreach ([
                    'foto_ktp' => 'KTP',
                    'foto_kk' => 'KK',
                ] as $field => $jenis) {
                    if ($request->hasFile($field)) {
                        $file = $request->file($field);
                        $path = $file->store('dokumen-warga', 'public');

                        if ($path === false) {
                            throw new \RuntimeException(
                                'Gagal menyimpan dokumen.'
                            );
                        }

                        $filePaths[] = $path;

                        $dokumenData = [
                            'jenis_dokumen' => $jenis,
                            'nama_file' => $file->getClientOriginalName(),
                            'file_path' => $path,
                        ];

                        if ($jenis === 'KTP') {
                            $dokumenData['warga_id'] = $kepala->id;
                        } else {
                            $dokumenData['keluarga_id'] = $keluarga->id;
                        }

                        Dokumen::create($dokumenData);
                    }
                }
            });
        } catch (\Throwable $e) {
            // Hapus file jika penyimpanan database gagal.
            foreach ($filePaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('data-warga')
            ->with('success', 'Data keluarga berhasil ditambahkan.');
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
        $warga = Warga::with('keluarga.rumah.komplek')->findOrFail($id);

        return view('admin.data-warga.edit-data-warga', compact('warga'));
    }

    // Menyimpan perubahan data warga
    public function update(Request $request, string $id)
    {
        $warga = Warga::findOrFail($id);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nik' => [
                'required',
                'string',
                'max:20',
                Rule::unique('warga', 'nik')->ignore($warga->id),
            ],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'agama' => ['nullable', 'string', 'max:30'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'status_nikah' => ['nullable', 'in:Belum Menikah,Menikah'],
            'hubungan_keluarga' => ['nullable', 'string', 'max:30'],
            'asal_warga' => ['nullable', 'in:Asli Ciburuy,Pendatang'],
            'asal_daerah' => ['nullable', 'string', 'max:100'],
            'tahun_mulai_tinggal' => ['nullable', 'integer', 'digits:4'],
        ]);

        $warga->update($data);

        return redirect()
            ->route('data-warga')
            ->with('success', 'Data warga berhasil diperbarui.');
    }

    // Menghapus data warga
    public function destroy(string $id)
    {
        $warga = Warga::findOrFail($id);
        $warga->delete();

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
