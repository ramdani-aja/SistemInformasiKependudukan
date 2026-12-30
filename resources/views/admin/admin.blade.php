@extends('layouts.app')

@section('title', 'Admin - SIK RT 04/11')
@section('page-heading', 'Pengaturan Admin')

@section('content')
<div class="container-fluid p-4">

    {{-- Header halaman --}}
    <div class="sik-page-header">
        <div>
            <span class="sik-eyebrow">
                <i class="bi bi-gear-fill"></i>Pengaturan Akun
            </span>
            <h2 class="sik-page-title">Pengaturan Admin</h2>
            <p class="sik-page-subtitle">
                Kelola profil administrator dan keamanan akses sistem SIK RT 04/11.
            </p>
        </div>
        <a href="{{ route('admin.users') }}" class="btn btn-primary">
            <i class="bi bi-people-fill"></i>Kelola &amp; Verifikasi Akun Warga
        </a>
    </div>

    {{-- Profil Admin --}}
    <div class="dashboard-hero shadow-sm mb-4">
        <div class="dashboard-hero-content d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="resident-avatar flex-shrink-0" style="width: 68px; height: 68px; font-size: 26px;">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-1 text-white">{{ auth()->user()->name }}</h4>
                    <p class="mb-2 small" style="color: rgba(255,255,255,.82);">
                        {{ auth()->user()->jabatan ?? 'Administrator Sistem' }} &bull; {{ auth()->user()->email }}
                    </p>
                    <span class="sik-glass-chip py-1 px-3 small fw-semibold">
                        <i class="bi bi-check-circle-fill text-success-emphasis"></i>
                        <span>Akun Administrator Aktif</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Informasi Akun --}}
        <div class="col-12 col-lg-7">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                        <div class="sik-icon-box-sm bg-primary-subtle text-primary">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Informasi Akun</h5>
                            <p class="text-secondary small mb-0">Perbarui identitas pengurus yang tampil di sistem.</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', auth()->user()->name) }}" required>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Email</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', auth()->user()->email) }}" required>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Jabatan</label>
                                <input type="text" name="jabatan" class="form-control"
                                    value="{{ old('jabatan', auth()->user()->jabatan ?? 'Ketua RT 04') }}" required maxlength="100">
                                @error('jabatan')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Wilayah</label>
                                <input type="text" class="form-control bg-light" value="RT 04 / RW 11" readonly>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save"></i>Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Keamanan Akun --}}
        <div class="col-12 col-lg-5">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                        <div class="sik-icon-box-sm bg-warning-subtle text-warning">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Keamanan Akun</h5>
                            <p class="text-secondary small mb-0">Perbarui password secara berkala.</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Password Saat Ini</label>
                            <input type="password" name="current_password" class="form-control"
                                placeholder="Masukkan password saat ini" required>
                            @error('current_password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Password Baru</label>
                            <input type="password" name="password" class="form-control"
                                placeholder="Masukkan password baru" required>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control"
                                placeholder="Ulangi password baru" required>
                        </div>

                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="bi bi-key"></i>Ubah Password
                        </button>
                    </form>
                </div>
            </div>

            {{-- Informasi Sistem --}}
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="sik-icon-box bg-primary-subtle text-primary">
                            <i class="bi bi-building"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Sistem Informasi Kependudukan</h6>
                            <p class="text-secondary small mb-0">SIK RT 04/11 &bull; Kelurahan Ciburuy</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
