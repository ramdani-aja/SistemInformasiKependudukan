@extends('layouts.app')

@section('title', 'Profil Saya - SIK RT 04/11')
@section('page-heading', 'Profil Saya')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Profil dan Data Keluarga</h4>
            <p class="text-secondary mb-0">
                Informasi pribadi dan keluarga yang terhubung dengan akun Anda.
            </p>
        </div>

        <a href="{{ route('warga.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
        </a>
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

        <div class="row g-4">
            <div class="col-12 col-xl-6">
                <section class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Data Pribadi Anda</h5>

                        <dl class="row mb-0">
                            <dt class="col-sm-5">Nama lengkap</dt>
                            <dd class="col-sm-7">{{ $warga->nama ?: 'Belum ada data' }}</dd>

                            <dt class="col-sm-5">NIK</dt>
                            <dd class="col-sm-7">{{ $warga->nik ?: 'Belum ada data' }}</dd>

                            <dt class="col-sm-5">Jenis kelamin</dt>
                            <dd class="col-sm-7">{{ $warga->jenis_kelamin ?: 'Belum ada data' }}</dd>

                            <dt class="col-sm-5">Tempat lahir</dt>
                            <dd class="col-sm-7">{{ $warga->tempat_lahir ?: 'Belum ada data' }}</dd>

                            <dt class="col-sm-5">Tanggal lahir</dt>
                            <dd class="col-sm-7">
                                @if ($warga->tanggal_lahir)
                                    {{ $warga->tanggal_lahir->format('d-m-Y') }}
                                @else
                                    Belum ada data
                                @endif
                            </dd>

                            <dt class="col-sm-5">Agama</dt>
                            <dd class="col-sm-7">{{ $warga->agama ?: 'Belum ada data' }}</dd>

                            <dt class="col-sm-5">Nomor HP</dt>
                            <dd class="col-sm-7">{{ $warga->no_hp ?: 'Belum ada data' }}</dd>

                            <dt class="col-sm-5">Alamat</dt>
                            <dd class="col-sm-7">{{ $warga->alamat ?: 'Belum ada data' }}</dd>

                            <dt class="col-sm-5">Status pernikahan</dt>
                            <dd class="col-sm-7">{{ $warga->status_nikah ?: 'Belum ada data' }}</dd>

                            <dt class="col-sm-5">Hubungan keluarga</dt>
                            <dd class="col-sm-7">{{ $warga->hubungan_keluarga ?: 'Belum ada data' }}</dd>

                            <dt class="col-sm-5">Asal warga</dt>
                            <dd class="col-sm-7">{{ $warga->asal_warga ?: 'Belum ada data' }}</dd>

                            <dt class="col-sm-5">Asal daerah</dt>
                            <dd class="col-sm-7">{{ $warga->asal_daerah ?: 'Belum ada data' }}</dd>

                            <dt class="col-sm-5">Tahun mulai tinggal</dt>
                            <dd class="col-sm-7">{{ $warga->tahun_mulai_tinggal ?: 'Belum ada data' }}</dd>
                        </dl>
                    </div>
                </section>
            </div>

            <div class="col-12 col-xl-6">
                <section class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Data Keluarga</h5>

                        <dl class="row mb-3">
                            <dt class="col-sm-5">Nomor KK</dt>
                            <dd class="col-sm-7">{{ $keluarga->no_kk ?? 'Belum ada data' }}</dd>

                            <dt class="col-sm-5">Kepala keluarga</dt>
                            <dd class="col-sm-7">{{ $keluarga->nama_kk ?? 'Belum ada data' }}</dd>
                        </dl>

                        <h6 class="fw-semibold">Anggota keluarga lainnya</h6>
                        @if ($anggotaLain->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Nama</th>
                                            <th>Hubungan</th>
                                            <th>Jenis Kelamin</th>
                                            <th>Tempat / Tanggal Lahir</th>
                                            <th>Agama</th>
                                            <th>Status Perkawinan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($anggotaLain as $anggota)
                                            <tr>
                                                <td>{{ $anggota->nama ?: 'Belum ada data' }}</td>
                                                <td>{{ $anggota->hubungan_keluarga ?: 'Belum ada data' }}</td>
                                                <td>{{ $anggota->jenis_kelamin ?: 'Belum ada data' }}</td>
                                                <td>
                                                    {{ $anggota->tempat_lahir ?: 'Belum ada data' }}
                                                    /
                                                    @if ($anggota->tanggal_lahir)
                                                        {{ $anggota->tanggal_lahir->format('d-m-Y') }}
                                                    @else
                                                        Belum ada data
                                                    @endif
                                                </td>
                                                <td>{{ $anggota->agama ?: 'Belum ada data' }}</td>
                                                <td>{{ $anggota->status_nikah ?: 'Belum ada data' }}</td>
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

                <section class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Tempat Tinggal</h5>

                        <dl class="row mb-0">
                            <dt class="col-sm-5">Komplek</dt>
                            <dd class="col-sm-7">
                                {{ $komplek->nama_komplek ?? 'Belum ada data' }}
                            </dd>

                            <dt class="col-sm-5">Nomor rumah</dt>
                            <dd class="col-sm-7">
                                {{ $rumah->nomor_rumah ?? 'Belum ada data' }}
                            </dd>

                            <dt class="col-sm-5">Alamat rumah</dt>
                            <dd class="col-sm-7">
                                {{ $rumah->alamat ?? 'Belum ada data' }}
                            </dd>
                        </dl>
                    </div>
                </section>
            </div>
        </div>
    @else
        <div class="alert alert-warning">
            Data kependudukan belum terhubung dengan akun Anda. Hubungi Admin RT.
        </div>
    @endif
</div>
@endsection
