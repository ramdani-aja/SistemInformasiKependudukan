
@extends('layouts.app')

@section('title', 'Data Warga - SIK RT 04/11')
@section('page-heading', 'Data Warga')

@section('content')
<div class="min-vh-100 bg-light">
    <div class="container-fluid px-3 px-md-4 py-4">

        {{-- JUDUL --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold mb-1">Data Warga RT 04/11</h5>
                <p class="text-secondary small mb-0">
                    Kelola semua data penduduk tetap dan sementara
                </p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        {{-- PENCARIAN DAN FILTER --}}
        <div class="card border-0 shadow-sm rounded-3 mb-3">
            <div class="card-body p-3">
                <div class="row g-3 align-items-center">
                    <div class="col-12 col-lg">
                        <form action="{{ route('data-warga') }}" method="GET"
                            class="d-flex align-items-center gap-2">

                            @if(request('komplek'))
                                <input type="hidden" name="komplek"
                                    value="{{ request('komplek') }}">
                            @endif

                            <div class="input-group flex-grow-1">
                                <span class="input-group-text bg-white">
                                    <i class="fa-solid fa-magnifying-glass text-secondary"></i>
                                </span>

                                <input type="text"
                                    name="cari"
                                    class="form-control"
                                    placeholder="Cari nama atau NIK warga..."
                                    value="{{ request('cari') }}">
                            </div>

                            <button type="submit" class="btn btn-primary flex-shrink-0">
                                Cari
                            </button>

                            <a href="{{ route('data-warga', request('komplek') ? ['komplek' => request('komplek')] : []) }}"
                                class="btn btn-outline-secondary flex-shrink-0">
                                Reset
                            </a>

                        </form>
                    </div>
                    <div class="col-12 col-lg-auto">

                        <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('data-warga') }}"
                                class="btn {{ !request('komplek') ? 'btn-primary' : 'btn-outline-primary' }}">
                                Semua Komplek
                            </a>

                            @foreach (['E1', 'E2', 'E3'] as $kode)
                                <a href="{{ route('data-warga', array_filter([
                                    'komplek' => $kode,
                                    'cari' => request('cari')
                                ])) }}"
                                    class="btn {{ request('komplek') === $kode ? 'btn-primary' : 'btn-outline-primary' }}">
                                    {{ $kode }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- TABEL DATA WARGA --}}
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">

            <div class="card-header bg-white border-0 px-3 px-md-4 py-3">
                <h6 class="fw-bold mb-1">Daftar Warga</h6>
                <small class="text-secondary">
                    Data penduduk komplek E1, E2, dan E3
                </small>
            </div>
            <div class="d-flex flex-wrap justify-content-start justify-content-md-end gap-2 px-3 px-md-4 pt-3">
                <a href="{{ route('data-warga.excel') }}" class="btn btn-outline-success">
                    <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
                </a>
                <a href="{{ route('data-warga.pdf') }}" class="btn btn-outline-danger" target="_blank">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </a>
                <a href="{{ route('tambah-data-warga') }}" class="btn btn-success">
                    <i class="fa-solid fa-plus me-1"></i>
                    Tambah Data
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 warga-table">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No.</th>
                            <th>Nama Warga</th>
                            <th>NIK</th>
                            <th>Hubungan</th>
                            <th>Komplek</th>
                            <th>Rumah</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($warga as $index => $item)
                            <tr>
                                <td class="ps-4 text-secondary">
                                    {{ $warga->firstItem() + $index }}
                                </td>

                                <td class="fw-semibold text-nowrap">
                                    {{ $item->nama }}
                                </td>

                                <td class="text-secondary small">
                                    {{ $item->nik }}
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border fw-normal">
                                        {{ $item->hubungan_keluarga ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-primary-subtle text-primary">
                                        {{ $item->keluarga?->rumah?->komplek?->nama_komplek ?? '-' }}
                                    </span>
                                </td>

                                <td class="text-nowrap">
                                    {{ $item->keluarga?->rumah?->nomor_rumah ?? '-' }}
                                </td>

                                <td class="text-center pe-4">
                                    <div class="d-flex justify-content-center gap-2">

                                        {{-- Tombol Detail --}}
                                        <button type="button"
                                            class="btn btn-light border btn-sm"
                                            title="Lihat detail"
                                            data-bs-toggle="modal"
                                            data-bs-target="#detailWarga{{ $item->id }}">
                                            <i class="fa-solid fa-eye text-primary"></i>
                                        </button>

                                        <a href="{{ route('data-warga.edit', $item->id) }}"
                                            class="btn btn-warning btn-sm text-dark"
                                            title="Edit identitas warga"
                                            aria-label="Edit identitas {{ $item->nama }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        {{-- Tombol Hapus --}}
                                        <button type="button"
                                            class="btn btn-danger btn-sm text-white"
                                            title="Hapus warga"
                                            data-bs-toggle="modal"
                                            data-bs-target="#hapusWarga{{ $item->id }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-4">
                                    <i class="fa-solid fa-users mb-2 d-block fs-4"></i>
                                    Belum ada data warga yang sesuai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- JUMLAH DATA --}}
            <div class="card-footer bg-white border-top px-3 px-md-4 py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                    <small class="text-secondary">
                        Menampilkan {{ $warga->firstItem() ?? 0 }}–{{ $warga->lastItem() ?? 0 }}
                        dari {{ $warga->total() }} data warga
                    </small>
                    {{ $warga->links('pagination::bootstrap-5') }}
                </div>
            </div>

        </div>

        {{-- MODAL DETAIL DAN HAPUS --}}
        @foreach ($warga as $item)

            {{-- MODAL DETAIL WARGA --}}
            <div class="modal fade"
                id="detailWarga{{ $item->id }}" tabindex="-1" aria-labelledby="judulDetail{{ $item->id }}" aria-hidden="true">

                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title" id="judulDetail{{ $item->id }}">
                                Detail Warga
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <h6 class="fw-bold mb-3">Identitas Warga</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th>Nama Lengkap</th>
                                            <td>{{ $item->nama }}</td>
                                        </tr>
                                        <tr>
                                            <th>NIK</th>
                                            <td>{{ $item->nik }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tempat Lahir</th>
                                            <td>{{ $item->tempat_lahir ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal Lahir</th>
                                            <td>{{ $item->tanggal_lahir?->format('d-m-Y') ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Jenis Kelamin</th>
                                            <td>{{ $item->jenis_kelamin ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Agama</th>
                                            <td>{{ $item->agama ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>No. HP</th>
                                            <td>{{ $item->no_hp ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Status Pernikahan</th>
                                            <td>{{ $item->status_nikah ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Hubungan Keluarga</th>
                                            <td>{{ $item->hubungan_keluarga ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Asal Warga</th>
                                            <td>{{ $item->asal_warga ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Asal Daerah</th>
                                            <td>{{ $item->asal_daerah ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tahun Mulai Tinggal</th>
                                            <td>{{ $item->tahun_mulai_tinggal ?? '-' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="fw-bold mt-4 mb-3">
                                Informasi Rumah dan Keluarga
                            </h6>

                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th>Nomor KK</th>
                                            <td>{{ $item->keluarga?->no_kk ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Nama Kepala KK</th>
                                            <td>{{ $item->keluarga?->nama_kk ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Komplek</th>
                                            <td>{{ $item->keluarga?->rumah?->komplek?->nama_komplek ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Nomor Rumah</th>
                                            <td>{{ $item->keluarga?->rumah?->nomor_rumah ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Alamat</th>
                                            <td>{{ $item->alamat ?? $item->keluarga?->rumah?->alamat ?? '-' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <h6 class="fw-bold mt-4 mb-3">Dokumen</h6>
                            @php
                                $dokumenKeluarga = $item->keluarga?->dokumen ?? collect();
                                $dokumenWarga = $item->dokumen
                                    ->merge($dokumenKeluarga)
                                    ->unique('id');
                            @endphp

                            @forelse ($dokumenWarga as $dokumen)
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border rounded p-3 mb-2">
                                    <div>
                                        <i class="fa-solid fa-file-lines text-primary me-2"></i>
                                        <strong>{{ $dokumen->jenis_dokumen }}</strong>
                                        <div class="small text-secondary">
                                            {{ $dokumen->nama_file ?? 'Dokumen warga' }}
                                        </div>
                                    </div>

                                    @if ($dokumen->file_path)
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('dokumen.download', $dokumen) }}"
                                                class="btn btn-outline-primary btn-sm">
                                                <i class="fa-solid fa-download me-1"></i>
                                                Unduh Dokumen
                                            </a>
                                            <form action="{{ route('dokumen.destroy', $dokumen) }}"
                                                method="POST"
                                                onsubmit="return confirm('Hapus dokumen ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="fa-solid fa-trash me-1"></i>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-secondary small">
                                            File belum tersedia
                                        </span>
                                    @endif
                                </div>
                            @empty
                                <p class="text-secondary mb-0">
                                    Belum ada dokumen yang diunggah.
                                </p>
                            @endforelse

                        </div>

                        <div class="modal-footer">
                            <a href="{{ route('data-warga.edit', $item->id) }}"
                                class="btn btn-primary">
                                <i class="fa-solid fa-pen-to-square me-1"></i>Edit Identitas
                            </a>
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">
                                Tutup
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            {{-- MODAL KONFIRMASI HAPUS --}}
            <div class="modal fade"
                id="hapusWarga{{ $item->id }}"
                tabindex="-1"
                aria-labelledby="judulHapus{{ $item->id }}"
                aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title" id="judulHapus{{ $item->id }}">
                                Konfirmasi Hapus
                            </h5>

                            <button type="button" class="btn-close"
                                data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>

                        <div class="modal-body">
                            Apakah kamu yakin ingin menghapus data warga
                            <strong>{{ $item->nama }}</strong>?

                            <p class="text-danger small mt-2 mb-0">
                                Data yang dihapus tidak dapat dipulihkan.
                            </p>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">
                                Batal
                            </button>

                            <form action="{{ route('data-warga.destroy', $item->id) }}"
                                method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">
                                    <i class="fa-solid fa-trash me-1"></i>
                                    Ya, Hapus
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

        @endforeach

    </div>
</div>
@endsection
