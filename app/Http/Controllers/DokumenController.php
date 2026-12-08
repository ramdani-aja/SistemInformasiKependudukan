<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    public function download(Dokumen $dokumen)
    {
        $disk = Storage::disk('public');
        $path = $dokumen->file_path;

        if (! $path) {
            abort(404);
        }

        if (! $disk->exists($path)) {
            abort(404);
        }

        return $disk->download($path, $dokumen->nama_file ?? basename($path));
    }

    public function destroy(Dokumen $dokumen): RedirectResponse
    {
        $disk = Storage::disk('public');
        $path = $dokumen->file_path;

        if ($path && $disk->exists($path) && ! $disk->delete($path)) {
            return back()->with('error', 'Gagal menghapus file dokumen.');
        }

        if (! $dokumen->delete()) {
            return back()->with('error', 'Gagal menghapus data dokumen.');
        }

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
}
