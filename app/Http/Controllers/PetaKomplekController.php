<?php

namespace App\Http\Controllers;

use App\Models\Keluarga;
use App\Models\Rumah;
use App\Models\Warga;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PetaKomplekController extends Controller
{
    public function index(Request $request): View
    {
        $isAdmin = $request->user()?->role === 'admin';
        $wargaTerpilih = null;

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

            $wargaTerpilih = $query->findOrFail($request->query('warga'));
        }

        $rumahTerpilihId = $wargaTerpilih?->keluarga?->rumah_id;
        $lokasiRumah = Rumah::with(['komplek', 'keluarga.warga'])
            ->get()
            ->map(fn (Rumah $rumah) => [
                'id' => $rumah->id,
                'komplek' => $rumah->komplek?->nama_komplek,
                'nomor' => $rumah->nomor_rumah,
                'alamat' => $isAdmin ? $rumah->alamat : null,
                'latitude' => $rumah->latitude,
                'longitude' => $rumah->longitude,
                'warga' => $rumah->keluarga
                    ->flatMap(fn (Keluarga $keluarga) => $keluarga->warga)
                    ->pluck('nama')
                    ->unique()
                    ->values(),
            ]);

        return view('warga.peta-komplek', compact(
            'lokasiRumah',
            'rumahTerpilihId',
            'wargaTerpilih',
            'isAdmin'
        ));
    }
}
