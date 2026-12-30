@extends('layouts.app')

@section('title', 'Detail Warga - SIK RT 04/11')
@section('page-heading', 'Detail Warga')

@section('content')
@php
    $keluarga = $warga->keluarga;
    $anggotaKeluarga = $keluarga?->warga ?? collect();
    $dokumen = $warga->dokumen
        ->merge($keluarga?->dokumen ?? collect())
        ->merge($anggotaKeluarga->flatMap(fn ($anggota) => $anggota->dokumen))
        ->unique('id')
        ->values();
    $nilai = fn ($value) => filled($value) ? $value : 'Belum ada data';
@endphp

<div class="container-fluid px-3 px-md-4 py-4">
    <div class="mb-3">
        <a href="{{ route('data-warga') }}" class="sik-back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Data Warga</span>
        </a>
    </div>

    <div class="dashboard-hero shadow-sm mb-4">
        <div class="dashboard-hero-content d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="resident-avatar flex-shrink-0 fw-bold fs-3" style="width: 68px; height: 68px;">
                    {{ strtoupper(substr($warga->nama ?? 'W', 0, 1)) }}
                </div>
                <div>
                    <span class="sik-glass-chip py-1 px-2 small mb-2">
                        <i class="bi bi-person-vcard"></i>
                        <span>Profil Kependudukan Warga</span>
                    </span>
                    <h3 class="fw-bold mb-1 text-white">{{ $nilai($warga->nama) }}</h3>
                    <div class="small" style="color: rgba(255,255,255,.84);">
                        <span class="font-monospace">NIK: {{ $nilai($warga->nik) }}</span>
                        <span class="mx-2">&bull;</span>
                        <span>Komplek {{ $nilai($keluarga?->rumah?->komplek?->nama_komplek) }} / Rumah {{ $nilai($keluarga?->rumah?->nomor_rumah) }}</span>
                    </div>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('data-warga.edit', $warga->id) }}" class="btn btn-light text-primary fw-bold">
                    <i class="bi bi-pencil-square"></i>Edit Data
                </a>
                <a href="{{ route('peta-komplek', ['warga' => $warga->id]) }}" class="btn btn-outline-light fw-semibold">
                    <i class="bi bi-map"></i>Lihat Peta
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-6">
            <section class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                        <div class="sik-icon-box-sm bg-primary-subtle text-primary">
                            <i class="bi bi-person-lines-fill"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Data Pribadi</h5>
                            <small class="text-secondary">Identitas resmi berdasarkan data yang tersimpan.</small>
                        </div>
                    </div>

                    <div class="sik-kv-list">
                        <div class="sik-kv-row"><span class="sik-kv-label">Nama lengkap</span><span class="sik-kv-value">{{ $nilai($warga->nama) }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">NIK</span><span class="sik-kv-value font-monospace">{{ $nilai($warga->nik) }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Jenis kelamin</span><span class="sik-kv-value">{{ $nilai($warga->jenis_kelamin) }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Tempat lahir</span><span class="sik-kv-value">{{ $nilai($warga->tempat_lahir) }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Tanggal lahir</span><span class="sik-kv-value">{{ $warga->tanggal_lahir?->format('d-m-Y') ?? 'Belum ada data' }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Agama</span><span class="sik-kv-value">{{ $nilai($warga->agama) }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Nomor HP</span><span class="sik-kv-value">{{ $nilai($warga->no_hp) }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Alamat pada data warga</span><span class="sik-kv-value">{{ $nilai($warga->alamat) }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Status pernikahan</span><span class="sik-kv-value">{{ $nilai($warga->status_nikah) }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Hubungan keluarga</span><span class="sik-kv-value">{{ $nilai($warga->hubungan_keluarga) }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Asal warga</span><span class="sik-kv-value">{{ $nilai($warga->asal_warga) }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Asal daerah</span><span class="sik-kv-value">{{ $nilai($warga->asal_daerah) }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Tahun mulai tinggal</span><span class="sik-kv-value">{{ $nilai($warga->tahun_mulai_tinggal) }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Data dibuat</span><span class="sik-kv-value">{{ $warga->created_at?->format('d-m-Y H:i') ?? 'Belum ada data' }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Terakhir diperbarui</span><span class="sik-kv-value">{{ $warga->updated_at?->format('d-m-Y H:i') ?? 'Belum ada data' }}</span></div>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-12 col-xl-6">
            <section class="card mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                        <div class="sik-icon-box-sm bg-success-subtle text-success">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Data Keluarga</h5>
                            <small class="text-secondary">Informasi Kartu Keluarga dan daftar anggota.</small>
                        </div>
                    </div>

                    <div class="sik-kv-list mb-4">
                        <div class="sik-kv-row">
                            <span class="sik-kv-label">Nomor KK</span>
                            <span class="sik-kv-value font-monospace">{{ $nilai($keluarga?->no_kk) }}</span>
                        </div>
                        <div class="sik-kv-row">
                            <span class="sik-kv-label">Nama kepala keluarga</span>
                            <span class="sik-kv-value">{{ $nilai($keluarga?->nama_kk) }}</span>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3">Anggota keluarga</h6>
                    @if ($anggotaKeluarga->isNotEmpty())
                        <div class="table-responsive border rounded-3">
                            <table class="table table-hover table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="px-3">Nama</th>
                                        <th>NIK</th>
                                        <th>Hubungan</th>
                                        <th class="px-3">Tanggal lahir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($anggotaKeluarga as $anggota)
                                        <tr>
                                            <td class="px-3 fw-semibold">{{ $nilai($anggota->nama) }}</td>
                                            <td class="font-monospace small text-secondary">{{ $nilai($anggota->nik) }}</td>
                                            <td><span class="badge bg-light text-dark border">{{ $nilai($anggota->hubungan_keluarga) }}</span></td>
                                            <td class="px-3 small text-secondary">{{ $anggota->tanggal_lahir?->format('d-m-Y') ?? 'Belum ada data' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-secondary mb-0">Belum ada data anggota keluarga.</p>
                    @endif
                </div>
            </section>

            <section class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                        <div class="sik-icon-box-sm bg-warning-subtle text-warning">
                            <i class="bi bi-house-door-fill"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Data Rumah dan Komplek</h5>
                            <small class="text-secondary">Lokasi tempat tinggal dan koordinat pemetaan.</small>
                        </div>
                    </div>

                    <div class="sik-kv-list">
                        <div class="sik-kv-row"><span class="sik-kv-label">Komplek</span><span class="sik-kv-value">{{ $nilai($keluarga?->rumah?->komplek?->nama_komplek) }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Nomor rumah</span><span class="sik-kv-value">{{ $nilai($keluarga?->rumah?->nomor_rumah) }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Alamat rumah</span><span class="sik-kv-value">{{ $nilai($keluarga?->rumah?->alamat) }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Latitude</span><span class="sik-kv-value font-monospace">{{ $nilai($keluarga?->rumah?->latitude) }}</span></div>
                        <div class="sik-kv-row"><span class="sik-kv-label">Longitude</span><span class="sik-kv-value font-monospace">{{ $nilai($keluarga?->rumah?->longitude) }}</span></div>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-12">
            <section class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                        <div class="sik-icon-box-sm bg-info-subtle text-info">
                            <i class="bi bi-folder2-open"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Dokumen Keluarga</h5>
                            <small class="text-secondary">Dokumen warga ini dan dokumen yang dimiliki bersama keluarga.</small>
                        </div>
                    </div>

                    @if ($keluarga?->dokumen_kk)
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border rounded-3 p-3 mb-2 bg-light-subtle">
                            <div class="d-flex align-items-center gap-3">
                                <span class="sik-icon-box-sm bg-primary-subtle text-primary">
                                    <i class="bi bi-file-earmark-text-fill"></i>
                                </span>
                                <div>
                                    <strong>Kartu Keluarga</strong>
                                    <div class="small text-secondary">{{ basename($keluarga->dokumen_kk) }}</div>
                                </div>
                            </div>
                            <a href="{{ route('dokumen.keluarga.download', $keluarga) }}"
                                class="btn btn-outline-primary btn-sm">
                                <i class="fa-solid fa-download"></i>Unduh
                            </a>
                        </div>
                    @endif

                    @forelse ($dokumen as $itemDokumen)
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border rounded-3 p-3 mb-2 bg-light-subtle">
                            <div class="d-flex align-items-center gap-3">
                                <span class="sik-icon-box-sm bg-primary-subtle text-primary">
                                    <i class="bi bi-file-earmark-check-fill"></i>
                                </span>
                                <div>
                                    <strong>{{ $nilai($itemDokumen->jenis_dokumen) }}</strong>
                                    <div class="small text-secondary">{{ $nilai($itemDokumen->nama_file) }}</div>
                                </div>
                            </div>
                            @if ($itemDokumen->file_path)
                                <div class="d-flex gap-2">
                                    <a href="{{ route('dokumen.download', $itemDokumen) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fa-solid fa-download"></i>Unduh
                                    </a>
                                    <form action="{{ route('dokumen.destroy', $itemDokumen) }}" method="POST"
                                        onsubmit="return confirm('Hapus dokumen ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="fa-solid fa-trash"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-secondary small">File belum tersedia</span>
                            @endif
                        </div>
                    @empty
                        @if (!$keluarga?->dokumen_kk)
                            <div class="sik-empty-state py-4">
                                <div class="sik-empty-icon">
                                    <i class="bi bi-file-earmark-x"></i>
                                </div>
                                <p class="mb-0 fw-medium">Belum ada data dokumen.</p>
                            </div>
                        @endif
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
