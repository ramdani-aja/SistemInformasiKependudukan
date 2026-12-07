<?php

namespace App\Http\Controllers;

use App\Models\Keluarga;
use App\Models\Komplek;
use App\Models\Rumah;
use App\Models\Warga;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Menghitung jumlah seluruh warga
        $totalWarga = Warga::count();

        // Menghitung jumlah seluruh rumah
        $totalRumah = Rumah::count();

        // Menghitung jumlah seluruh KK
        $totalKK = Keluarga::count();

        $totalKomplek = Komplek::count();

        // Mengambil kata kunci pencarian dari URL
        $search = trim($request->query('search', ''));

        // Menyiapkan hasil pencarian
        $hasilPencarian = null;

        if ($search !== '') {
            $hasilPencarian = Warga::with([
                'keluarga.rumah.komplek',
                'dokumen',
            ])
                ->where(function ($query) use ($search) {
                    $query->where('nama', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhereHas('keluarga', function ($keluarga) use ($search) {
                            $keluarga->where(
                                'no_kk',
                                'like',
                                "%{$search}%"
                            );
                        });
                })
                ->orderBy('nama')
                ->get();
        }

        return view('admin.dashboard', compact(
            'totalWarga',
            'totalRumah',
            'totalKK',
            'totalKomplek',
            'search',
            'hasilPencarian'
        ));
    }
}
