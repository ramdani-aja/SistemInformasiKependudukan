@extends('layouts.app')

@section('title', 'Profil Saya - SIK RT 04/11')
@section('page-heading', 'Profil Saya')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <a href="{{ route('warga.dashboard') }}" class="sik-back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    <div class="sik-page-header">
        <div>
            <span class="sik-eyebrow">
                <i class="bi bi-person-vcard-fill"></i>Identitas Warga
            </span>
            <h2 class="sik-page-title">Profil dan Data Keluarga</h2>
            <p class="sik-page-subtitle">
                Informasi pribadi dan keluarga yang terhubung dengan akun Anda.
            </p>
        </div>
    </div>

    @if ($warga)
        @php
            $rumah = $keluarga ? $keluarga->rumah : null;
            $komplek = $rumah ? $rumah->komplek : null;
            $anggotaLain = collect();

            if ($keluarga) {
                $anggotaLain = $keluarga->warga
                    ->where('id', '!=', $warga->id)
                    ->values();
            }
        @endphp

        <div class="dashboard-hero shadow-sm mb-4">
            <div class="dashboard-hero-content d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="resident-avatar fw-bold fs-3 flex-shrink-0" style="width: 68px; height: 68px;">
                        {{ strtoupper(substr($warga->nama ?: Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1 text-white">{{ $warga->nama ?: 'Belum ada data' }}</h3>
                        <div class="small" style="color: rgba(255,255,255,.84);">
                            <span class="font-monospace">NIK: {{ $warga->nik ?: '-' }}</span>
                            <span class="mx-2">&bull;</span>
                            <span>Komplek {{ $komplek->nama_komplek ?? '-' }} / Rumah {{ $rumah->nomor_rumah ?? '-' }}</span>
                        </div>
                    </div>
                </div>
                <span class="sik-glass-chip py-2 px-3 small fw-semibold align-self-start align-self-md-center">
                    <i class="bi bi-house-check-fill"></i>
                    <span>{{ $warga->hubungan_keluarga ?: 'Warga RT 04/11' }}</span>
                </span>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-xl-6">
                <section class="card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                            <div class="sik-icon-box-sm bg-primary-subtle text-primary">
                                <i class="bi bi-person-lines-fill"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">Data Pribadi Anda</h5>
                                <small class="text-secondary">Biodata kependudukan pribadi.</small>
                            </div>
                        </div>

                        <div class="sik-kv-list">
                            <div class="sik-kv-row"><span class="sik-kv-label">Nama lengkap</span><span class="sik-kv-value">{{ $warga->nama ?: 'Belum ada data' }}</span></div>
                            <div class="sik-kv-row"><span class="sik-kv-label">NIK</span><span class="sik-kv-value font-monospace">{{ $warga->nik ?: 'Belum ada data' }}</span></div>
                            <div class="sik-kv-row"><span class="sik-kv-label">Jenis kelamin</span><span class="sik-kv-value">{{ $warga->jenis_kelamin ?: 'Belum ada data' }}</span></div>
                            <div class="sik-kv-row"><span class="sik-kv-label">Tempat lahir</span><span class="sik-kv-value">{{ $warga->tempat_lahir ?: 'Belum ada data' }}</span></div>
                            <div class="sik-kv-row">
                                <span class="sik-kv-label">Tanggal lahir</span>
                                <span class="sik-kv-value">
                                    @if ($warga->tanggal_lahir)
                                        {{ $warga->tanggal_lahir->format('d-m-Y') }}
                                    @else
                                        Belum ada data
                                    @endif
                                </span>
                            </div>
                            <div class="sik-kv-row"><span class="sik-kv-label">Agama</span><span class="sik-kv-value">{{ $warga->agama ?: 'Belum ada data' }}</span></div>
                            <div class="sik-kv-row"><span class="sik-kv-label">Nomor HP</span><span class="sik-kv-value">{{ $warga->no_hp ?: 'Belum ada data' }}</span></div>
                            <div class="sik-kv-row"><span class="sik-kv-label">Alamat</span><span class="sik-kv-value">{{ $warga->alamat ?: 'Belum ada data' }}</span></div>
                            <div class="sik-kv-row"><span class="sik-kv-label">Status pernikahan</span><span class="sik-kv-value">{{ $warga->status_nikah ?: 'Belum ada data' }}</span></div>
                            <div class="sik-kv-row"><span class="sik-kv-label">Hubungan keluarga</span><span class="sik-kv-value">{{ $warga->hubungan_keluarga ?: 'Belum ada data' }}</span></div>
                            <div class="sik-kv-row"><span class="sik-kv-label">Asal warga</span><span class="sik-kv-value">{{ $warga->asal_warga ?: 'Belum ada data' }}</span></div>
                            <div class="sik-kv-row"><span class="sik-kv-label">Asal daerah</span><span class="sik-kv-value">{{ $warga->asal_daerah ?: 'Belum ada data' }}</span></div>
                            <div class="sik-kv-row"><span class="sik-kv-label">Tahun mulai tinggal</span><span class="sik-kv-value">{{ $warga->tahun_mulai_tinggal ?: 'Belum ada data' }}</span></div>
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-12 col-xl-6">
                <section class="card mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                            <div class="sik-icon-box-sm bg-success-subtle text-success">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">Data Keluarga</h5>
                                <small class="text-secondary">Kartu Keluarga dan daftar anggota terdaftar.</small>
                            </div>
                        </div>

                        <div class="sik-kv-list mb-4">
                            <div class="sik-kv-row">
                                <span class="sik-kv-label">Nomor KK</span>
                                <span class="sik-kv-value font-monospace">{{ $keluarga->no_kk ?? 'Belum ada data' }}</span>
                            </div>
                            <div class="sik-kv-row">
                                <span class="sik-kv-label">Kepala keluarga</span>
                                <span class="sik-kv-value">{{ $keluarga->nama_kk ?? 'Belum ada data' }}</span>
                            </div>
                        </div>

                        <h6 class="fw-bold mb-3">Anggota keluarga lainnya</h6>
                        @if ($anggotaLain->isNotEmpty())
                            <div class="table-responsive border rounded-3">
                                <table class="table table-hover table-sm align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="px-3">Nama</th>
                                            <th>Hubungan</th>
                                            <th>Jenis Kelamin</th>
                                            <th>TTL</th>
                                            <th>Agama</th>
                                            <th class="px-3">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($anggotaLain as $anggota)
                                            <tr>
                                                <td class="px-3 fw-semibold">{{ $anggota->nama ?: 'Belum ada data' }}</td>
                                                <td><span class="badge bg-light text-dark border">{{ $anggota->hubungan_keluarga ?: 'Belum ada data' }}</span></td>
                                                <td class="small text-secondary">{{ $anggota->jenis_kelamin ?: 'Belum ada data' }}</td>
                                                <td class="small text-secondary">
                                                    {{ $anggota->tempat_lahir ?: 'Belum ada data' }}
                                                    /
                                                    @if ($anggota->tanggal_lahir)
                                                        {{ $anggota->tanggal_lahir->format('d-m-Y') }}
                                                    @else
                                                        Belum ada data
                                                    @endif
                                                </td>
                                                <td class="small text-secondary">{{ $anggota->agama ?: 'Belum ada data' }}</td>
                                                <td class="px-3 small text-secondary">{{ $anggota->status_nikah ?: 'Belum ada data' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-secondary mb-0">
                                Belum ada data anggota keluarga lainnya.
                            </p>
                        @endif
                    </div>
                </section>

                <section class="card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                            <div class="sik-icon-box-sm bg-warning-subtle text-warning">
                                <i class="bi bi-house-door-fill"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">Tempat Tinggal</h5>
                                <small class="text-secondary">Alamat domisili di lingkungan RT 04/11.</small>
                            </div>
                        </div>

                        <div class="sik-kv-list">
                            <div class="sik-kv-row">
                                <span class="sik-kv-label">Komplek</span>
                                <span class="sik-kv-value">{{ $komplek->nama_komplek ?? 'Belum ada data' }}</span>
                            </div>
                            <div class="sik-kv-row">
                                <span class="sik-kv-label">Nomor rumah</span>
                                <span class="sik-kv-value">{{ $rumah->nomor_rumah ?? 'Belum ada data' }}</span>
                            </div>
                            <div class="sik-kv-row">
                                <span class="sik-kv-label">Alamat rumah</span>
                                <span class="sik-kv-value">{{ $rumah->alamat ?? 'Belum ada data' }}</span>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    @else
        <div class="alert alert-warning border-0 bg-warning-subtle text-warning-emphasis">
            Data kependudukan belum terhubung dengan akun Anda. Hubungi Admin RT.
        </div>
    @endif
</div>
@endsection
