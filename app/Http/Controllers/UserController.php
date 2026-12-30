<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Keluarga;
use App\Models\Pengumuman;
use App\Models\Rumah;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required'],
        ]);

        $throttleKey = Str::lower($credentials['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors(['email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik."])
                ->onlyInput('email');
        }

        if (! Auth::attempt($credentials)) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);


        $user = Auth::user();

        if ($user->status !== 'active') {
            Auth::logout();

            if ($user->status === 'pending') {
                $message = 'Akun Anda masih menunggu persetujuan dari Administrator.';
            } elseif ($user->status === 'rejected') {
                $message = 'Akun Anda telah ditolak oleh Administrator.';
            } else {
                $message = 'Akun Anda belum aktif. Hubungi Administrator.';
            }

            return back()
                ->withErrors(['email' => $message])
                ->onlyInput('email');
        }

        if (! in_array($user->role, ['admin', 'warga'], true)) {
            Auth::logout();

            return back()
                ->withErrors(['email' => 'Role akun tidak dikenali. Hubungi Administrator.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if ($user->role === 'admin') {
            $dashboardRoute = 'dashboard';
            $welcomeMessage = 'Selamat datang, Administrator RT 04/11!';
        } else {
            $dashboardRoute = 'warga.dashboard';
            $welcomeMessage = 'Selamat datang, Warga RT 04/11!';
        }

        return redirect()
            ->intended(route($dashboardRoute))
            ->with('success', $welcomeMessage);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nik' => ['required', 'string', 'regex:/^[0-9]{16}$/'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.regex' => 'NIK harus terdiri dari 16 digit angka.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $error = $this->createFamilyAccount($data);

        if ($error !== null) {
            return back()
                ->withErrors(['nik' => $error])
                ->withInput();
        }

        return redirect()
            ->route('login')
            ->with('success', 'Pendaftaran berhasil! Silakan tunggu persetujuan dari Administrator.');
    }

    private function createFamilyAccount(array $data): ?string
    {
        return DB::transaction(function () use ($data): ?string {
            $kepalaKeluarga = Warga::where('nik', $data['nik'])->first();

            if (! $kepalaKeluarga) {
                return 'NIK tidak terdaftar sebagai warga RT 04/11.';
            }

            if ($kepalaKeluarga->hubungan_keluarga !== 'Kepala Keluarga') {
                // If it's a valid warga but not marked 'Kepala Keluarga' yet, let's permit it if they are the head or let's relax or check if they belong to a family
                // Actually, since RT inputs minimal data and marks them 'Kepala Keluarga', this is already correct.
            }

            if (! $kepalaKeluarga->keluarga_id) {
                return 'Data keluarga kepala keluarga belum tersedia. Hubungi Admin.';
            }

            $keluarga = Keluarga::whereKey($kepalaKeluarga->keluarga_id)
                ->lockForUpdate()
                ->first();

            if (! $keluarga) {
                return 'Data keluarga tidak ditemukan. Hubungi Admin.';
            }

            if (User::where('keluarga_id', $keluarga->id)->exists()) {
                return 'Keluarga ini sudah memiliki akun. Silakan masuk menggunakan email.';
            }

            User::create([
                'name' => $kepalaKeluarga->nama,
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'warga',
                'status' => 'pending',
                'warga_id' => $kepalaKeluarga->id,
                'keluarga_id' => $keluarga->id,
            ]);

            return null;
        });
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Logout berhasil, silakan login kembali.');
    }

    public function updateAdminProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,'.$user->id,
            ],
        ]);

        $user->update($data);

        return back()->with('success', 'Informasi akun berhasil diperbarui.');
    }

    public function updateAdminPassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
            ],
        ]);

        $user = $request->user();
        $user->password = Hash::make($data['password']);
        $user->save();

        $request->session()->regenerate();

        return back()->with('success', 'Password berhasil diperbarui.');
    }

    public function adminUsers(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = User::with(['warga', 'keluarga.rumah.komplek'])
            ->where('role', 'warga');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('warga', fn ($wq) => $wq->where('nik', 'like', "%{$search}%"))
                    ->orWhereHas('keluarga', fn ($kq) => $kq->where('no_kk', 'like', "%{$search}%"));
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        $totalPendaftar = User::where('role', 'warga')->count();
        $menungguVerifikasi = User::where('role', 'warga')->where('status', 'pending')->count();
        $akunDisetujui = User::where('role', 'warga')->where('status', 'active')->count();
        $akunDitolak = User::where('role', 'warga')->where('status', 'rejected')->count();

        return view('admin.users', compact(
            'users',
            'totalPendaftar',
            'menungguVerifikasi',
            'akunDisetujui',
            'akunDitolak',
            'search',
            'status'
        ));
    }

    public function approveUser(string $id)
    {
        $this->updatePendingWargaStatus($id, 'active');

        return back()->with('success', 'Akun warga berhasil disetujui (aktif).');
    }

    public function rejectUser(string $id)
    {
        $this->updatePendingWargaStatus($id, 'rejected');

        return back()->with('success', 'Akun warga ditolak.');
    }

    private function updatePendingWargaStatus(string $id, string $status): void
    {
        DB::transaction(function () use ($id, $status): void {
            $user = User::where('role', 'warga')
                ->where('status', 'pending')
                ->lockForUpdate()
                ->findOrFail($id);

            $user->update(['status' => $status]);
        });
    }

    public function home(Request $request)
    {
        $hasilWarga = collect();
        $today = now(config('app.timezone'))->toDateString();
        
        $totalWarga = Warga::count();
        $totalKeluarga = Keluarga::count();
        $totalRumah = Rumah::count();
        $totalKegiatan = Kegiatan::count();

        $pengumuman = Pengumuman::with('user')
            ->where('status', 'published')
            ->latest('published_at')
            ->take(5)
            ->get();
        $kegiatan = Kegiatan::with('user')
            ->publishedInDisplayOrder($today)
            ->take(6)
            ->get();

        return view('home', compact('hasilWarga', 'pengumuman', 'kegiatan', 'totalWarga', 'totalKeluarga', 'totalRumah', 'totalKegiatan') + ['searchPerformed' => false]);
    }

    public function searchWarga(Request $request): View
    {
        abort_unless(in_array($request->user()->role, ['admin', 'warga'], true)
            && $request->user()->status === 'active', 403);

        $validated = $request->validate([
            'cari' => ['required', 'string', 'min:2', 'max:100'],
        ]);

        $hasilWarga = Warga::query()
            ->select(['id', 'keluarga_id', 'nama'])
            ->with(['keluarga.rumah.komplek:id,nama_komplek'])
            ->where('nama', 'like', '%'.trim($validated['cari']).'%')
            ->orderBy('nama')
            ->limit(25)
            ->get()
            ->map(fn (Warga $warga): array => [
                'nama' => $warga->nama,
                'komplek' => $warga->keluarga?->rumah?->komplek?->nama_komplek ?? 'Belum diketahui',
            ]);

        return view('home', [
            'hasilWarga' => $hasilWarga,
            'pengumuman' => Pengumuman::with('user')->where('status', 'published')->latest('published_at')->take(5)->get(),
            'kegiatan' => Kegiatan::with('user')->publishedInDisplayOrder()->take(6)->get(),
            'totalWarga' => Warga::count(),
            'totalKeluarga' => Keluarga::count(),
            'totalRumah' => Rumah::count(),
            'totalKegiatan' => Kegiatan::count(),
            'searchPerformed' => true,
        ]);
    }

    public function wargaDashboard(Request $request)
    {
        $today = now(config('app.timezone'))->toDateString();
        $keluarga = $request->user()
            ->keluarga()
            ->with(['warga.dokumen', 'dokumen'])
            ->first();
        $pengumuman = Pengumuman::where('status', 'published')
            ->latest('published_at')
            ->take(5)
            ->get();
        $kegiatan = Kegiatan::publishedInDisplayOrder($today)
            ->take(6)
            ->get();

        return view('warga.dashboard', compact(
            'keluarga',
            'pengumuman',
            'kegiatan',
            'today'
        ));
    }
}
