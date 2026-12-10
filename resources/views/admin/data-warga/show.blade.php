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
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Warga</h4>
            <p class="text-secondary mb-0">Informasi lengkap berdasarkan data yang tersimpan.</p>
        </div>
        <a href="{{ route('data-warga') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Data Warga
        </a>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-6">
            <section class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-header bg-white border-0 px-4 pt-4">
                    <h5 class="fw-bold mb-0">Data Pribadi</h5>
                </div>
                <div class="card-body px-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Nama lengkap</dt><dd class="col-sm-7">{{ $nilai($warga->nama) }}</dd>
                        <dt class="col-sm-5">NIK</dt><dd class="col-sm-7">{{ $nilai($warga->nik) }}</dd>
                        <dt class="col-sm-5">Jenis kelamin</dt><dd class="col-sm-7">{{ $nilai($warga->jenis_kelamin) }}</dd>
                        <dt class="col-sm-5">Tempat lahir</dt><dd class="col-sm-7">{{ $nilai($warga->tempat_lahir) }}</dd>
                        <dt class="col-sm-5">Tanggal lahir</dt>
                        <dd class="col-sm-7">{{ $warga->tanggal_lahir?->format('d-m-Y') ?? 'Belum ada data' }}</dd>
                        <dt class="col-sm-5">Agama</dt><dd class="col-sm-7">{{ $nilai($warga->agama) }}</dd>
                        <dt class="col-sm-5">Nomor HP</dt><dd class="col-sm-7">{{ $nilai($warga->no_hp) }}</dd>
                        <dt class="col-sm-5">Alamat pada data warga</dt><dd class="col-sm-7">{{ $nilai($warga->alamat) }}</dd>
                        <dt class="col-sm-5">Status pernikahan</dt><dd class="col-sm-7">{{ $nilai($warga->status_nikah) }}</dd>
                        <dt class="col-sm-5">Hubungan keluarga</dt><dd class="col-sm-7">{{ $nilai($warga->hubungan_keluarga) }}</dd>
                        <dt class="col-sm-5">Asal warga</dt><dd class="col-sm-7">{{ $nilai($warga->asal_warga) }}</dd>
                        <dt class="col-sm-5">Asal daerah</dt><dd class="col-sm-7">{{ $nilai($warga->asal_daerah) }}</dd>
                        <dt class="col-sm-5">Tahun mulai tinggal</dt><dd class="col-sm-7">{{ $nilai($warga->tahun_mulai_tinggal) }}</dd>
                        <dt class="col-sm-5">Data dibuat</dt>
                        <dd class="col-sm-7">{{ $warga->created_at?->format('d-m-Y H:i') ?? 'Belum ada data' }}</dd>
                        <dt class="col-sm-5">Terakhir diperbarui</dt>
                        <dd class="col-sm-7">{{ $warga->updated_at?->format('d-m-Y H:i') ?? 'Belum ada data' }}</dd>
                    </dl>
                </div>
            </section>
        </div>

        <div class="col-12 col-xl-6">
            <section class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-0 px-4 pt-4">
                    <h5 class="fw-bold mb-0">Data Keluarga</h5>
                </div>
                <div class="card-body px-4">
                    <dl class="row mb-3">
                        <dt class="col-sm-5">Nomor KK</dt><dd class="col-sm-7">{{ $nilai($keluarga?->no_kk) }}</dd>
                        <dt class="col-sm-5">Nama kepala keluarga</dt><dd class="col-sm-7">{{ $nilai($keluarga?->nama_kk) }}</dd>
                    </dl>
                    <h6 class="fw-semibold">Anggota keluarga</h6>
                    @if ($anggotaKeluarga->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-sm table-striped align-middle mb-0">
                                <thead><tr><th>Nama</th><th>NIK</th><th>Hubungan</th><th>Tanggal lahir</th></tr></thead>
                                <tbody>
                                    @foreach ($anggotaKeluarga as $anggota)
                                        <tr>
                                            <td>{{ $nilai($anggota->nama) }}</td>
                                            <td>{{ $nilai($anggota->nik) }}</td>
                                            <td>{{ $nilai($anggota->hubungan_keluarga) }}</td>
                                            <td>{{ $anggota->tanggal_lahir?->format('d-m-Y') ?? 'Belum ada data' }}</td>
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

            <section class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-0 px-4 pt-4">
                    <h5 class="fw-bold mb-0">Data Rumah dan Komplek</h5>
                </div>
                <div class="card-body px-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Komplek</dt>
                        <dd class="col-sm-7">{{ $nilai($keluarga?->rumah?->komplek?->nama_komplek) }}</dd>
                        <dt class="col-sm-5">Nomor rumah</dt>
                        <dd class="col-sm-7">{{ $nilai($keluarga?->rumah?->nomor_rumah) }}</dd>
                        <dt class="col-sm-5">Alamat rumah</dt>
                        <dd class="col-sm-7">{{ $nilai($keluarga?->rumah?->alamat) }}</dd>
                        <dt class="col-sm-5">Latitude</dt>
                        <dd class="col-sm-7">{{ $nilai($keluarga?->rumah?->latitude) }}</dd>
                        <dt class="col-sm-5">Longitude</dt>
                        <dd class="col-sm-7">{{ $nilai($keluarga?->rumah?->longitude) }}</dd>
                    </dl>
                </div>
            </section>
        </div>

        <div class="col-12">
            <section class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-0 px-4 pt-4">
                    <h5 class="fw-bold mb-0">Dokumen Keluarga</h5>
                    <small class="text-secondary">Dokumen warga ini dan dokumen yang dimiliki bersama keluarga.</small>
                </div>
                <div class="card-body px-4">
                    @if ($keluarga?->dokumen_kk)
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border rounded p-3 mb-2">
                            <div>
                                <strong>Kartu Keluarga</strong>
                                <div class="small text-secondary">{{ basename($keluarga->dokumen_kk) }}</div>
                            </div>
                            <a href="{{ route('dokumen.keluarga.download', $keluarga) }}"
                                class="btn btn-outline-primary btn-sm">
                                <i class="fa-solid fa-download me-1"></i>Unduh
                            </a>
                        </div>
                    @endif
                    @forelse ($dokumen as $itemDokumen)
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border rounded p-3 mb-2">
                            <div>
                                <strong>{{ $nilai($itemDokumen->jenis_dokumen) }}</strong>
                                <div class="small text-secondary">{{ $nilai($itemDokumen->nama_file) }}</div>
                            </div>
                            @if ($itemDokumen->file_path)
                                <div class="d-flex gap-2">
                                    <a href="{{ route('dokumen.download', $itemDokumen) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fa-solid fa-download me-1"></i>Unduh
                                    </a>
                                    <form action="{{ route('dokumen.destroy', $itemDokumen) }}" method="POST"
                                        onsubmit="return confirm('Hapus dokumen ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="fa-solid fa-trash me-1"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-secondary small">File belum tersedia</span>
                            @endif
                        </div>
                    @empty
                        <p class="text-secondary mb-0">Belum ada data dokumen.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
