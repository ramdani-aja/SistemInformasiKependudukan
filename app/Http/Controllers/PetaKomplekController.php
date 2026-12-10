<?php

namespace App\Http\Controllers;

use App\Models\Rumah;
use App\Models\Warga;
use App\Models\Peta;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetaKomplekController extends Controller
{
    public function index(Request $request): View
    {
        $isAdmin = Auth::check() && Auth::user()->role === 'admin';
        $wargaTerpilih = null;
        $rumahTerpilih = null;
        $rumahTerpilihId = null;
        $filterKomplekTerpilih = 'Semua';

        if ($request->query('warga')) {
            $query = Warga::query();

            if ($isAdmin) {
                $query->with('keluarga.rumah.komplek');
            } else {
                $query->select(['id', 'nama', 'keluarga_id'])->with([
                    'keluarga:id,rumah_id',
                    'keluarga.rumah:id,komplek_id,nomor_rumah,latitude,longitude',
                    'keluarga.rumah.komplek:id,nama_komplek',
                ]);
            }

            $wargaTerpilih = $query->findOrFail(
                $request->query('warga')
            );
        }

        if ($wargaTerpilih && $wargaTerpilih->keluarga) {
            $rumahTerpilihId = $wargaTerpilih->keluarga->rumah_id;
            $rumahTerpilih = $wargaTerpilih->keluarga->rumah;
        }

        if ($rumahTerpilih) {
            if ($rumahTerpilih->komplek) {
                $filterKomplekTerpilih =
                    $rumahTerpilih->komplek->nama_komplek;
            }
        }

        $alamatPeta = '';

        if ($isAdmin && $wargaTerpilih) {
            $bagianAlamat = [
                $wargaTerpilih->alamat,
                $rumahTerpilih ? $rumahTerpilih->alamat : null,
                $rumahTerpilih && $rumahTerpilih->komplek
                    ? $rumahTerpilih->komplek->nama_komplek
                    : null,
                $rumahTerpilih ? $rumahTerpilih->nomor_rumah : null,
                'RT 04 RW 11',
            ];

            $alamatBersih = [];

            foreach ($bagianAlamat as $bagian) {
                if ($bagian) {
                    $alamatBersih[] = $bagian;
                }
            }

            $alamatPeta = implode(', ', $alamatBersih);
        }

        // Mengambil data rumah beserta komplek dan warga.
        $daftarRumah = Rumah::with([
            'komplek',
            'keluarga.warga',
        ])->get();

        $lokasiRumah = [];
        $daftarKomplek = [];
        $totalWarga = 0;
        $adaRumahBerkoordinat = false;

        foreach ($daftarRumah as $rumah) {
            $daftarWarga = [];

            foreach ($rumah->keluarga as $keluarga) {
                foreach ($keluarga->warga as $warga) {
                    if (! in_array($warga->nama, $daftarWarga)) {
                        $daftarWarga[] = $warga->nama;
                    }
                }
            }

            $namaKomplek = $rumah->komplek
                ? $rumah->komplek->nama_komplek
                : null;

            if (
                $namaKomplek &&
                ! in_array($namaKomplek, $daftarKomplek)
            ) {
                $daftarKomplek[] = $namaKomplek;
            }

            $lokasiRumah[] = [
                'id' => $rumah->id,
                'komplek' => $namaKomplek,
                'nomor' => $rumah->nomor_rumah,
                'alamat' => $isAdmin ? $rumah->alamat : null,
                'latitude' => $rumah->latitude,
                'longitude' => $rumah->longitude,
                'warga' => $daftarWarga,
            ];

            $totalWarga += count($daftarWarga);

            if (
                $rumah->latitude !== null &&
                $rumah->longitude !== null
            ) {
                $adaRumahBerkoordinat = true;
            }
        }

        $jumlahKomplek = count($daftarKomplek);

        // Mengambil konfigurasi peta dari tabel peta.
        $daftarPeta = Peta::with('komplek')->get();

        $konfigurasiPeta = [];

        foreach ($daftarPeta as $peta) {
            $konfigurasiPeta[] = [
                'komplek_id' => $peta->komplek_id,
                'nama_komplek' => $peta->komplek
                    ? $peta->komplek->nama_komplek
                    : null,
                'center_latitude' => $peta->center_latitude,
                'center_longitude' => $peta->center_longitude,
                'zoom_level' => $peta->zoom_level,
                'batas_area' => $peta->batas_area,
            ];
        }

        return view('warga.peta-komplek', [
            'lokasiRumah' => $lokasiRumah,
            'rumahTerpilihId' => $rumahTerpilihId,
            'wargaTerpilih' => $wargaTerpilih,
            'namaWargaTerpilih' => $wargaTerpilih
                ? $wargaTerpilih->nama
                : '',
            'rumahTerpilih' => $rumahTerpilih,
            'filterKomplekTerpilih' => $filterKomplekTerpilih,
            'alamatPeta' => $alamatPeta,
            'totalWarga' => $totalWarga,
            'jumlahKomplek' => $jumlahKomplek,
            'adaRumahBerkoordinat' => $adaRumahBerkoordinat,
            'isAdmin' => $isAdmin,
            'konfigurasiPeta' => $konfigurasiPeta,
        ]);
    }
}
