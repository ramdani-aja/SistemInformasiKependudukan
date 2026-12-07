
@extends('layouts.app')

@section('title', 'Admin - SIK RT 04/11')
@section('page-heading', 'Pengaturan Admin')

@section('content')
<div class="container-fluid p-4">

    {{-- Header halaman --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Pengaturan Admin</h4>
        <p class="text-secondary mb-0">
            Kelola informasi akun administrator SIK RT 04/11.
        </p>
    </div>

    {{-- Profil Admin --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary text-white d-flex
                            justify-content-center align-items-center"
                    style="width: 70px; height: 70px; font-size: 24px;">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <h5 class="fw-bold mb-1">{{ auth()->user()->name }}</h5>
                    <p class="text-secondary mb-2">
                        Administrator Sistem
                    </p>
                    <span class="badge text-bg-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Akun Administrator
                    </span>
                </div>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- Informasi Akun --}}
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <a href="{{ route('admin.users') }}" class="btn btn-primary mb-3">
                        <i class="bi bi-people-fill me-1"></i> Kelola & Verifikasi Akun Warga
                    </a>

                    <h5 class="fw-bold mb-1">Informasi Akun</h5>
                    <p class="text-secondary small mb-4">
                        Informasi administrator yang mengelola sistem.
                    </p>

                    <form action="{{ route('admin.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Lengkap
                            </label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', auth()->user()->name) }}" required>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Email
                            </label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', auth()->user()->email) }}" required>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Jabatan
                            </label>
                            <input type="text" name="jabatan" class="form-control"
                                value="{{ old('jabatan', auth()->user()->jabatan ?? 'Ketua RT 04') }}" required maxlength="100">
                            @error('jabatan')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Wilayah
                            </label>
                            <input type="text" class="form-control" value="RT 04 / RW 11" readonly>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Keamanan Akun --}}
        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-shield-lock text-primary fs-4"></i>
                        <h5 class="fw-bold mb-0">Keamanan Akun</h5>
                    </div>

                    <p class="text-secondary small mb-4">
                        Perbarui password untuk menjaga keamanan
                        akun administrator.
                    </p>

                    <form action="{{ route('admin.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Password Saat Ini
                            </label>
                            <input type="password" name="current_password" class="form-control" placeholder="Masukkan password saat ini"
                                required>
                            @error('current_password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Password Baru
                            </label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password baru"
                                required>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Konfirmasi Password Baru
                            </label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru"
                                required>
                        </div>

                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="bi bi-key me-2"></i>
                            Ubah Password
                        </button>
                    </form>
                </div>
            </div>

            {{-- Informasi Sistem --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-primary-subtle
                                    text-primary p-3">
                            <i class="bi bi-building fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">
                                Sistem Informasi Kependudukan
                            </h6>
                            <p class="text-secondary small mb-0">
                                SIK RT 04/11
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
