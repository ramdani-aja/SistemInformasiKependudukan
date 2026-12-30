@extends('layouts.app')

@section('title', 'Dashboard - SIK RT 04/11')
@section('page-heading', 'Dashboard Utama')

@section('content')

<div class="container-fluid p-4">

    {{-- HERO BANNER --}}
    <div class="dashboard-hero shadow-sm mb-4">
        <div class="dashboard-hero-content d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
            <div>
                <span class="sik-glass-chip small fw-semibold mb-3">
                    <i class="bi bi-shield-check"></i>
                    <span>Panel Administrator RT 04 / RW 11</span>
                </span>
                <h2 class="fw-bold mb-2" style="letter-spacing: -.03em;">
                    Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}
                </h2>
                <p class="mb-0" style="color: rgba(255,255,255,.85); max-width: 620px;">
                    Pantau data kependudukan, verifikasi akun warga, dan sebaran rumah komplek RT 04 RW 11 secara terpadu hari ini.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('tambah-data-warga') }}" class="btn btn-light text-primary fw-bold px-3">
                    <i class="bi bi-person-plus-fill"></i>Tambah Warga
                </a>
                <a href="{{ route('admin.users') }}" class="btn btn-outline-light fw-semibold px-3">
                    <i class="bi bi-person-check-fill"></i>Verifikasi Akun
                </a>
            </div>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card sik-stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="sik-icon-box bg-primary-subtle text-primary">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-medium">Total Warga</div>
                        <h4 class="fw-bold mb-0">{{ $totalWarga }} <span class="fs-6 fw-semibold text-secondary">Orang</span></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card sik-stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="sik-icon-box bg-success-subtle text-success">
                        <i class="fa-solid fa-house"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-medium">Total Rumah</div>
                        <h4 class="fw-bold mb-0">{{ $totalRumah }} <span class="fs-6 fw-semibold text-secondary">Unit</span></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card sik-stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="sik-icon-box bg-warning-subtle text-warning">
                        <i class="fa-regular fa-address-card"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-medium">Total KK</div>
                        <h4 class="fw-bold mb-0">{{ $totalKK }} <span class="fs-6 fw-semibold text-secondary">Keluarga</span></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card sik-stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="sik-icon-box bg-info-subtle text-info">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-medium">Komplek Wilayah</div>
                        <h4 class="fw-bold mb-0">{{ $totalKomplek }} <span class="fs-6 fw-semibold text-secondary">Blok (E1–E3)</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PENCARIAN --}}
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="sik-icon-box-sm bg-primary-subtle text-primary">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0">Pencarian Cepat Warga</h6>
                    <small class="text-secondary">Cari berdasarkan nama lengkap, NIK, atau nomor Kartu Keluarga.</small>
                </div>
            </div>

            <form action="{{ route('dashboard') }}" method="GET">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="fa-solid fa-magnifying-glass text-secondary"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-1"
                        placeholder="Cari nama, NIK, atau nomor KK..."
                        value="{{ $search ?? '' }}">
                    <button type="submit" class="btn btn-primary px-4">
                        Cari Warga
                    </button>
                </div>
            </form>

            @if (isset($hasilPencarian) && $search !== '')
                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0">Hasil Pencarian</h6>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1">
                            {{ $hasilPencarian->count() }} ditemukan
                        </span>
                    </div>

                    @forelse ($hasilPencarian as $warga)
                        <div class="border rounded-3 p-3 mb-2 bg-light-subtle hover-card">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="sik-avatar-initial">
                                        {{ strtoupper(substr($warga->nama, 0, 1)) }}
                                    </span>
                                    <div>
                                        <h6 class="fw-bold mb-1">{{ $warga->nama }}</h6>
                                        <div class="text-secondary small">
                                            <span class="font-monospace">NIK: {{ $warga->nik }}</span>
                                            <span class="mx-1">&bull;</span>
                                            <span>{{ $warga->alamat ?? $warga->keluarga?->rumah?->alamat ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <button type="button" class="btn btn-outline-primary btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailDashboardWarga{{ $warga->id }}">
                                        <i class="fa-solid fa-eye"></i>Lihat Detail
                                    </button>
                                    <a href="{{ route('peta-komplek', ['warga' => $warga->id]) }}"
                                        class="btn btn-outline-success btn-sm">
                                        <i class="fa-solid fa-map-location-dot"></i>Lihat Peta
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="detailDashboardWarga{{ $warga->id }}"
                            tabindex="-1" aria-labelledby="judulDetailDashboard{{ $warga->id }}"
                            aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold" id="judulDetailDashboard{{ $warga->id }}">
                                            Detail Warga
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered align-middle mb-0">
                                                <tbody>
                                                    <tr><th style="width: 34%;">Nama Lengkap</th><td>{{ $warga->nama }}</td></tr>
                                                    <tr><th>NIK</th><td class="font-monospace">{{ $warga->nik }}</td></tr>
                                                    <tr><th>Tempat, Tanggal Lahir</th><td>{{ $warga->tempat_lahir ?? '-' }}, {{ $warga->tanggal_lahir?->format('d-m-Y') ?? '-' }}</td></tr>
                                                    <tr><th>Jenis Kelamin</th><td>{{ $warga->jenis_kelamin ?? '-' }}</td></tr>
                                                    <tr><th>Agama</th><td>{{ $warga->agama ?? '-' }}</td></tr>
                                                    <tr><th>Nomor HP</th><td>{{ $warga->no_hp ?? '-' }}</td></tr>
                                                    <tr><th>Status Pernikahan</th><td>{{ $warga->status_nikah ?? '-' }}</td></tr>
                                                    <tr><th>Asal Warga</th><td>{{ $warga->asal_warga ?? '-' }}</td></tr>
                                                    <tr><th>Asal Daerah</th><td>{{ $warga->asal_daerah ?? '-' }}</td></tr>
                                                    <tr><th>Alamat</th><td>{{ $warga->alamat ?? $warga->keluarga?->rumah?->alamat ?? '-' }}</td></tr>
                                                    <tr><th>Komplek / Rumah</th><td>{{ $warga->keluarga?->rumah?->komplek?->nama_komplek ?? '-' }} / {{ $warga->keluarga?->rumah?->nomor_rumah ?? '-' }}</td></tr>
                                                    <tr><th>Nomor KK</th><td class="font-monospace">{{ $warga->keluarga?->no_kk ?? '-' }}</td></tr>
                                                    <tr><th>Nama Kepala KK</th><td>{{ $warga->keluarga?->nama_kk ?? '-' }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <a href="{{ route('peta-komplek', ['warga' => $warga->id]) }}"
                                            class="btn btn-primary">
                                            <i class="fa-solid fa-map-location-dot"></i>Lihat Peta Rumah
                                        </a>
                                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-warning border-0 bg-warning-subtle text-warning-emphasis mb-0">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>Data warga dengan kata kunci tersebut tidak ditemukan.
                        </div>
                    @endforelse
                </div>
            @endif
        </div>
    </div>

    {{-- AKSES CEPAT --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="fw-bold mb-0">Akses Cepat Menu</h6>
        <span class="text-secondary small">Pintasan modul utama</span>
    </div>

    <div class="row g-3">
        <div class="col-12 col-md-6 col-xl-3">
            <a href="{{ route('data-warga') }}" class="card hover-card text-decoration-none h-100">
                <div class="card-body d-flex flex-column">
                    <div class="sik-icon-box bg-primary-subtle text-primary mb-3">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Kelola Data Warga</h6>
                    <p class="text-secondary small mb-3">
                        Lihat, tambah, edit, dan ekspor data warga komplek E1, E2, dan E3.
                    </p>
                    <span class="text-primary fw-semibold small mt-auto">
                        Buka Data Warga <i class="fa-solid fa-chevron-right ms-1"></i>
                    </span>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <a href="{{ route('peta-komplek') }}" class="card hover-card text-decoration-none h-100">
                <div class="card-body d-flex flex-column">
                    <div class="sik-icon-box bg-success-subtle text-success mb-3">
                        <i class="fa-solid fa-map"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Peta Komplek Rumah</h6>
                    <p class="text-secondary small mb-3">
                        Lihat titik lokasi rumah warga berdasarkan blok E1, E2, dan E3.
                    </p>
                    <span class="text-success fw-semibold small mt-auto">
                        Buka Peta Komplek <i class="fa-solid fa-chevron-right ms-1"></i>
                    </span>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <a href="{{ route('admin.pengumuman.index') }}" class="card hover-card text-decoration-none h-100">
                <div class="card-body d-flex flex-column">
                    <div class="sik-icon-box bg-warning-subtle text-warning mb-3">
                        <i class="bi bi-megaphone-fill"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Kelola Pengumuman</h6>
                    <p class="text-secondary small mb-3">
                        Terbitkan informasi dan pemberitahuan resmi untuk seluruh warga RT.
                    </p>
                    <span class="text-warning-emphasis fw-semibold small mt-auto">
                        Buka Pengumuman <i class="fa-solid fa-chevron-right ms-1"></i>
                    </span>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <a href="{{ route('admin.kegiatan.index') }}" class="card hover-card text-decoration-none h-100">
                <div class="card-body d-flex flex-column">
                    <div class="sik-icon-box bg-info-subtle text-info mb-3">
                        <i class="bi bi-calendar-event-fill"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Agenda Kegiatan</h6>
                    <p class="text-secondary small mb-3">
                        Publikasikan jadwal dan dokumentasi kegiatan lingkungan RT 04/11.
                    </p>
                    <span class="text-info-emphasis fw-semibold small mt-auto">
                        Buka Kegiatan <i class="fa-solid fa-chevron-right ms-1"></i>
                    </span>
                </div>
            </a>
        </div>
    </div>

</div>

@endsection
