@extends('layouts.app')

@section('title', 'Dashboard - SIK RT 04/11')
@section('page-heading', 'Dashboard Utama')

@section('content')

<div class="p-4">

    {{-- GREETING --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Selamat Datang, Admin!</h4>
        <p class="text-secondary mb-0">
            Pantau data kependudukan dan sebaran warga komplek
            RT 04 RW 11 dengan mudah hari ini.
        </p>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-primary-subtle text-primary rounded-3
                                d-flex align-items-center justify-content-center"
                        style="width:48px;height:48px;flex-shrink:0;">
                        <i class="fa-solid fa-users fs-5"></i>
                    </div>
                    <div>
                        <div class="text-secondary small">Total Warga</div>
                        <h4 class="fw-bold mb-0">{{ $totalWarga }} Orang</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-success-subtle text-success rounded-3
                                d-flex align-items-center justify-content-center"
                        style="width:48px;height:48px;flex-shrink:0;">
                        <i class="fa-solid fa-house fs-5"></i>
                    </div>
                    <div>
                        <div class="text-secondary small">Total Rumah</div>
                        <h4 class="fw-bold mb-0">{{ $totalRumah }} Unit</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-warning-subtle text-warning rounded-3
                                d-flex align-items-center justify-content-center"
                        style="width:48px;height:48px;flex-shrink:0;">
                        <i class="fa-regular fa-address-card fs-5"></i>
                    </div>
                    <div>
                        <div class="text-secondary small">Total KK</div>
                        <h4 class="fw-bold mb-0">{{ $totalKK }} Keluarga</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-info-subtle text-info rounded-3
                                d-flex align-items-center justify-content-center"
                        style="width:48px;height:48px;flex-shrink:0;">
                        <i class="fa-solid fa-map-location-dot fs-5"></i>
                    </div>
                    <div>
                        <div class="text-secondary small">Komplek Wilayah</div>
                        <h4 class="fw-bold mb-0">{{ $totalKomplek }} Blok</h4>
                        <small class="text-secondary">E1, E2, dan E3</small>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- PENCARIAN --}}
    <div class="card border mb-4">
        <div class="card-body p-4">

            <h6 class="fw-bold mb-3">Pencarian Cepat Warga</h6>

            <div class="row g-2">
                <div class="col">
                        {{-- FORM PENCARIAN --}}
                        <form action="{{ route('dashboard') }}" method="GET">
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fa-solid fa-magnifying-glass text-secondary"></i>
                                </span>
                                <input type="text" name="search" class="form-control" placeholder="Cari nama, NIK, atau nomor KK..."
                                    value="{{ $search ?? '' }}" >
                                <button type="submit" class="btn btn-primary">
                                    Cari Warga
                                </button>
                            </div>
                        </form>
                    @if (isset($hasilPencarian) && $search !== '')
                        <div class="mt-4">
                            <h5 class="fw-bold mb-3">
                                Hasil Pencarian ({{ $hasilPencarian->count() }})
                            </h5>
                            @forelse ($hasilPencarian as $warga)
                                <div class="border rounded-3 p-3 mb-2">
                                    <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                                        <div>
                                            <h6 class="fw-bold mb-1">{{ $warga->nama }}</h6>
                                            <div class="text-secondary small">NIK: {{ $warga->nik }}</div>
                                            <div class="text-secondary small">
                                                Alamat: {{ $warga->alamat ?? $warga->keluarga?->rumah?->alamat ?? '-' }}
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-start gap-2">
                                            <button type="button" class="btn btn-outline-primary btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#detailDashboardWarga{{ $warga->id }}">
                                                <i class="fa-solid fa-eye me-1"></i>Lihat Detail
                                            </button>
                                            <a href="{{ route('peta-komplek', ['warga' => $warga->id]) }}"
                                                class="btn btn-outline-success btn-sm">
                                                <i class="fa-solid fa-map-location-dot me-1"></i>Lihat Peta Rumah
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
                                                <h5 class="modal-title" id="judulDetailDashboard{{ $warga->id }}">
                                                    Detail Warga
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered align-middle mb-0">
                                                        <tbody>
                                                            <tr><th>Nama Lengkap</th><td>{{ $warga->nama }}</td></tr>
                                                            <tr><th>NIK</th><td>{{ $warga->nik }}</td></tr>
                                                            <tr><th>Tempat, Tanggal Lahir</th><td>{{ $warga->tempat_lahir ?? '-' }}, {{ $warga->tanggal_lahir?->format('d-m-Y') ?? '-' }}</td></tr>
                                                            <tr><th>Jenis Kelamin</th><td>{{ $warga->jenis_kelamin ?? '-' }}</td></tr>
                                                            <tr><th>Agama</th><td>{{ $warga->agama ?? '-' }}</td></tr>
                                                            <tr><th>Nomor HP</th><td>{{ $warga->no_hp ?? '-' }}</td></tr>
                                                            <tr><th>Status Pernikahan</th><td>{{ $warga->status_nikah ?? '-' }}</td></tr>
                                                            <tr><th>Asal Warga</th><td>{{ $warga->asal_warga ?? '-' }}</td></tr>
                                                            <tr><th>Asal Daerah</th><td>{{ $warga->asal_daerah ?? '-' }}</td></tr>
                                                            <tr><th>Alamat</th><td>{{ $warga->alamat ?? $warga->keluarga?->rumah?->alamat ?? '-' }}</td></tr>
                                                            <tr><th>Komplek / Rumah</th><td>{{ $warga->keluarga?->rumah?->komplek?->nama_komplek ?? '-' }} / {{ $warga->keluarga?->rumah?->nomor_rumah ?? '-' }}</td></tr>
                                                            <tr><th>Nomor KK</th><td>{{ $warga->keluarga?->no_kk ?? '-' }}</td></tr>
                                                            <tr><th>Nama Kepala KK</th><td>{{ $warga->keluarga?->nama_kk ?? '-' }}</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <a href="{{ route('peta-komplek', ['warga' => $warga->id]) }}"
                                                    class="btn btn-primary">
                                                    <i class="fa-solid fa-map-location-dot me-1"></i>Lihat Peta Rumah
                                                </a>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    Tutup
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="alert alert-warning">
                                    Data warga tidak ditemukan.
                                </div>
                            @endforelse
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- AKSES CEPAT --}}
    <h6 class="fw-bold mb-3">Akses Cepat Menu</h6>

    <div class="row g-3">

        <div class="col-12 col-lg-6">
            <div class="card border h-100">
                <div class="card-body p-4">

                    <div class="bg-primary-subtle text-primary rounded-3
                                d-flex align-items-center justify-content-center mb-3"
                        style="width:48px;height:48px;">
                        <i class="fa-solid fa-users fs-5"></i>
                    </div>

                    <h6 class="fw-bold">Kelola Data Warga</h6>

                    <p class="text-secondary mb-3">
                        Lihat, tambah, edit, dan kelola data warga
                        di komplek E1, E2, dan E3.
                    </p>

                    <a href="{{ route('data-warga') }}"
                        class="text-primary text-decoration-none fw-semibold">
                        Buka Data Warga
                        <i class="fa-solid fa-chevron-right ms-1"></i>
                    </a>

                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card border h-100">
                <div class="card-body p-4">

                    <div class="bg-success-subtle text-success rounded-3
                                d-flex align-items-center justify-content-center mb-3"
                        style="width:48px;height:48px;">
                        <i class="fa-solid fa-map fs-5"></i>
                    </div>

                    <h6 class="fw-bold">Peta Komplek Rumah</h6>

                    <p class="text-secondary mb-3">
                        Lihat lokasi rumah warga berdasarkan blok
                        E1, E2, dan E3.
                    </p>

                    <a href="{{ route('peta-komplek') }}"
                        class="text-success text-decoration-none fw-semibold">
                        Buka Peta Komplek
                        <i class="fa-solid fa-chevron-right ms-1"></i>
                    </a>

                </div>
            </div>
        </div>

    </div>

</div>

@endsection
