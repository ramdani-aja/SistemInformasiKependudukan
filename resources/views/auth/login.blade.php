@extends('layouts.app')

@section('title', 'Masuk - SIK RT 04/11')

@section('content')
    <div class="login-page min-vh-100 d-flex flex-column align-items-center justify-content-center py-5 px-3">
        <div class="w-100 mb-3" style="max-width: 460px;">
            <a href="{{ route('home') }}" class="sik-back-link">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <div class="card border-0 overflow-hidden" style="width: 100%; max-width: 460px;">
            <div style="height: 5px; background: linear-gradient(90deg, #1d4ed8, #3b82f6);"></div>
            <div class="card-body p-4 p-md-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="auth-brand-mark">
                        <i class="bi bi-houses-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark" style="letter-spacing: -.02em;">SIK RT 04/11</div>
                        <small class="text-secondary">Sistem Informasi Kependudukan</small>
                    </div>
                </div>

                <div class="mb-4">
                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle mb-3 px-3 py-2">
                        <i class="bi bi-shield-check me-1"></i>RT 04 / RW 11
                    </span>
                    <h1 class="h3 fw-bold text-dark mb-2" style="letter-spacing: -.03em;">
                        Masuk ke Dashboard
                    </h1>
                    <p class="text-secondary mb-0 small">
                        Masuk dengan akun Anda untuk melanjutkan ke layanan kependudukan.
                    </p>
                </div>

                <form action="{{ route('login.authenticate') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small text-dark">
                            Email
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-secondary border-end-0">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" id="email" name="email" class="form-control border-start-0 ps-1"
                                   placeholder="Masukkan email Anda"
                                   value="{{ old('email') }}" autocomplete="username" required>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold small text-dark">
                            Password
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-secondary border-end-0">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control border-start-0 border-end-0 ps-1"
                                   placeholder="Masukkan password"
                                   autocomplete="current-password"
                                   required>
                            <button type="button"
                                    id="togglePassword"
                                    class="input-group-text bg-white border-start-0 text-secondary"
                                    style="cursor: pointer;"
                                    aria-label="Tampilkan password"
                                    aria-pressed="false">
                                <i class="bi bi-eye-slash" id="passwordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk Ke Dashboard
                    </button>

                    <div class="text-center small pt-2 border-top">
                        <span class="text-secondary">Belum punya akun warga?</span>
                        <a href="{{ route('register') }}" class="fw-semibold text-decoration-none ms-1">Daftar di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');

        if (togglePassword) {
            togglePassword.addEventListener('click', function () {
                const passwordInput = document.getElementById('password');
                const passwordIcon = document.getElementById('passwordIcon');
                const isPasswordHidden = passwordInput.type === 'password';

                passwordInput.type = isPasswordHidden ? 'text' : 'password';
                passwordIcon.classList.toggle('bi-eye', isPasswordHidden);
                passwordIcon.classList.toggle('bi-eye-slash', !isPasswordHidden);
                this.setAttribute('aria-label', isPasswordHidden ? 'Sembunyikan password' : 'Tampilkan password');
                this.setAttribute('aria-pressed', String(isPasswordHidden));
            });
        }
    </script>
@endsection
