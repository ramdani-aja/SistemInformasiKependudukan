<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Keluarga;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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

        return $disk->download($path, $this->safeDownloadName($dokumen->nama_file, $path));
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

        return $disk->download($path, $this->safeDownloadName($keluarga->dokumen_kk, $path));
    }

    private function safeDownloadName(?string $name, string $path): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $baseName = pathinfo($name ?: basename($path), PATHINFO_FILENAME);
        $baseName = Str::of($baseName)
            ->replaceMatches('/[^A-Za-z0-9 _.-]+/', '')
            ->squish()
            ->trim(' .');

        return ($baseName->isNotEmpty() ? $baseName->toString() : 'dokumen').($extension ? '.'.$extension : '');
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
