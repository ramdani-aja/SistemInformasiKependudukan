@extends('layouts.app')

@section('title', 'Dashboard Warga - SIK RT 04/11')
@section('page-heading', 'Dashboard Warga')

@section('content')
<div class="container py-4">
    <!-- TOP HERO BANNER -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 text-white overflow-hidden resident-hero">
        <div class="card-body p-4 p-md-5 position-relative">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4 position-relative z-1">
                <div>
                    <span class="sik-glass-chip small fw-semibold mb-3">
                        <i class="bi bi-houses-fill"></i>
                        <span>Portal Warga RT 04/11</span>
                    </span>
                    <h1 class="fw-bold display-6 mb-2" style="letter-spacing: -.03em;">Halo, {{ Auth::user()->name }}</h1>
                    <p class="mb-0 fs-6" style="color: rgba(255,255,255,.84); max-width: 580px;">
                        Selamat datang kembali di Sistem Informasi Kependudukan lingkungan RT 04 / RW 11.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="sik-glass-chip flex-column align-items-start px-4 py-3">
                        <small style="color: rgba(255,255,255,.78);">Status Akun</small>
                        <span class="d-inline-flex align-items-center fw-bold text-success bg-white px-3 py-1 rounded-pill shadow-sm small">
                            <i class="bi bi-check-circle-fill text-success me-1"></i>Aktif
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STATUS & PELENGKAPAN DATA KELUARGA -->
    <div class="card mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="sik-icon-box bg-primary-subtle text-primary">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold text-dark mb-1">Status Pendataan &amp; Data Keluarga</h4>
                        <p class="text-secondary small mb-0">Kelola dan lengkapi data anggota keluarga, pasangan, anak, serta dokumen resmi.</p>
                    </div>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    @if($keluarga)
                        @if($keluarga->status_pendataan === 'belum_lengkap')
                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-2 rounded-pill fw-bold">Belum Lengkap</span>
                            <a href="{{ route('warga.lengkapi-data') }}" class="btn btn-primary btn-sm px-3">
                                <i class="bi bi-pencil-square"></i>Lengkapi Data
                            </a>
                        @elseif($keluarga->status_pendataan === 'diajukan')
                            <span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-2 rounded-pill fw-bold">Menunggu Verifikasi Admin</span>
                        @elseif($keluarga->status_pendataan === 'perlu_perbaikan')
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill fw-bold">Perlu Perbaikan</span>
                            <a href="{{ route('warga.lengkapi-data') }}" class="btn btn-danger btn-sm px-3">
                                <i class="bi bi-exclamation-triangle"></i>Perbaiki Data
                            </a>
                        @elseif($keluarga->status_pendataan === 'terverifikasi')
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fw-bold">
                                <i class="bi bi-check-circle me-1"></i>Terverifikasi Admin
                            </span>
                        @endif
                    @endif
                </div>
            </div>

            @if($keluarga && $keluarga->status_pendataan === 'belum_lengkap')
                <div class="alert alert-info d-flex align-items-center mb-4 border-0 bg-info-subtle text-info-emphasis rounded-3">
                    <i class="bi bi-info-circle-fill fs-4 me-3 flex-shrink-0"></i>
                    <div>
                        <strong>Data keluarga Anda belum lengkap!</strong> Silakan klik tombol "Lengkapi Data" untuk memasukkan biodata anggota keluarga, pasangan, anak, serta upload Kartu Keluarga (KK) &amp; KTP masing-masing anggota.
                    </div>
                </div>
            @elseif($keluarga && $keluarga->status_pendataan === 'perlu_perbaikan')
                <div class="alert alert-danger d-flex align-items-center mb-4 border-0 bg-danger-subtle text-danger-emphasis rounded-3">
                    <i class="bi bi-exclamation-triangle-fill fs-4 me-3 flex-shrink-0"></i>
                    <div>
                        <strong>Data Anda perlu diperbaiki oleh Admin.</strong> Silakan klik tombol "Perbaiki Data" untuk menyesuaikan kembali data Anda.
                    </div>
                </div>
            @endif

            @if($keluarga)
                @php
                    $dokumenKk = $keluarga->dokumen->firstWhere('jenis_dokumen', 'KK');
                    $kkSudahDiinput = $dokumenKk && filled($dokumenKk->file_path);
                @endphp
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 p-3 mb-4 rounded-3 bg-light border">
                    <div class="d-flex align-items-center gap-3">
                        <span class="sik-icon-box-sm bg-white border text-primary">
                            <i class="bi bi-card-heading"></i>
                        </span>
                        <div>
                            <small class="text-secondary d-block">Nomor Kartu Keluarga (KK)</small>
                            <span class="fw-bold font-monospace text-dark fs-6">{{ $keluarga->no_kk }}</span>
                        </div>
                    </div>
                    <div>
                        @if($kkSudahDiinput)
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                                <i class="bi bi-file-earmark-check me-1"></i>Dokumen KK Sudah Diupload
                            </span>
                        @else
                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-2 rounded-pill">
                                <i class="bi bi-file-earmark-x me-1"></i>Dokumen KK Belum Diupload
                            </span>
                        @endif
                    </div>
                </div>
            @endif

            @if($keluarga && $keluarga->warga->isNotEmpty())
                <div class="table-responsive border rounded-3">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="px-3">Nama Anggota</th>
                                <th class="px-3">Hubungan</th>
                                <th class="px-3">NIK</th>
                                <th class="px-3">TTL</th>
                                <th class="px-3">Jenis Kelamin</th>
                                <th class="px-3">Status KTP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($keluarga->warga as $anggota)
                                @php
                                    $dokumenKtp = $anggota->dokumen->firstWhere('jenis_dokumen', 'KTP');
                                    $ktpSudahDiinput = $dokumenKtp && filled($dokumenKtp->file_path);
                                @endphp
                                <tr>
                                    <td class="fw-semibold px-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="sik-avatar-initial" style="width: 32px; height: 32px; flex-basis: 32px; font-size: .78rem;">
                                                {{ strtoupper(substr($anggota->nama, 0, 1)) }}
                                            </span>
                                            <span>{{ $anggota->nama }}</span>
                                        </div>
                                    </td>
                                    <td class="px-3">
                                        <span class="badge bg-light text-dark border">{{ $anggota->hubungan_keluarga ?? '-' }}</span>
                                    </td>
                                    <td class="px-3 font-monospace text-secondary small">{{ $anggota->nik ?? '-' }}</td>
                                    <td class="px-3 text-secondary small">
                                        {{ $anggota->tempat_lahir ?? '-' }},
                                        {{ $anggota->tanggal_lahir?->format('d-m-Y') ?? '-' }}
                                    </td>
                                    <td class="px-3 text-secondary small">{{ $anggota->jenis_kelamin ?? '-' }}</td>
                                    <td class="px-3">
                                        @if($ktpSudahDiinput)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1">KTP Diupload</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2 py-1">KTP Belum</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @elseif($keluarga)
                <div class="alert alert-warning border-0 bg-warning-subtle text-warning-emphasis mb-0">
                    Data anggota keluarga belum tersedia. Hubungi Admin RT.
                </div>
            @else
                <div class="alert alert-warning border-0 bg-warning-subtle text-warning-emphasis mb-0">
                    Data keluarga belum terhubung dengan akun Anda. Hubungi Admin RT.
                </div>
            @endif
        </div>
    </div>

    <!-- PENGUMUMAN & KEGIATAN -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-6">
            <section class="card h-100">
                <div class="card-body">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="sik-icon-box-sm bg-primary-subtle text-primary">
                                <i class="bi bi-megaphone-fill"></i>
                            </span>
                            <div>
                                <h4 class="h5 fw-bold text-dark mb-0">Pengumuman Terbaru</h4>
                                <p class="text-secondary small mb-0">Informasi penting dari pengurus RT.</p>
                            </div>
                        </div>
                        <a href="{{ route('warga.pengumuman.index') }}" class="btn btn-outline-primary btn-sm">
                            Semua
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
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 160) }}
                            </p>
                        </article>
                    @empty
                        <div class="sik-empty-state py-4 border-top">
                            <div class="sik-empty-icon">
                                <i class="bi bi-megaphone"></i>
                            </div>
                            <p class="mb-0 small">Belum ada pengumuman.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-6">
            <section class="card h-100">
                <div class="card-body">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="sik-icon-box-sm bg-success-subtle text-success">
                                <i class="bi bi-calendar-event-fill"></i>
                            </span>
                            <div>
                                <h4 class="h5 fw-bold text-dark mb-0">Kegiatan Warga</h4>
                                <p class="text-secondary small mb-0">Agenda kegiatan di lingkungan RT 04/11.</p>
                            </div>
                        </div>
                        <a href="{{ route('warga.kegiatan.index') }}" class="btn btn-outline-primary btn-sm">
                            Semua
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
                            <p class="small text-primary mb-1">
                                <i class="bi bi-geo-alt me-1"></i>{{ $item->lokasi }}
                            </p>
                            <p class="text-secondary small mb-0">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi), 140) }}
                            </p>
                        </article>
                    @empty
                        <div class="sik-empty-state py-4 border-top">
                            <div class="sik-empty-icon bg-success-subtle text-success">
                                <i class="bi bi-calendar-x"></i>
                            </div>
                            <p class="mb-0 small">Belum ada kegiatan.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

    <!-- PROFIL & AKSES CEPAT -->
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="resident-avatar fw-bold fs-3 mb-3 bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 70px; height: 70px;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <h4 class="fw-bold text-dark mb-1">{{ Auth::user()->name }}</h4>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill mb-4">
                        Warga RT 04 / RW 11
                    </span>

                    @php $warga = Auth::user()->warga; @endphp

                    @if($warga)
                        <div class="text-start d-flex flex-column gap-2">
                            <div class="sik-kv-row">
                                <span class="sik-kv-label">NIK</span>
                                <span class="sik-kv-value font-monospace">{{ $warga->nik }}</span>
                            </div>
                            <div class="sik-kv-row">
                                <span class="sik-kv-label">Nomor HP</span>
                                <span class="sik-kv-value">{{ $warga->no_hp ?? '-' }}</span>
                            </div>
                            <a href="{{ route('warga.profil') }}" class="btn btn-outline-primary w-100 mt-2">
                                <i class="bi bi-person-vcard"></i>Lihat Profil Lengkap
                            </a>
                        </div>
                    @else
                        <div class="alert alert-warning small mb-0">
                            Data kependudukan belum terhubung.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold text-dark mb-1">Akses Cepat Warga</h5>
                    <p class="text-secondary small mb-4">
                        Jelajahi menu layanan warga dan informasi lingkungan RT 04/11.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <a href="{{ route('warga.data-warga') }}" class="card border text-decoration-none h-100 p-3 rounded-3 shadow-none hover-card">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="sik-icon-box-sm bg-primary-subtle text-primary">
                                        <i class="bi bi-people-fill"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0">Data Warga</h6>
                                        <small class="text-secondary">Daftar penduduk</small>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="{{ route('warga.peta-komplek') }}" class="card border text-decoration-none h-100 p-3 rounded-3 shadow-none hover-card">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="sik-icon-box-sm bg-success-subtle text-success">
                                        <i class="bi bi-map-fill"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0">Peta Komplek</h6>
                                        <small class="text-secondary">Blok E1, E2, E3</small>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="{{ route('home') }}" class="card border text-decoration-none h-100 p-3 rounded-3 shadow-none hover-card">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="sik-icon-box-sm bg-warning-subtle text-warning">
                                        <i class="bi bi-house-door-fill"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0">Landing Page</h6>
                                        <small class="text-secondary">Beranda utama</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="p-3 rounded-4 bg-light border d-flex align-items-center gap-3 mt-auto">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                            <i class="bi bi-shield-lock-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">Privasi dan Keamanan Kependudukan</h6>
                            <small class="text-secondary">Seluruh data NIK dan dokumen warga dijaga kerahasiaannya dan hanya dapat diakses oleh pengurus RT berwenang.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
