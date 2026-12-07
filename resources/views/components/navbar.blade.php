@if (Route::is('home'))
    <nav class="navbar navbar-expand-lg navbar-dark public-nav" aria-label="Navigasi utama">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="sidebar-brand-mark rounded-3 d-inline-flex align-items-center justify-content-center">
                    <i class="bi bi-houses-fill"></i>
                </span>
                <span>SIK RT 04/11</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#publicNavigation" aria-controls="publicNavigation"
                aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="publicNavigation">
                <ul class="navbar-nav mx-auto my-3 my-lg-0 gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#wilayah">Wilayah</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#pengumuman">Pengumuman</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kegiatan">Kegiatan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tentang">Tentang</a></li>
                </ul>

                <div class="d-flex flex-wrap gap-2">
                    @auth
                        @if (Auth::user()->role === 'admin')
                            <a class="btn btn-outline-light btn-sm" href="{{ route('dashboard') }}">Dashboard Admin</a>
                        @else
                            <a class="btn btn-outline-light btn-sm" href="{{ route('warga.dashboard') }}">Dashboard Warga</a>
                        @endif
                    @else
                        <a class="btn btn-outline-light btn-sm" href="{{ route('register') }}">Daftar Warga</a>
                        <a class="btn btn-primary btn-sm" href="{{ route('login') }}">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
@elseif (Auth::check())
    <aside class="sidebar" aria-label="Navigasi utama">
        <div class="sidebar-header">
            <a href="{{ Auth::user()->role === 'admin' ? route('dashboard') : route('warga.dashboard') }}"
                class="sidebar-brand d-flex align-items-center gap-3">
                <span class="sidebar-brand-mark rounded-3 d-flex justify-content-center align-items-center flex-shrink-0">
                    <i class="bi bi-houses-fill fs-5"></i>
                </span>
                <span class="sidebar-brand-copy">
                    <span class="d-block fw-bold">SIK RT 04/11</span>
                    <span class="d-block text-white-50 small">Informasi Kependudukan</span>
                </span>
            </a>

            <button class="sidebar-toggle" type="button" data-bs-toggle="collapse"
                data-bs-target="#sidebarNavigation" aria-controls="sidebarNavigation"
                aria-expanded="false" aria-label="Buka menu">
                <i class="bi bi-list fs-4"></i>
            </button>
        </div>

        <div class="text-uppercase text-white-50 small fw-semibold px-2 mb-2 mt-4 sidebar-brand-copy"
            style="letter-spacing: .1em;">Menu Utama</div>

        <nav id="sidebarNavigation" class="sidebar-nav collapse d-lg-flex flex-lg-column">
            <a href="{{ route('home') }}" class="sidebar-link">
                <i class="bi bi-house-fill"></i><span>Beranda</span>
            </a>

            @if (Auth::user()->role === 'admin')
                <a href="{{ route('admin') }}"
                    class="sidebar-link {{ Route::is('admin') ? 'active' : '' }}"
                    @if (Route::is('admin')) aria-current="page" @endif>
                    <i class="bi bi-person-fill"></i><span>Profil Admin</span>
                </a>
                <a href="{{ route('dashboard') }}"
                    class="sidebar-link {{ Route::is('dashboard') ? 'active' : '' }}"
                    @if (Route::is('dashboard')) aria-current="page" @endif>
                    <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
                </a>
                <a href="{{ route('data-warga') }}"
                    class="sidebar-link {{ Route::is('data-warga*', 'tambah-data-warga*') ? 'active' : '' }}"
                    @if (Route::is('data-warga*', 'tambah-data-warga*')) aria-current="page" @endif>
                    <i class="bi bi-people-fill"></i><span>Data Warga</span>
                </a>
                <a href="{{ route('admin.users') }}"
                    class="sidebar-link {{ Route::is('admin.users') ? 'active' : '' }}"
                    @if (Route::is('admin.users')) aria-current="page" @endif>
                    <i class="bi bi-person-check-fill"></i><span>Verifikasi Akun</span>
                </a>
                <a href="{{ route('admin.pengumuman.index') }}"
                    class="sidebar-link {{ Route::is('admin.pengumuman.*') ? 'active' : '' }}"
                    @if (Route::is('admin.pengumuman.*')) aria-current="page" @endif>
                    <i class="bi bi-megaphone-fill"></i><span>Pengumuman</span>
                </a>
                <a href="{{ route('admin.kegiatan.index') }}"
                    class="sidebar-link {{ Route::is('admin.kegiatan.*') ? 'active' : '' }}"
                    @if (Route::is('admin.kegiatan.*')) aria-current="page" @endif>
                    <i class="bi bi-calendar-event-fill"></i><span>Kegiatan</span>
                </a>
                <a href="{{ route('peta-komplek') }}"
                    class="sidebar-link {{ Route::is('peta-komplek') ? 'active' : '' }}"
                    @if (Route::is('peta-komplek')) aria-current="page" @endif>
                    <i class="bi bi-map-fill"></i><span>Peta Komplek</span>
                </a>
            @else
                <a href="{{ route('warga.dashboard') }}"
                    class="sidebar-link {{ Route::is('warga.dashboard') ? 'active' : '' }}"
                    @if (Route::is('warga.dashboard')) aria-current="page" @endif>
                    <i class="bi bi-grid-1x2-fill"></i><span>Dashboard Warga</span>
                </a>
                <a href="{{ route('warga.data-warga') }}"
                    class="sidebar-link {{ Route::is('warga.data-warga') ? 'active' : '' }}"
                    @if (Route::is('warga.data-warga')) aria-current="page" @endif>
                    <i class="bi bi-people-fill"></i><span>Data Warga</span>
                </a>
                <a href="{{ route('warga.peta-komplek') }}"
                    class="sidebar-link {{ Route::is('warga.peta-komplek') ? 'active' : '' }}"
                    @if (Route::is('warga.peta-komplek')) aria-current="page" @endif>
                    <i class="bi bi-map-fill"></i><span>Peta Komplek</span>
                </a>
                <a href="{{ route('warga.pengumuman.index') }}"
                    class="sidebar-link {{ Route::is('warga.pengumuman.*') ? 'active' : '' }}"
                    @if (Route::is('warga.pengumuman.*')) aria-current="page" @endif>
                    <i class="bi bi-megaphone-fill"></i><span>Pengumuman</span>
                </a>
                <a href="{{ route('warga.kegiatan.index') }}"
                    class="sidebar-link {{ Route::is('warga.kegiatan.*') ? 'active' : '' }}"
                    @if (Route::is('warga.kegiatan.*')) aria-current="page" @endif>
                    <i class="bi bi-calendar-event-fill"></i><span>Kegiatan</span>
                </a>
            @endif

            <button type="button" class="sidebar-link sidebar-logout-link w-100 mt-2"
                data-bs-toggle="modal" data-bs-target="#logoutConfirmModal">
                <i class="bi bi-box-arrow-right"></i><span>Keluar</span>
            </button>
        </nav>

        <div class="sidebar-account d-flex align-items-center gap-3">
            <span class="bg-primary-subtle text-primary rounded-circle d-flex justify-content-center align-items-center fw-bold flex-shrink-0"
                style="width: 40px; height: 40px;" aria-hidden="true">
                <i class="bi bi-person-fill"></i>
            </span>
            <span class="min-w-0">
                <span class="d-block fw-semibold small text-truncate">{{ Auth::user()->name }}</span>
                <span class="d-block text-white-50 small text-truncate">
                    {{ Auth::user()->role === 'admin' ? (Auth::user()->jabatan ?? 'Administrator') : 'Warga' }}
                </span>
            </span>
        </div>
    </aside>
@endif
