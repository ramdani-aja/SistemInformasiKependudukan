<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class KegiatanController extends Controller
{
    // Menampilkan atau mengirim file foto kegiatan sebagai response.
    public function photo(Request $request, Kegiatan $kegiatan): StreamedResponse
    {
        // Operator "?->" adalah nullsafe operator: tidak error meskipun user belum login.
        $isActiveAdmin = $request->user()?->role === 'admin'
            && $request->user()?->status === 'active';

        // Hentikan request dengan 404 jika kegiatan belum dipublikasi dan user bukan admin aktif.
        if ($kegiatan->status !== 'published' && ! $isActiveAdmin) {
            abort(404);
        }

        // Pilih disk penyimpanan bernama "public" untuk mengakses foto.
        $disk = Storage::disk('public');
        if (! $disk->exists($kegiatan->foto)) {
            abort(404);
        }

        return $disk->response($kegiatan->foto);
    }

    public function index(): View
    {
        // with() mengambil relasi user; latest() mengurutkan data; paginate() membatasi 10 data per halaman.
        $kegiatan = Kegiatan::with('user')
            ->latest('tanggal')
            ->paginate(10);

        return view('admin.kegiatan.index', compact('kegiatan'));
    }

    // Menampilkan form tambah kegiatan dan mengirim objek kosong sebagai nilai awal form.
    public function create(): View
    {
        return view('admin.kegiatan.form', [
            'kegiatan' => new Kegiatan,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Memanggil method milik controller ini untuk memvalidasi input form.
        $data = $this->validatedData($request, true);

        // Menyimpan file foto ke folder "kegiatan" pada disk public.
        $photoPath = $request->file('foto')->store('kegiatan', 'public');

        // Laravel mengembalikan false jika penyimpanan file gagal.
        if ($photoPath === false) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan foto kegiatan.');
        }

        // try/catch menjaga foto juga dibersihkan jika penyimpanan data gagal.
        try {
            // Spread "...$data" mengambil semua pasangan key/value hasil validasi.
            Kegiatan::create([
                ...$data,
                // Menambahkan id user yang sedang login sebagai pembuat kegiatan.
                'user_id' => $request->user()->id,
                'foto' => $photoPath,
            ]);
        } catch (Throwable $exception) {
            // Hapus foto sementara bila penyimpanan data ke database gagal.
            if (! Storage::disk('public')->delete($photoPath)) {
                report($exception);

                return back()
                    ->withInput()
                    ->with('error', 'Kegiatan gagal disimpan dan foto sementara gagal dibersihkan.');
            }

            // Lempar kembali error asli agar Laravel menanganinya.
            throw $exception;
        }

        // Arahkan kembali ke halaman daftar dengan pesan sukses.
        return redirect()
            ->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    // Menampilkan form edit; $kegiatan otomatis diisi berdasarkan id pada URL.
    public function edit(Kegiatan $kegiatan): View
    {
        return view('admin.kegiatan.form', compact('kegiatan'));
    }

    // Memperbarui data kegiatan dan mengganti foto lama jika ada foto baru.
    public function update(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $data = $this->validatedData($request, false);
        $oldPhotoPath = $kegiatan->foto;
        $newPhotoPath = null;

        // hasFile() mengecek apakah pengguna benar-benar mengunggah file foto baru.
        if ($request->hasFile('foto')) {
            $newPhotoPath = $request->file('foto')->store('kegiatan', 'public');

            if ($newPhotoPath === false) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal menyimpan foto kegiatan.');
            }
        }

        // Jika update gagal, hapus foto baru supaya tidak menjadi file sampah.
        try {
            $kegiatan->update([
                ...$data,
                // Operator "??" memakai foto lama jika tidak ada foto baru.
                'foto' => $newPhotoPath ?? $oldPhotoPath,
            ]);
        } catch (Throwable $exception) {
            if (
                $newPhotoPath !== null
                && ! Storage::disk('public')->delete($newPhotoPath)
            ) {
                report($exception);

                return back()
                    ->withInput()
                    ->with('error', 'Perubahan kegiatan gagal dan foto sementara gagal dibersihkan.');
            }

            throw $exception;
        }

        // Jika ada foto baru, hapus foto lama setelah data kegiatan berhasil diperbarui.
        if (
            $newPhotoPath !== null
            && Storage::disk('public')->exists($oldPhotoPath)
            && ! Storage::disk('public')->delete($oldPhotoPath)
        ) {
            return back()->with('error', 'Kegiatan diperbarui, tetapi foto lama gagal dihapus.');
        }

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    // Menghapus data kegiatan beserta foto terkait.
    public function destroy(Kegiatan $kegiatan): RedirectResponse
    {
        $photoPath = $kegiatan->foto;

        // delete() mengembalikan true jika data berhasil dihapus dari database.
        if (! $kegiatan->delete()) {
            return back()->with('error', 'Gagal menghapus data kegiatan.');
        }

        // Cek dan hapus foto jika file-nya masih ada di penyimpanan.
        if (
            $photoPath
            && Storage::disk('public')->exists($photoPath)
            && ! Storage::disk('public')->delete($photoPath)
        ) {
            return back()->with('error', 'Kegiatan dihapus, tetapi foto gagal dihapus.');
        }

        // back() mengembalikan pengguna ke halaman sebelumnya.
        return back()->with('success', 'Kegiatan berhasil dihapus.');
    }

    // Method private hanya dapat dipanggil dari dalam controller ini.
    private function validatedData(Request $request, bool $photoRequired): array
    {
        // validate() memeriksa dan mengambil input yang sesuai aturan Laravel.
        return $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'tanggal' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:255'],
            'foto' => [
                // Foto wajib saat tambah, tetapi boleh kosong saat edit.
                $photoRequired ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'status' => ['required', 'in:draft,published'],
        ]);
    }
}
