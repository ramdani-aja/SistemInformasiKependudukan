<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Pengumuman;
use Illuminate\Contracts\View\View;

class InformasiWargaController extends Controller
{
    public function pengumuman(): View
    {
        $pengumuman = Pengumuman::where('status', 'published')
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('warga.pengumuman.index', compact('pengumuman'));
    }

    public function detailPengumuman(Pengumuman $pengumuman): View
    {
        if ($pengumuman->status !== 'published') {
            abort(404);
        }

        return view('warga.pengumuman.show', compact('pengumuman'));
    }

    public function kegiatan(): View
    {
        $today = now(config('app.timezone'))->toDateString();
        $kegiatan = Kegiatan::publishedInDisplayOrder($today)
            ->paginate(12)
            ->withQueryString();

        return view('warga.kegiatan.index', compact('kegiatan', 'today'));
    }

    public function detailKegiatan(Kegiatan $kegiatan): View
    {
        if ($kegiatan->status !== 'published') {
            abort(404);
        }

        $today = now(config('app.timezone'))->toDateString();

        return view('warga.kegiatan.show', compact('kegiatan', 'today'));
    }
}
