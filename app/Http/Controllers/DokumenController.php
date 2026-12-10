<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Keluarga;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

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

    public function downloadFamilyCard(Keluarga $keluarga)
    {
        $path = $keluarga->dokumen_kk;

        if (! $path) {
            abort(404);
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            abort(404);
        }

        return $disk->download($path, basename($path));
    }

    public function destroy(Dokumen $dokumen): RedirectResponse
    {
        $disk = Storage::disk('public');
        $path = $dokumen->file_path;

        if ($path && $disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('Gagal menghapus file dokumen.');
        }

        if (! $dokumen->delete()) {
            throw new RuntimeException('Gagal menghapus data dokumen.');
        }

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
}
