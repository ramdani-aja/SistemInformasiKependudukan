@extends('layouts.app')

@section('page-heading', 'Beranda')

@push('style')
<style>
    :root {
        --landing-nav-height: 74px;
    }

    #beranda,
    #cari-warga,
    #wilayah,
    #pengumuman,
    #kegiatan,
    #tentang {
        min-height: calc(100vh - var(--landing-nav-height));
        min-height: calc(100svh - var(--landing-nav-height));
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
    .hero-section {
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
        color: white;
        padding: clamp(48px, 7vw, 90px) 0;
        position: relative;
        overflow: hidden;
    }

    #cari-warga,
    #wilayah,
    #pengumuman,
    #kegiatan,
    #tentang {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding-top: clamp(36px, 5vw, 64px) !important;
        padding-bottom: clamp(36px, 5vw, 64px) !important;
    }

    @media (max-width: 575.98px) {
        :root {
            --landing-nav-height: 64px;
        }

        #cari-warga,
        #wilayah,
        #pengumuman,
        #kegiatan,
        #tentang {
            padding-top: 32px !important;
            padding-bottom: 32px !important;
        }
    }

    .hero-section::after {
        content: "";
        position: absolute;
        top: 0; right: 0; bottom: 0; left: 0;
        background: radial-gradient(circle at 80% 20%, rgba(255,255,255,0.1) 0%, transparent 50%);
        pointer-events: none;
    }
    .feature-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
    }
    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(37, 99, 235, 0.1);
        border-color: #2563eb;
    }
</style>
@endpush

@section('content')

<!-- HERO SECTION -->
<section class="hero-section text-white" id="beranda">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-light text-primary mb-3 px-3 py-2 rounded-pill fw-bold">
                    <i class="bi bi-shield-check me-1"></i> Sistem Informasi Resmi RT 04/11
                </span>
                <h1 class="fw-bold display-4 mb-3" style="letter-spacing: -0.03em;">
                    Portal Layanan & Kependudukan Warga
                </h1>
                <p class="lead text-white-50 mb-4">
                    Pusat informasi resmi lingkungan RT 04 / RW 11 Ciburuy. Memudahkan pengelolaan data warga, pemetaan wilayah komplek E1, E2, E3, serta layanan pendaftaran warga secara transparan dan efisien.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#cari-warga" class="btn btn-light text-primary px-4 py-3 fw-bold shadow-sm">
                        <i class="bi bi-search me-2"></i>Cari Data Warga
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-outline-light px-4 py-3 fw-bold">
                            <i class="bi bi-person-plus me-2"></i>Daftar Akun Warga
                        </a>
                    @endguest
                </div>
            </div>

            <div class="col-lg-5 text-center">
                <div class="card border-0 shadow-lg p-4 bg-white text-dark rounded-4">
                    <div class="card-body">
                        <div class="bg-primary-subtle text-primary rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 36px;">
                            <i class="bi bi-buildings-fill"></i>
                        </i></div>
                        <h4 class="fw-bold mb-1">RT 04 / RW 11</h4>
                        <p class="text-secondary small mb-3">Kelurahan Ciburuy, Kecamatan Padalarang</p>
                        <hr class="text-muted opacity-25">
                        <div class="row text-center g-2 mt-2">
                            <div class="col-4">
                                <div class="p-2 bg-light rounded-3">
                                    <h6 class="fw-bold text-primary mb-0">E1</h6>
                                    <small class="text-muted" style="font-size: 11px;">Komplek</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 bg-light rounded-3">
                                    <h6 class="fw-bold text-primary mb-0">E2</h6>
                                    <small class="text-muted" style="font-size: 11px;">Komplek</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 bg-light rounded-3">
                                    <h6 class="fw-bold text-primary mb-0">E3</h6>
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
<section class="container py-5" id="cari-warga">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4 bg-white">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-dark">Cari Informasi Warga</h3>
                    <p class="text-secondary small">
                        Masukkan nama warga untuk memverifikasi dan melihat informasi wilayah komplek RT 04/11.
                    </p>
                </div>

                <form action="{{ route('home') }}" method="GET">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-white border-end-0 text-primary">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                            name="cari"
                            class="form-control border-start-0 ps-0"
                            placeholder="Ketik nama warga..."
                            value="{{ request('cari') }}">
                        <button type="submit" class="btn btn-primary px-4 fw-semibold">
                            Cari Data
                        </button>
                    </div>
                </form>

                @if(request()->filled('cari'))
                    <div class="mt-4 pt-3 border-top">
                        <h5 class="fw-bold mb-3">Hasil Pencarian</h5>

                        <div class="row g-3">
                            @forelse($hasilWarga as $warga)
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-3 bg-light">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px;">
                                                {{ substr($warga['nama'], 0, 1) }}
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-1">{{ $warga['nama'] }}</h6>
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                                    Komplek {{ $warga['komplek'] }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert-warning text-center mb-0">
                                        <i class="bi bi-exclamation-triangle me-2"></i> Data warga dengan nama "{{ request('cari') }}" tidak ditemukan.
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- WILAYAH -->
<section class="container py-5" id="wilayah">
    <div class="text-center mb-5">
        <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-1 rounded-pill fw-bold">Wilayah RT 04 / RW 11</span>
        <h2 class="fw-bold text-dark">Pembagian Komplek Perumahan</h2>
        <p class="text-secondary">
            Lingkungan RT 04 terdiri dari tiga blok komplek perumahan utama.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card feature-card text-center p-4 h-150 bg-white">
                <div class="card-body">
                    <div class="bg-primary-subtle text-primary rounded-3 d-inline-flex align-items-center justify-content-center mb-3 fs-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-house-door-fill"></i>
                    </div>
                    <h3 class="fw-bold text-primary">Komplek E1</h3>
                    <p class="text-secondary small mb-0">Wilayah hunian blok E1 dengan pendataan warga dan fasilitas lingkungan yang tertib.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card text-center p-4 h-150 bg-white">
                <div class="card-body">
                    <div class="bg-success-subtle text-success rounded-3 d-inline-flex align-items-center justify-content-center mb-3 fs-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-house-fill"></i>
                    </div>
                    <h3 class="fw-bold text-success">Komplek E2</h3>
                    <p class="text-secondary small mb-0">Wilayah hunian blok E2 dengan keaktifan warga dan koordinasi kegiatan RT yang baik.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card text-center p-4 h-150 bg-white">
                <div class="card-body">
                    <div class="bg-warning-subtle text-warning rounded-3 d-inline-flex align-items-center justify-content-center mb-3 fs-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-houses-fill"></i>
                    </div>
                    <h3 class="fw-bold text-warning">Komplek E3</h3>
                    <p class="text-secondary small mb-0">Wilayah hunian blok E3 dengan sistem informasi peta rumah terintegrasi.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PENGUMUMAN -->
<section class="container py-5" id="pengumuman">
    <div class="text-center mb-4">
        <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-1 rounded-pill fw-bold">Informasi RT</span>
        <h2 class="fw-bold text-dark">Pengumuman</h2>
    </div>
    <div class="row g-3">
        @forelse ($pengumuman as $item)
            <div class="col-12">
                <article class="card border-0">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                            <h3 class="h5 fw-bold mb-0">{{ $item->judul }}</h3>
                            <small class="text-secondary">
                                {{ $item->published_at?->format('d M Y') }}
                            </small>
                        </div>
                        <p class="text-secondary mb-0" style="white-space: pre-line;">{{ $item->isi }}</p>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-secondary mb-0">Belum ada pengumuman yang dipublikasikan.</p>
            </div>
        @endforelse
    </div>
</section>

<!-- KEGIATAN -->
<section class="container py-5" id="kegiatan">
    <div class="text-center mb-4">
        <span class="badge bg-success-subtle text-success mb-2 px-3 py-1 rounded-pill fw-bold">Agenda Lingkungan</span>
        <h2 class="fw-bold text-dark">Kegiatan RT</h2>
    </div>
    <div class="row g-3">
        @forelse ($kegiatan as $item)
            <div class="col-12 col-md-6 col-xl-4">
                <article class="card border-0 h-100 overflow-hidden">
                    <img src="{{ route('kegiatan.photo', $item) }}"
                        class="card-img-top"
                        alt="Foto {{ $item->nama }}"
                        style="height: 210px; object-fit: cover;">
                    <div class="card-body">
                        <div class="small text-primary fw-semibold mb-2">
                            {{ $item->tanggal->format('d M Y') }} · {{ $item->lokasi }}
                        </div>
                        <h3 class="h5 fw-bold">{{ $item->nama }}</h3>
                        <p class="text-secondary mb-0" style="white-space: pre-line;">{{ $item->deskripsi }}</p>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-secondary mb-0">Belum ada kegiatan yang dipublikasikan.</p>
            </div>
        @endforelse
    </div>
</section>

<!-- TENTANG -->
<section class="bg-white py-5 border-top" id="tentang">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-1 rounded-pill fw-bold">Tentang Sistem</span>
                <h2 class="fw-bold text-dark mb-3">SIK RT 04/11 Ciburuy</h2>
                <p class="text-secondary mb-4">
                    Sistem Informasi Kependudukan (SIK) RT 04/11 dikembangkan untuk mendigitalisasi pengelolaan data kependudukan, keluarga, rumah, serta pemetaan wilayah. Membantu pengurus RT dalam pelayanan administrasi warga secara cepat, akurat, dan transparan.
                </p>
                <div class="d-flex gap-4">
                    <div>
                        <h4 class="fw-bold text-primary mb-1">100%</h4>
                        <small class="text-secondary">Transparan & Aman</small>
                    </div>
                    <div class="border-start"></div>
                    <div>
                        <h4 class="fw-bold text-primary mb-1">3 Komplek</h4>
                        <small class="text-secondary">E1, E2, E3 Terintegrasi</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 bg-light p-4 rounded-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-info-circle-fill text-primary me-2"></i> Layanan Informasi Warga</h5>
                    <ul class="list-unstyled text-secondary small mb-0">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Pengecekan data kependudukan warga</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Peta lokasi rumah interaktif Leaflet.js</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Pendaftaran akun warga mandiri dengan persetujuan</li>
                        <li class="mb-0"><i class="bi bi-check-circle-fill text-success me-2"></i> Rekapitulasi laporan warga digital</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
