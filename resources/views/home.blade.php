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
        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
        color: white;
        padding: clamp(60px, 8vw, 100px) 0;
        position: relative;
        overflow: hidden;
    }
    .hero-section::before {
        content: "";
        position: absolute;
        top: -50%;
        right: -20%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    section {
        padding: clamp(50px, 6vw, 80px) 0;
    }

    /* Kartu & Elemen yang rapih */
    .feature-card {
        transition: all 0.25s ease;
        border: 1px solid var(--sik-border);
        border-radius: 16px;
        background: var(--sik-surface);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
    }
    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 16px 30px rgba(37, 99, 235, 0.12);
        border-color: var(--sik-primary);
    }

    .clean-card {
        background: var(--sik-surface);
        border: 1px solid var(--sik-border);
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
    }
</style>
@endpush

@section('content')

<!-- HERO SECTION -->
<section class="hero-section text-white d-flex align-items-center" id="beranda">
    <div class="container py-4 position-relative z-1">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill fw-bold shadow-sm">
                    <i class="bi bi-shield-check me-1"></i> Sistem Informasi Resmi RT 04 / RW 11
                </span>
                <h1 class="fw-bold display-4 mb-3" style="letter-spacing: -0.03em; line-height: 1.2;">
                    Portal Kependudukan & Layanan Warga Terpadu
                </h1>
                <p class="lead text-white-50 mb-4" style="line-height: 1.6;">
                    Pusat informasi resmi lingkungan RT 04 / RW 11 Kelurahan Ciburuy. Memudahkan pengelolaan data warga, pemetaan wilayah komplek (E1, E2, E3), pengumuman, dan pendaftaran mandiri secara transparan dan efisien.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#cari-warga" class="btn btn-light text-primary px-4 py-3 fw-bold shadow-sm rounded-3">
                        <i class="bi bi-search me-2"></i>Cari Data Warga
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-outline-light px-4 py-3 fw-bold rounded-3">
                            <i class="bi bi-person-plus me-2"></i>Daftar Akun Warga
                        </a>
                    @else
                        <a href="{{ route('warga.dashboard') }}" class="btn btn-outline-light px-4 py-3 fw-bold rounded-3">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard Warga
                        </a>
                    @endguest
                </div>
            </div>

            <div class="col-lg-5 text-center">
                <div class="card border-0 shadow-lg p-4 bg-white text-dark rounded-4">
                    <div class="card-body">
                        <div class="bg-primary-subtle text-primary rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 80px; height: 80px; font-size: 36px;">
                            <i class="bi bi-buildings-fill"></i>
                        </div>
                        <h4 class="fw-bold mb-1">RT 04 / RW 11</h4>
                        <p class="text-secondary small mb-3">Kelurahan Ciburuy, Kecamatan Padalarang</p>
                        <hr class="text-muted opacity-25">
                        <div class="row text-center g-2 mt-2">
                            <div class="col-4">
                                <div class="p-3 bg-light rounded-3 border">
                                    <h5 class="fw-bold text-primary mb-0">E1</h5>
                                    <small class="text-muted" style="font-size: 11px;">Komplek</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 bg-light rounded-3 border">
                                    <h5 class="fw-bold text-success mb-0">E2</h5>
                                    <small class="text-muted" style="font-size: 11px;">Komplek</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 bg-light rounded-3 border">
                                    <h5 class="fw-bold text-warning mb-0">E3</h5>
                                    <small class="text-muted" style="font-size: 11px;">Komplek</small>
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
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="clean-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-1 rounded-pill fw-bold">Direktori Penduduk</span>
                        <h3 class="fw-bold text-dark">Cari Informasi Warga</h3>
                        <p class="text-secondary small mb-0">
                            Masukkan nama warga untuk memverifikasi dan melihat informasi wilayah komplek RT 04/11.
                        </p>
                    </div>

                    <form action="{{ route('home') }}#cari-warga" method="GET">
                        <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden border">
                            <span class="input-group-text bg-white border-0 text-primary ps-4">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text"
                                name="cari"
                                class="form-control border-0 ps-2 py-3 shadow-none"
                                placeholder="Ketik nama lengkap warga..."
                                value="{{ request('cari') }}">
                            <button type="submit" class="btn btn-primary px-5 fw-bold">
                                Cari Data
                            </button>
                        </div>
                    </form>

                    @if(request()->filled('cari'))
                        <div class="mt-5 pt-4 border-top">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="fw-bold mb-0 text-dark">Hasil Pencarian</h5>
                                <span class="badge bg-primary-subtle text-primary">Ditemukan: {{ count($hasilWarga) }} warga</span>
                            </div>

                            <div class="row g-3">
                                @forelse($hasilWarga as $warga)
                                    <div class="col-md-6">
                                        <div class="card border rounded-3 p-3 bg-light shadow-sm h-100">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-5 flex-shrink-0 shadow-sm" style="width: 50px; height: 50px;">
                                                    {{ substr($warga['nama'], 0, 1) }}
                                                </div>
                                                <div>
                                                    <h6 class="fw-bold mb-1 text-dark">{{ $warga['nama'] }}</h6>
                                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                                        <i class="bi bi-house-door me-1"></i> Komplek {{ $warga['komplek'] }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="alert alert-warning text-center mb-0 rounded-3 shadow-sm border-0 bg-warning-subtle text-warning-emphasis">
                                            <i class="bi bi-exclamation-triangle-fill me-2"></i> Data warga dengan nama "{{ request('cari') }}" tidak ditemukan.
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
        <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-1 rounded-pill fw-bold">Wilayah RT 04 / RW 11</span>
        <h2 class="fw-bold text-dark">Pembagian Komplek Perumahan</h2>
        <p class="text-secondary mx-auto" style="max-width: 600px;">
            Lingkungan RT 04 terdiri dari tiga blok komplek perumahan utama yang tertib, asri, dan terorganisir dengan baik.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-card text-center p-4 h-100">
                <div class="card-body p-4">
                    <div class="bg-primary-subtle text-primary rounded-3 d-inline-flex align-items-center justify-content-center mb-3 fs-3 shadow-sm" style="width: 70px; height: 70px;">
                        <i class="bi bi-house-door-fill"></i>
                    </div>
                    <h3 class="fw-bold text-dark h4 mb-2">Komplek E1</h3>
                    <p class="text-secondary small mb-0">Wilayah hunian blok E1 dengan pendataan warga dan fasilitas lingkungan yang tertib serta terpadu.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card text-center p-4 h-100">
                <div class="card-body p-4">
                    <div class="bg-success-subtle text-success rounded-3 d-inline-flex align-items-center justify-content-center mb-3 fs-3 shadow-sm" style="width: 70px; height: 70px;">
                        <i class="bi bi-house-fill"></i>
                    </div>
                    <h3 class="fw-bold text-dark h4 mb-2">Komplek E2</h3>
                    <p class="text-secondary small mb-0">Wilayah hunian blok E2 dengan keaktifan warga tinggi dan koordinasi kegiatan RT yang sangat baik.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card text-center p-4 h-100">
                <div class="card-body p-4">
                    <div class="bg-warning-subtle text-warning rounded-3 d-inline-flex align-items-center justify-content-center mb-3 fs-3 shadow-sm" style="width: 70px; height: 70px;">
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="badge bg-primary-subtle text-primary mb-1 px-3 py-1 rounded-pill fw-bold">Informasi RT</span>
                        <h3 class="fw-bold text-dark mb-0">Pengumuman Terbaru</h3>
                    </div>
                </div>

                <div class="d-flex flex-column gap-3">
                    @forelse ($pengumuman as $item)
                        <article class="clean-card p-4">
                            <div class="d-flex flex-wrap justify-content-between gap-2 mb-2 align-items-center">
                                <h4 class="h5 fw-bold text-dark mb-0">{{ $item->judul }}</h4>
                                <span class="badge bg-light text-secondary border px-2 py-1">
                                    <i class="bi bi-clock me-1"></i> {{ $item->published_at?->format('d M Y') }}
                                </span>
                            </div>
                            <p class="text-secondary small mb-0" style="white-space: pre-line; line-height: 1.6;">{{ $item->isi }}</p>
                        </article>
                    @empty
                        <div class="clean-card p-4 text-center text-secondary">
                            <i class="bi bi-info-circle fs-3 mb-2 d-block text-muted"></i>
                            Belum ada pengumuman yang dipublikasikan.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-6" id="kegiatan">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="badge bg-success-subtle text-success mb-1 px-3 py-1 rounded-pill fw-bold">Agenda Warga</span>
                        <h3 class="fw-bold text-dark mb-0">Kegiatan RT</h3>
                    </div>
                </div>

                <div class="d-flex flex-column gap-3">
                    @forelse ($kegiatan as $item)
                        <article class="clean-card overflow-hidden">
                            <div class="row g-0">
                                @if(Route::has('kegiatan.photo'))
                                    <div class="col-md-4">
                                        <img src="{{ route('kegiatan.photo', $item) }}"
                                            class="img-fluid h-100 w-100 object-fit-cover"
                                            alt="{{ $item->nama }}"
                                            style="min-height: 140px;">
                                    </div>
                                @endif
                                <div class="{{ Route::has('kegiatan.photo') ? 'col-md-8' : 'col-12' }}">
                                    <div class="card-body p-4">
                                        <div class="small text-primary fw-semibold mb-1 d-flex flex-wrap gap-2">
                                            <span><i class="bi bi-calendar-event me-1"></i> {{ $item->tanggal->format('d M Y') }}</span>
                                            <span>&bull;</span>
                                            <span><i class="bi bi-geo-alt me-1"></i> {{ $item->lokasi }}</span>
                                        </div>
                                        <h4 class="h6 fw-bold text-dark mb-2">{{ $item->nama }}</h4>
                                        <p class="text-secondary small mb-0" style="line-height: 1.5;">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi), 110) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="clean-card p-4 text-center text-secondary">
                            <i class="bi bi-calendar-x fs-3 mb-2 d-block text-muted"></i>
                            Belum ada kegiatan yang dipublikasikan.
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
                <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-1 rounded-pill fw-bold">Tentang Sistem</span>
                <h2 class="fw-bold text-dark mb-3">SIK RT 04 / RW 11 Ciburuy</h2>
                <p class="text-secondary mb-4" style="line-height: 1.7;">
                    Sistem Informasi Kependudukan (SIK) RT 04/11 dikembangkan untuk mendigitalisasi pengelolaan data kependudukan, keluarga, rumah, serta pemetaan wilayah. Membantu pengurus RT dalam pelayanan administrasi warga secara cepat, akurat, dan transparan.
                </p>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <h4 class="fw-bold text-primary mb-1">100%</h4>
                            <small class="text-secondary fw-semibold">Transparan & Aman</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <h4 class="fw-bold text-primary nv-primary mb-1">3 Komplek</h4>
                            <small class="text-secondary fw-semibold">E1, E2, E3 Terintegrasi</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm bg-light p-4 p-md-5 rounded-4 border">
                    <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-info-circle-fill text-primary me-2"></i> Keunggulan Layanan</h5>
                    <ul class="list-unstyled text-secondary small mb-0 d-flex flex-column gap-3">
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success fs-5 flex-shrink-0"></i>
                            <span>Pengecekan data kependudukan warga secara real-time</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success fs-5 flex-shrink-0"></i>
                            <span>Peta lokasi rumah interaktif di komplek E1, E2, dan E3</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success fs-5 flex-shrink-0"></i>
                            <span>Pendaftaran akun warga mandiri dengan verifikasi pengurus RT 04</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success sel-success fs-5 flex-shrink-0"></i>
                            <span>Rekapitulasi laporan dan pengumuman warga terpusat</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
