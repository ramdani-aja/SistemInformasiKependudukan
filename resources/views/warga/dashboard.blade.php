@extends('layouts.app')

@section('title', 'Dashboard Warga - SIK RT 04/11')

@section('content')
<div class="container py-4">
    <!-- TOP HEADER BANNER -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 text-white overflow-hidden resident-hero">
        <div class="card-body p-4 p-md-5 position-relative">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4 position-relative z-1">
                <div>
                    <span class="badge bg-white text-primary mb-2 px-3 py-2 rounded-pill fw-bold shadow-sm">
                        <i class="bi bi-mortarboard-fill me-1"></i> Portal Warga RT 04/11
                    </span>
                    <h1 class="fw-bold display-6 mb-2">Halo, {{ Auth::user()->name }}! 👋</h1>
                    <p class="mb-0 text-white-50 lead fs-6">
                        Selamat datang kembali di sistem informasi kependudukan lingkungan Ciburuy.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white bg-opacity-15 px-3 py-2 rounded-3 border border-white border-opacity-25">
                        <small class="d-block text-black-50 mb-1">Status akun Anda</small>
                        <span class="d-flex align-items-center fw-bold text-success">
                            <i class="bi bi-check-circle-fill text-success me-2" aria-hidden="true"></i>
                            Aktif
                        </span>
                        <small class="d-block text-black-50 mt-1">
                            Akun siap digunakan untuk layanan warga.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Data Keluarga</h4>
                    <p class="text-secondary small mb-0">Identitas anggota keluarga dan status dokumen yang sudah diinput.</p>
                </div>
                @if($keluarga)
                    @php
                        $dokumenKk = $keluarga->dokumen->firstWhere('jenis_dokumen', 'KK');
                        $kkSudahDiinput = $dokumenKk && filled($dokumenKk->file_path);
                    @endphp
                    <div class="text-md-end">
                        <small class="text-muted d-block">Nomor Kartu Keluarga</small>
                        <span class="fw-bold font-monospace">{{ $keluarga->no_kk }}</span>
                        <div class="mt-1">
                            @if($kkSudahDiinput)
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Dokumen KK sudah diinput</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Dokumen KK belum diinput</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            @if($keluarga && $keluarga->warga->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Anggota</th>
                                <th>Hubungan</th>
                                <th>Tempat / Tanggal Lahir</th>
                                <th>Jenis Kelamin</th>
                                <th>Status KTP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($keluarga->warga as $anggota)
                                @php
                                    $dokumenKtp = $anggota->dokumen->firstWhere('jenis_dokumen', 'KTP');
                                    $ktpSudahDiinput = $dokumenKtp && filled($dokumenKtp->file_path);
                                @endphp
                                <tr>
                                    <td class="fw-semibold">{{ $anggota->nama }}</td>
                                    <td>{{ $anggota->hubungan_keluarga ?? '-' }}</td>
                                    <td>
                                        {{ $anggota->tempat_lahir ?? '-' }}
                                        /
                                        {{ $anggota->tanggal_lahir?->format('d-m-Y') ?? '-' }}
                                    </td>
                                    <td>{{ $anggota->jenis_kelamin ?? '-' }}</td>
                                    <td>
                                        @if($ktpSudahDiinput)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">Sudah diinput</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Belum diinput</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @elseif($keluarga)
                <div class="alert alert-warning mb-0">
                    Data anggota keluarga belum tersedia. Hubungi Admin RT.
                </div>
            @else
                <div class="alert alert-warning mb-0">
                    Data keluarga belum terhubung dengan akun Anda. Hubungi Admin RT.
                </div>
            @endif
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-6">
            <section class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
                        <div>
                            <h4 class="fw-bold text-dark mb-1">Pengumuman Terbaru</h4>
                            <p class="text-secondary small mb-0">Informasi terbaru dari pengurus RT.</p>
                        </div>
                        <a href="{{ route('warga.pengumuman.index') }}" class="btn btn-outline-primary btn-sm">
                            Semua Pengumuman
                        </a>
                    </div>

                    @forelse($pengumuman as $item)
                        <article class="border-top py-3">
                            <div class="d-flex flex-column flex-sm-row justify-content-between gap-1 mb-2">
                                <h5 class="h6 fw-bold mb-0">
                                    <a href="{{ route('warga.pengumuman.show', $item) }}"
                                        class="text-dark text-decoration-none">
                                        {{ $item->judul }}
                                    </a>
                                </h5>
                                <small class="text-secondary text-nowrap">
                                    {{ $item->published_at?->format('d M Y') ?? 'Tanggal belum tersedia' }}
                                </small>
                            </div>
                            <p class="text-secondary small mb-0">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 180) }}
                            </p>
                        </article>
                    @empty
                        <div class="alert alert-light border text-secondary mb-0">
                            Belum ada pengumuman yang dipublikasikan.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-6">
            <section class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
                        <div>
                            <h4 class="fw-bold text-dark mb-1">Kegiatan Terbaru</h4>
                            <p class="text-secondary small mb-0">Agenda lingkungan yang akan datang dan terbaru.</p>
                        </div>
                        <a href="{{ route('warga.kegiatan.index') }}" class="btn btn-outline-primary btn-sm">
                            Semua Kegiatan
                        </a>
                    </div>

                    @forelse($kegiatan as $item)
                        <article class="border-top py-3">
                            <div class="d-flex flex-column flex-sm-row justify-content-between gap-1 mb-2">
                                <h5 class="h6 fw-bold mb-0">
                                    <a href="{{ route('warga.kegiatan.show', $item) }}"
                                        class="text-dark text-decoration-none">
                                        {{ $item->nama }}
                                    </a>
                                </h5>
                                <small class="text-secondary text-nowrap">
                                    {{ $item->tanggal->format('d M Y') }}
                                </small>
                            </div>
                            <p class="small text-primary mb-2">
                                <i class="bi bi-geo-alt me-1" aria-hidden="true"></i>{{ $item->lokasi }}
                            </p>
                            <p class="text-secondary small mb-0">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi), 160) }}
                            </p>
                        </article>
                    @empty
                        <div class="alert alert-light border text-secondary mb-0">
                            Belum ada kegiatan yang dipublikasikan.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

    <!-- MAIN GRID -->
    <div class="row g-4">
        <!-- LEFT COLUMN: PROFIL WARGA -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="resident-avatar fw-bold fs-3 mb-3">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <h4 class="fw-bold text-dark mb-1">{{ Auth::user()->name }}</h4>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill">
                            Warga RT 04 / RW 11
                        </span>
                    </div>

                    @php
                        $warga = Auth::user()->warga;
                    @endphp

                    @if($warga)
                        <div class="d-flex flex-column gap-3">
                            <div class="p-3 bg-light rounded-3 border border-light">
                                <small class="text-muted d-block mb-1">Nomor Induk Kependudukan (NIK)</small>
                                <span class="fw-bold text-dark font-monospace">{{ $warga->nik }}</span>
                            </div>

                            <div class="p-3 bg-light rounded-3 border border-light">
                                <small class="text-muted d-block mb-1">Tempat / Tanggal Lahir</small>
                                <span class="fw-semibold text-dark">{{ $warga->tempat_lahir ?? '-' }}, {{ $warga->tanggal_lahir?->format('d-m-Y') ?? '-' }}</span>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded-3 border border-light">
                                        <small class="text-muted d-block mb-1">Jenis Kelamin</small>
                                        <span class="fw-semibold text-dark">{{ $warga->jenis_kelamin ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded-3 border border-light">
                                        <small class="text-muted d-block mb-1">Hubungan</small>
                                        <span class="fw-semibold text-dark">{{ $warga->hubungan_keluarga ?? '-' }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="p-3 bg-light rounded-3 border border-light">
                                <small class="text-muted d-block mb-1">Nomor Telepon / HP</small>
                                <span class="fw-semibold text-dark">{{ $warga->no_hp ?? '-' }}</span>
                            </div>
                            <a href="{{ route('warga.profil') }}" class="btn btn-outline-primary">
                                <i class="bi bi-person-vcard me-1"></i>Lihat Profil Lengkap
                            </a>
                        </div>
                    @else
                        <div class="alert alert-warning text-center small mb-0">
                            <i class="bi bi-exclamation-triangle me-1"></i> Data kependudukan belum terhubung dengan akun Anda. Hubungi Admin RT.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: STATS & QUICK ACCESS -->
        <div class="col-lg-8">
            <div class="d-flex flex-column gap-4 h-100">
                <!-- PROGRESS & STATS CARDS -->
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="p-2 rounded-3 bg-primary-subtle text-primary">
                                    <i class="bi bi-shield-fill-check fs-5"></i>
                                </div>
                                <span class="text-muted small fw-semibold">Verifikasi</span>
                            </div>
                            <h4 class="fw-bold text-success mb-0">Terverifikasi</h4>
                            <small class="text-muted">Akun resmi warga</small>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="p-2 rounded-3 bg-primary-subtle text-primary">
                                    <i class="bi bi-houses-fill fs-5"></i>
                                </div>
                                <span class="text-muted small fw-semibold">Komplek</span>
                            </div>
                            <h4 class="fw-bold text-dark mb-0">E1, E2, E3</h4>
                            <small class="text-muted">Wilayah RT 04 / RW 11</small>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="p-2 rounded-3 bg-warning-subtle text-warning">
                                    <i class="bi bi-bell-fill fs-5"></i>
                                </div>
                                <span class="text-muted small fw-semibold">Informasi</span>
                            </div>
                            <h4 class="fw-bold text-dark mb-0">Aman & Tertib</h4>
                            <small class="text-muted">Lingkungan kondusif</small>
                        </div>
                    </div>
                </div>

                <!-- QUICK NAVIGATION CARDS -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white flex-grow-1">
                    <h5 class="fw-bold text-dark mb-3">Akses Cepat Warga</h5>
                    <p class="text-secondary small mb-4">
                        Gunakan tombol navigasi di bawah ini untuk melihat daftar warga komplek, peta lokasi rumah, atau kembali ke halaman utama situs.
                    </p>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('warga.data-warga') }}" class="card border text-decoration-none h-100 p-3 rounded-3 shadow-none transition-all hover-card">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="p-3 bg-primary-subtle text-primary rounded-3">
                                        <i class="bi bi-people-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1">Data Warga</h6>
                                        <small class="text-muted">Daftar penduduk</small>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="{{ route('warga.peta-komplek') }}" class="card border text-decoration-none h-100 p-3 rounded-3 shadow-none transition-all hover-card">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="p-3 bg-success-subtle text-success rounded-3">
                                        <i class="bi bi-map-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1">Peta Komplek</h6>
                                        <small class="text-muted">Blok E1, E2, E3</small>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="{{ route('home') }}" class="card border text-decoration-none h-100 p-3 rounded-3 shadow-none transition-all hover-card">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="p-3 bg-warning-subtle text-warning rounded-3">
                                        <i class="bi bi-house-door-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1">Landing Page</h6>
                                        <small class="text-muted">Beranda utama</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="mt-4 p-4 rounded-4 bg-light border border-light d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                <i class="bi bi-shield-lock-fill"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Keamanan & Privasi Data</h6>
                                <small class="text-muted">Data NIK dan dokumen warga dijaga kerahasiaannya oleh pengurus RT.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
