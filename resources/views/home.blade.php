@extends('layouts.app')

@section('page-heading', 'Beranda')

@push('style')
<style>
    :root {
        --landing-nav-height: 74px;
        --sik-primary: #2563eb;
        --sik-primary-dark: #1d4ed8;
        --sik-canvas: #f8fafc;
        --sik-surface: #ffffff;
        --sik-text: #0f172a;
        --sik-muted: #64748b;
        --sik-border: #e2e8f0;
    }

    #beranda,
    #cari-warga,
    #wilayah,
    #pengumuman,
    #kegiatan,
    #tentang {
        scroll-margin-top: var(--landing-nav-height);
    }

    .app-wrapper {
        display: block;
        min-height: 100vh;
    }

    .main-content {
        width: 100%;
    }

    .topbar {
        display: none !important;
    }

    /* Hero section dengan background biru klasik & elegan */
    .hero-section {
        background: linear-gradient(135deg, #172b4d 0%, #1e3a8a 45%, #2563eb 100%);
        color: white;
        padding: clamp(64px, 8vw, 108px) 0;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.12) 1px, transparent 1px);
        background-size: 28px 28px;
        opacity: 0.45;
        pointer-events: none;
    }

    .hero-section::after {
        content: "";
        position: absolute;
        top: -120px;
        right: -120px;
        width: 520px;
        height: 520px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.16) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .hero-lead {
        color: rgba(255, 255, 255, 0.86);
        line-height: 1.7;
    }

    .hero-summary-card {
        border: 1px solid rgba(255, 255, 255, 0.65) !important;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22) !important;
    }

    .hero-komplek-tile {
        padding: 14px 10px;
        background: #f8fafd;
        border: 1px solid var(--sik-border);
        border-radius: 12px;
        transition: transform .18s ease, border-color .18s ease;
    }

    .hero-komplek-tile:hover {
        transform: translateY(-2px);
        border-color: #bfdbfe;
    }

    section {
        padding: clamp(56px, 6vw, 88px) 0;
    }

    .feature-card {
        position: relative;
        overflow: hidden;
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        border: 1px solid var(--sik-border);
        border-radius: 18px;
        background: var(--sik-surface);
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .feature-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--accent-color, var(--sik-primary));
        opacity: 0.9;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 18px 34px rgba(37, 99, 235, 0.11);
        border-color: #93c5fd;
    }

    .clean-card {
        background: var(--sik-surface);
        border: 1px solid var(--sik-border);
        border-radius: 18px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }

    .clean-card-interactive:hover {
        transform: translateY(-3px);
        border-color: #bfdbfe;
        box-shadow: 0 14px 28px rgba(21, 40, 72, 0.08);
    }

    .landing-search-box {
        background: #fff;
        border: 1px solid #dbe4f0;
        border-radius: 14px;
        padding: 6px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
    }

    .landing-search-box:focus-within {
        border-color: #7aa7ff;
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.12);
    }

    .kegiatan-thumb-wrap {
        overflow: hidden;
    }

    .kegiatan-thumb-wrap img {
        transition: transform .35s ease;
    }

    .clean-card-interactive:hover .kegiatan-thumb-wrap img {
        transform: scale(1.04);
    }

    .landing-footer {
        background: #142238;
        color: rgba(255, 255, 255, 0.78);
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }

    .landing-footer a {
        color: rgba(255, 255, 255, 0.78);
        text-decoration: none;
        transition: color .16s ease;
    }

    .landing-footer a:hover {
        color: #fff;
    }
</style>
@endpush

@section('content')

<!-- HERO SECTION -->
<section class="hero-section text-white d-flex align-items-center" id="beranda">
    <div class="container py-3 position-relative z-1">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="sik-glass-chip mb-3 small fw-semibold">
                    <i class="bi bi-shield-check"></i>
                    <span>Sistem Informasi Resmi RT 04 / RW 11</span>
                </span>
                <h1 class="fw-bold display-4 mb-3" style="letter-spacing: -0.03em; line-height: 1.16;">
                    Portal Kependudukan &amp; Layanan Warga Terpadu
                </h1>
                <p class="lead hero-lead mb-4 fs-5">
                    Pusat informasi resmi lingkungan RT 04 / RW 11 Kelurahan Ciburuy. Memudahkan pengelolaan data warga, pemetaan wilayah komplek (E1, E2, E3), pengumuman, dan pendaftaran mandiri secara transparan dan efisien.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#cari-warga" class="btn btn-light text-primary px-4 py-3 fw-bold shadow-sm rounded-3">
                        <i class="bi bi-search me-1"></i>Cari Data Warga
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-outline-light px-4 py-3 fw-bold rounded-3">
                            <i class="bi bi-person-plus me-1"></i>Daftar Akun Warga
                        </a>
                    @else
                        @if (Auth::user()->role === 'admin')
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-light px-4 py-3 fw-bold rounded-3">
                                <i class="bi bi-speedometer2 me-1"></i>Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('warga.dashboard') }}" class="btn btn-outline-light px-4 py-3 fw-bold rounded-3">
                                <i class="bi bi-speedometer2 me-1"></i>Dashboard Warga
                            </a>
                        @endif
                    @endguest
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card hero-summary-card border-0 p-3 p-md-4 bg-white text-dark rounded-4">
                    <div class="card-body text-center">
                        <div class="bg-primary-subtle text-primary rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 78px; height: 78px; font-size: 34px;">
                            <i class="bi bi-buildings-fill"></i>
                        </div>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 mb-2 fw-semibold">
                            Wilayah Administrasi
                        </span>
                        <h4 class="fw-bold mb-1">RT 04 / RW 11</h4>
                        <p class="text-secondary small mb-3">Kelurahan Ciburuy, Kecamatan Padalarang</p>
                        <hr class="text-muted opacity-25 my-3">
                        <div class="row text-center g-2">
                            <div class="col-4">
                                <div class="hero-komplek-tile">
                                    <h5 class="fw-bold text-primary mb-0">E1</h5>
                                    <small class="text-secondary fw-medium" style="font-size: 11px;">Komplek</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="hero-komplek-tile">
                                    <h5 class="fw-bold text-success mb-0">E2</h5>
                                    <small class="text-secondary fw-medium" style="font-size: 11px;">Komplek</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="hero-komplek-tile">
                                    <h5 class="fw-bold text-warning mb-0">E3</h5>
                                    <small class="text-secondary fw-medium" style="font-size: 11px;">Komplek</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SEARCH WARGA -->
<section class="bg-light" id="cari-warga">
    <div class="container py-2">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="clean-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="sik-eyebrow">
                            <i class="bi bi-person-vcard"></i>Direktori Penduduk
                        </span>
                        <h2 class="h3 fw-bold text-dark mb-2">Cari Informasi Warga</h2>
                        <p class="text-secondary small mb-0 mx-auto" style="max-width: 520px;">
                            Masukkan nama warga untuk memverifikasi dan melihat informasi wilayah komplek RT 04/11.
                        </p>
                    </div>

                    @auth
                        @if (auth()->user()->status === 'active' && in_array(auth()->user()->role, ['admin', 'warga'], true))
                            <form action="{{ route('warga.search') }}#cari-warga" method="GET">
                                <div class="landing-search-box d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
                                    <div class="d-flex align-items-center flex-grow-1 px-2">
                                        <span class="text-primary ps-2 pe-2 fs-5">
                                            <i class="bi bi-search"></i>
                                        </span>
                                        <input type="search" name="cari" minlength="2" maxlength="100" required
                                            class="form-control border-0 shadow-none bg-transparent"
                                            placeholder="Ketik nama warga (minimal 2 karakter)..."
                                            value="{{ $searchPerformed ? request('cari') : '' }}">
                                    </div>
                                    <button type="submit" class="btn btn-primary px-4 py-2 fw-bold">
                                        <i class="bi bi-search me-1"></i>Cari Data
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="alert alert-info d-flex flex-wrap align-items-center justify-content-between gap-2 mb-0">
                                <span>Pencarian warga hanya tersedia untuk akun aktif.</span>
                                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Masuk</a>
                            </div>
                        @endif
                    @else
                        <div class="alert alert-info d-flex flex-wrap align-items-center justify-content-between gap-2 mb-0">
                            <span>Pencarian warga hanya tersedia setelah login.</span>
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Masuk</a>
                        </div>
                    @endauth

                    @if($searchPerformed)
                        <div class="mt-4 pt-4 border-top">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="fw-bold mb-0 text-dark">Hasil Pencarian</h5>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">
                                    Ditemukan: {{ count($hasilWarga) }} warga
                                </span>
                            </div>

                            <div class="row g-3">
                                @forelse($hasilWarga as $warga)
                                    <div class="col-md-6">
                                        <div class="clean-card clean-card-interactive p-3 h-100">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-5 flex-shrink-0 shadow-sm" style="width: 48px; height: 48px;">
                                                    {{ strtoupper(substr($warga['nama'], 0, 1)) }}
                                                </div>
                                                <div class="min-w-0">
                                                    <h6 class="fw-bold mb-1 text-dark text-truncate">{{ $warga['nama'] }}</h6>
                                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                                        <i class="bi bi-house-door me-1"></i>Komplek {{ $warga['komplek'] }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="alert alert-warning text-center mb-0 rounded-3 border-0 bg-warning-subtle text-warning-emphasis py-3">
                                            <i class="bi bi-exclamation-triangle-fill me-2"></i>Data warga dengan nama "{{ request('cari') }}" tidak ditemukan.
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- WILAYAH -->
<section class="container" id="wilayah">
    <div class="text-center mb-5">
        <span class="sik-eyebrow">
            <i class="bi bi-geo-alt-fill"></i>Wilayah RT 04 / RW 11
        </span>
        <h2 class="fw-bold text-dark mb-2">Pembagian Komplek Perumahan</h2>
        <p class="text-secondary mx-auto mb-0" style="max-width: 600px;">
            Lingkungan RT 04 terdiri dari tiga blok komplek perumahan utama yang tertib, asri, dan terorganisir dengan baik.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-card text-center p-4 h-100" style="--accent-color: #2563eb;">
                <div class="card-body p-3">
                    <div class="bg-primary-subtle text-primary rounded-4 d-inline-flex align-items-center justify-content-center mb-3 fs-2 shadow-sm" style="width: 72px; height: 72px;">
                        <i class="bi bi-house-door-fill"></i>
                    </div>
                    <h3 class="fw-bold text-dark h4 mb-2">Komplek E1</h3>
                    <p class="text-secondary small mb-0">Wilayah hunian blok E1 dengan pendataan warga dan fasilitas lingkungan yang tertib serta terpadu.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card text-center p-4 h-100" style="--accent-color: #16a34a;">
                <div class="card-body p-3">
                    <div class="bg-success-subtle text-success rounded-4 d-inline-flex align-items-center justify-content-center mb-3 fs-2 shadow-sm" style="width: 72px; height: 72px;">
                        <i class="bi bi-house-fill"></i>
                    </div>
                    <h3 class="fw-bold text-dark h4 mb-2">Komplek E2</h3>
                    <p class="text-secondary small mb-0">Wilayah hunian blok E2 dengan keaktifan warga tinggi dan koordinasi kegiatan RT yang sangat baik.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card text-center p-4 h-100" style="--accent-color: #d97706;">
                <div class="card-body p-3">
                    <div class="bg-warning-subtle text-warning rounded-4 d-inline-flex align-items-center justify-content-center mb-3 fs-2 shadow-sm" style="width: 72px; height: 72px;">
                        <i class="bi bi-houses-fill"></i>
                    </div>
                    <h3 class="fw-bold text-dark h4 mb-2">Komplek E3</h3>
                    <p class="text-secondary small mb-0">Wilayah hunian blok E3 dengan sistem informasi peta rumah interaktif dan pemantauan mandiri.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PENGUMUMAN & KEGIATAN -->
<section class="bg-light" id="pengumuman">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="d-flex justify-content-between align-items-end mb-4">
                    <div>
                        <span class="sik-eyebrow">
                            <i class="bi bi-megaphone-fill"></i>Informasi RT
                        </span>
                        <h3 class="fw-bold text-dark mb-0">Pengumuman Terbaru</h3>
                    </div>
                </div>

                <div class="d-flex flex-column gap-3">
                    @forelse ($pengumuman as $item)
                        <article class="clean-card clean-card-interactive p-4">
                            <div class="d-flex flex-wrap justify-content-between gap-2 mb-2 align-items-center">
                                <h4 class="h5 fw-bold text-dark mb-0">{{ $item->judul }}</h4>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 rounded-pill">
                                    <i class="bi bi-clock me-1"></i>{{ $item->published_at?->format('d M Y') }}
                                </span>
                            </div>
                            <p class="text-secondary small mb-0" style="white-space: pre-line; line-height: 1.65;">{{ $item->isi }}</p>
                        </article>
                    @empty
                        <div class="clean-card sik-empty-state">
                            <div class="sik-empty-icon">
                                <i class="bi bi-megaphone"></i>
                            </div>
                            <p class="mb-0 fw-medium">Belum ada pengumuman yang dipublikasikan.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-6" id="kegiatan">
                <div class="d-flex justify-content-between align-items-end mb-4">
                    <div>
                        <span class="sik-eyebrow bg-success-subtle text-success">
                            <i class="bi bi-calendar-event-fill"></i>Agenda Warga
                        </span>
                        <h3 class="fw-bold text-dark mb-0">Kegiatan RT</h3>
                    </div>
                </div>

                <div class="d-flex flex-column gap-3">
                    @forelse ($kegiatan as $item)
                        <article class="clean-card clean-card-interactive overflow-hidden">
                            <div class="row g-0 h-100">
                                @if(Route::has('kegiatan.photo'))
                                    <div class="col-md-4 kegiatan-thumb-wrap">
                                        <img src="{{ route('kegiatan.photo', $item) }}"
                                            class="img-fluid h-100 w-100 object-fit-cover"
                                            alt="{{ $item->nama }}"
                                            style="min-height: 150px;">
                                    </div>
                                @endif
                                <div class="{{ Route::has('kegiatan.photo') ? 'col-md-8' : 'col-12' }}">
                                    <div class="card-body p-4">
                                        <div class="small text-primary fw-semibold mb-2 d-flex flex-wrap gap-2 align-items-center">
                                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1">
                                                <i class="bi bi-calendar-event me-1"></i>{{ $item->tanggal->format('d M Y') }}
                                            </span>
                                            <span class="text-secondary">
                                                <i class="bi bi-geo-alt me-1"></i>{{ $item->lokasi }}
                                            </span>
                                        </div>
                                        <h4 class="h6 fw-bold text-dark mb-2">{{ $item->nama }}</h4>
                                        <p class="text-secondary small mb-0" style="line-height: 1.55;">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi), 110) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="clean-card sik-empty-state">
                            <div class="sik-empty-icon bg-success-subtle text-success">
                                <i class="bi bi-calendar-x"></i>
                            </div>
                            <p class="mb-0 fw-medium">Belum ada kegiatan yang dipublikasikan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TENTANG -->
<section class="bg-white" id="tentang">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sik-eyebrow">
                    <i class="bi bi-info-circle-fill"></i>Tentang Sistem
                </span>
                <h2 class="fw-bold text-dark mb-3">SIK RT 04 / RW 11 Ciburuy</h2>
                <p class="text-secondary mb-4" style="line-height: 1.75;">
                    Sistem Informasi Kependudukan (SIK) RT 04/11 dikembangkan untuk mendigitalisasi pengelolaan data kependudukan, keluarga, rumah, serta pemetaan wilayah. Membantu pengurus RT dalam pelayanan administrasi warga secara cepat, akurat, dan transparan.
                </p>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-4 border">
                            <h4 class="fw-bold text-primary mb-1">100%</h4>
                            <small class="text-secondary fw-semibold">Transparan &amp; Aman</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-4 border">
                            <h4 class="fw-bold text-primary mb-1">3 Komplek</h4>
                            <small class="text-secondary fw-semibold">E1, E2, E3 Terintegrasi</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="clean-card bg-light p-4 p-md-5 rounded-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="sik-icon-box-sm bg-primary-subtle text-primary">
                            <i class="bi bi-stars"></i>
                        </span>
                        <h5 class="fw-bold mb-0 text-dark">Keunggulan Layanan</h5>
                    </div>
                    <ul class="list-unstyled text-secondary small mb-0 d-flex flex-column gap-3">
                        <li class="d-flex align-items-center gap-3 p-2 bg-white rounded-3 border">
                            <i class="bi bi-check-circle-fill text-success fs-5 flex-shrink-0"></i>
                            <span>Pengecekan data kependudukan warga secara real-time</span>
                        </li>
                        <li class="d-flex align-items-center gap-3 p-2 bg-white rounded-3 border">
                            <i class="bi bi-check-circle-fill text-success fs-5 flex-shrink-0"></i>
                            <span>Peta lokasi rumah interaktif di komplek E1, E2, dan E3</span>
                        </li>
                        <li class="d-flex align-items-center gap-3 p-2 bg-white rounded-3 border">
                            <i class="bi bi-check-circle-fill text-success fs-5 flex-shrink-0"></i>
                            <span>Pendaftaran akun warga mandiri dengan verifikasi pengurus RT 04</span>
                        </li>
                        <li class="d-flex align-items-center gap-3 p-2 bg-white rounded-3 border">
                            <i class="bi bi-check-circle-fill text-success fs-5 flex-shrink-0"></i>
                            <span>Rekapitulasi laporan dan pengumuman warga terpusat</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="landing-footer py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 small">
            <div class="d-flex align-items-center gap-2 text-white fw-semibold">
                <span class="sidebar-brand-mark rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <i class="bi bi-houses-fill"></i>
                </span>
                <span>SIK RT 04/11 &mdash; Kelurahan Ciburuy, Padalarang</span>
            </div>
            <div class="d-flex flex-wrap gap-3">
                <a href="#beranda">Beranda</a>
                <a href="#cari-warga">Cari Warga</a>
                <a href="#wilayah">Wilayah</a>
                <a href="#pengumuman">Pengumuman</a>
                <a href="#kegiatan">Kegiatan</a>
            </div>
        </div>
    </div>
</footer>

@endsection
