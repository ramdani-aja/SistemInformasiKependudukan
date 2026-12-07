<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Pengumuman;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->status === 'pending') {
                Auth::logout();

                return back()
                    ->withErrors(['email' => 'Akun Anda masih menunggu persetujuan dari Administrator.'])
                    ->onlyInput('email');
            }

            if ($user->status === 'rejected') {
                Auth::logout();

                return back()
                    ->withErrors(['email' => 'Akun Anda telah ditolak oleh Administrator.'])
                    ->onlyInput('email');
            }

            $request->session()->regenerate();

            if ($user->role === 'admin') {
                return redirect()
                    ->intended(route('dashboard'))
                    ->with('success', 'Selamat datang, Administrator RT 04/11!');
            }

            return redirect()
                ->intended(route('warga.dashboard'))
                ->with('success', 'Selamat datang, Warga RT 04/11!');
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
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

        $warga = Warga::where('nik', $request->nik)->first();

        if (! $warga) {
            return back()
                ->withErrors(['nik' => 'NIK tidak terdaftar sebagai warga RT 04/11.'])
                ->withInput();
        }

        $existingUser = User::where('warga_id', $warga->id)->first();
        if ($existingUser) {
            return back()
                ->withErrors(['nik' => 'NIK ini sudah terdaftar dengan akun lain.'])
                ->withInput();
        }

        User::create([
            'name' => $warga->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'warga',
            'status' => 'pending',
            'warga_id' => $warga->id,
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Pendaftaran berhasil! Silakan tunggu persetujuan dari Administrator.');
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
                Rule::unique('users', 'email')->ignore($user->id),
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

        $query = User::with('warga.keluarga.rumah.komplek')->where('role', 'warga');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('warga', fn ($wq) => $wq->where('nik', 'like', "%{$search}%"));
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
        $user = User::findOrFail($id);
        $user->update(['status' => 'active']);

        return back()->with('success', 'Akun warga berhasil disetujui (aktif).');
    }

    public function rejectUser(string $id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'rejected']);

        return back()->with('success', 'Akun warga ditolak.');
    }

    public function home(Request $request)
    {
        $hasilWarga = collect();
        $today = now(config('app.timezone'))->toDateString();
        $pengumuman = Pengumuman::with('user')
            ->where('status', 'published')
            ->latest('published_at')
            ->take(5)
            ->get();
        $kegiatan = Kegiatan::with('user')
            ->publishedInDisplayOrder($today)
            ->take(6)
            ->get();

        if ($request->filled('cari')) {
            $hasilWarga = Warga::with('keluarga.rumah.komplek')
                ->where('nama', 'like', '%'.$request->input('cari').'%')
                ->get()
                ->map(fn (Warga $warga) => [
                    'nama' => $warga->nama,
                    'komplek' => $warga->keluarga?->rumah?->komplek?->nama_komplek
                        ?? 'Belum diketahui',
                ]);
        }

        return view('home', compact('hasilWarga', 'pengumuman', 'kegiatan'));
    }

    public function wargaDashboard()
    {
        $today = now(config('app.timezone'))->toDateString();
        $pengumuman = Pengumuman::where('status', 'published')
            ->latest('published_at')
            ->take(5)
            ->get();
        $kegiatan = Kegiatan::publishedInDisplayOrder($today)
            ->take(6)
            ->get();

        return view('warga.dashboard', compact('pengumuman', 'kegiatan', 'today'));
    }
}
