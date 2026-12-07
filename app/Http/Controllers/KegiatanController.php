<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class KegiatanController extends Controller
{
    public function photo(Request $request, Kegiatan $kegiatan): StreamedResponse
    {
        $isActiveAdmin = $request->user()?->role === 'admin'
            && $request->user()?->status === 'active';

        abort_unless(
            $kegiatan->status === 'published' || $isActiveAdmin,
            404
        );

        $disk = Storage::disk('public');
        abort_unless($disk->exists($kegiatan->foto), 404);

        return $disk->response($kegiatan->foto);
    }

    public function index(): View
    {
        $kegiatan = Kegiatan::with('user')
            ->latest('tanggal')
            ->paginate(10);

        return view('admin.kegiatan.index', compact('kegiatan'));
    }

    public function create(): View
    {
        return view('admin.kegiatan.form', [
            'kegiatan' => new Kegiatan,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request, true);
        $photoPath = $request->file('foto')->store('kegiatan', 'public');

        if ($photoPath === false) {
            throw new RuntimeException('Gagal menyimpan foto kegiatan.');
        }

        try {
            Kegiatan::create([
                ...$data,
                'user_id' => $request->user()->id,
                'foto' => $photoPath,
            ]);
        } catch (Throwable $exception) {
            if (! Storage::disk('public')->delete($photoPath)) {
                throw new RuntimeException(
                    'Kegiatan gagal disimpan dan foto sementara gagal dibersihkan.',
                    0,
                    $exception
                );
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan): View
    {
        return view('admin.kegiatan.form', compact('kegiatan'));
    }

    public function update(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $data = $this->validatedData($request, false);
        $oldPhotoPath = $kegiatan->foto;
        $newPhotoPath = null;

        if ($request->hasFile('foto')) {
            $newPhotoPath = $request->file('foto')->store('kegiatan', 'public');

            if ($newPhotoPath === false) {
                throw new RuntimeException('Gagal menyimpan foto kegiatan.');
            }
        }

        try {
            $kegiatan->update([
                ...$data,
                'foto' => $newPhotoPath ?? $oldPhotoPath,
            ]);
        } catch (Throwable $exception) {
            if (
                $newPhotoPath !== null
                && ! Storage::disk('public')->delete($newPhotoPath)
            ) {
                throw new RuntimeException(
                    'Perubahan kegiatan gagal dan foto sementara gagal dibersihkan.',
                    0,
                    $exception
                );
            }

            throw $exception;
        }

        if (
            $newPhotoPath !== null
            && Storage::disk('public')->exists($oldPhotoPath)
            && ! Storage::disk('public')->delete($oldPhotoPath)
        ) {
            throw new RuntimeException('Kegiatan diperbarui, tetapi foto lama gagal dihapus.');
        }

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan): RedirectResponse
    {
        $photoPath = $kegiatan->foto;
        if (! $kegiatan->delete()) {
            throw new RuntimeException('Gagal menghapus data kegiatan.');
        }

        if (
            $photoPath
            && Storage::disk('public')->exists($photoPath)
            && ! Storage::disk('public')->delete($photoPath)
        ) {
            throw new RuntimeException('Kegiatan dihapus, tetapi foto gagal dihapus.');
        }

        return back()->with('success', 'Kegiatan berhasil dihapus.');
    }

    private function validatedData(Request $request, bool $photoRequired): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'tanggal' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:255'],
            'foto' => [
                $photoRequired ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'status' => ['required', 'in:draft,published'],
        ]);
    }
}
