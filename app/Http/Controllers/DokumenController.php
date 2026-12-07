<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DokumenController extends Controller
{
    public function download(Dokumen $dokumen): StreamedResponse
    {
        $disk = Storage::disk('public');
        $path = $dokumen->file_path;
    
        abort_unless($path && $disk->exists($path), 404);

        return $disk->download($path, $dokumen->nama_file ?? basename($path));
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
