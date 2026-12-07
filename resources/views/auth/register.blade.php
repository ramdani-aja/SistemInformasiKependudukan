@extends('layouts.app')

@section('content')
    <div class="login-page min-vh-100 d-flex align-items-center justify-content-center py-5 px-3">
        <div class="card border-0" style="width: 100%; max-width: 480px; background: rgba(255,255,255,.96);">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="auth-brand-mark">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark">SIK RT 05/11</div>
                        <small class="text-secondary">Registrasi Akun Warga</small>
                    </div>
                </div>

                <div class="mb-4">
                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle mb-3 px-3 py-2">
                        <i class="bi bi-person-badge me-1"></i>Pendaftaran Akun Keluarga
                    </span>
                    <h1 class="h3 fw-bold text-dark mb-2">Daftar Akun Warga</h1>
                    <p class="text-secondary mb-0 small">
                        Satu keluarga hanya dapat memiliki satu akun. Masukkan NIK kepala keluarga yang terdaftar beserta email dan password.
                    </p>
                </div>

                <form action="{{ route('register.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nik" class="form-label fw-semibold small text-dark">NIK Kepala Keluarga</label>
                        <input type="text" id="nik" name="nik" class="form-control"
                               placeholder="Masukkan 16 digit NIK" value="{{ old('nik') }}"
                               required maxlength="16" inputmode="numeric" pattern="[0-9]{16}">
                        @error('nik')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small text-dark">Email Aktif</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold small text-dark">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold small text-dark">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">
                        <i class="bi bi-check-circle me-2"></i>Kirim Pendaftaran
                    </button>

                    <div class="text-center small">
                        <span class="text-secondary">Sudah punya akun?</span>
                        <a href="{{ route('login') }}" class="fw-semibold text-decoration-none ms-1">Masuk di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
