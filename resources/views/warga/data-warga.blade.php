@extends('layouts.app')

@section('title', 'Data Warga - SIK RT 04/11')
@section('page-heading', 'Data Warga')

@section('content')
<div class="container-fluid p-4">
    <div class="sik-page-header">
        <div>
            <span class="sik-eyebrow">
                <i class="bi bi-people-fill"></i>Direktori Warga
            </span>
            <h2 class="sik-page-title">Data Warga RT 04/11</h2>
            <p class="sik-page-subtitle">Lihat informasi umum warga di komplek E1, E2, dan E3.</p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-lg">
                    <form action="{{ route('warga.data-warga') }}" method="GET" class="d-flex flex-wrap flex-sm-nowrap gap-2">
                        @if (request('komplek'))
                            <input type="hidden" name="komplek" value="{{ request('komplek') }}">
                        @endif
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search text-secondary"></i>
                            </span>
                            <input type="search" name="cari" class="form-control border-start-0 ps-1"
                                placeholder="Cari nama warga..." value="{{ request('cari') }}">
                        </div>
                        <button type="submit" class="btn btn-primary px-4">Cari</button>
                        <a href="{{ route('warga.data-warga', request('komplek') ? ['komplek' => request('komplek')] : []) }}"
                            class="btn btn-outline-secondary">Reset</a>
                    </form>
                </div>
                <div class="col-12 col-lg-auto">
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('warga.data-warga') }}"
                            class="btn {{ !request('komplek') ? 'btn-primary' : 'btn-outline-primary' }}">
                            Semua Komplek
                        </a>
                        @foreach (['E1', 'E2', 'E3'] as $kode)
                            <a href="{{ route('warga.data-warga', array_filter([
                                'komplek' => $kode,
                                'cari' => request('cari'),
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

    <div class="card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No.</th>
                        <th>Nama Warga</th>
                        <th>Jenis Kelamin</th>
                        <th>Komplek</th>
                        <th class="text-center pe-4">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($warga as $index => $item)
                        <tr>
                            <td class="ps-4 text-secondary">{{ $warga->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="sik-avatar-initial" style="width: 34px; height: 34px; flex-basis: 34px; font-size: .8rem;">
                                        {{ strtoupper(substr($item->nama, 0, 1)) }}
                                    </span>
                                    <span class="fw-semibold text-dark">{{ $item->nama }}</span>
                                </div>
                            </td>
                            <td class="text-secondary">{{ $item->jenis_kelamin ?? 'Belum ada data' }}</td>
                            <td>
                                @php $namaKomplek = $item->keluarga?->rumah?->komplek?->nama_komplek; @endphp
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-1">
                                    {{ $namaKomplek ?? 'Belum ada data' }}
                                </span>
                            </td>
                            <td class="text-center pe-4">
                                <button type="button" class="btn btn-outline-primary btn-sm"
                                    data-bs-toggle="modal" data-bs-target="#detailWarga{{ $item->id }}">
                                    <i class="bi bi-eye"></i>Lihat Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="sik-empty-state">
                                    <div class="sik-empty-icon">
                                        <i class="bi bi-people"></i>
                                    </div>
                                    <p class="mb-0 fw-medium">Tidak ada data warga yang cocok.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2 py-3 px-4">
            <small class="text-secondary">
                Menampilkan {{ $warga->firstItem() ?? 0 }}–{{ $warga->lastItem() ?? 0 }}
                dari {{ $warga->total() }} warga
            </small>
            {{ $warga->links('pagination::bootstrap-5') }}
        </div>
    </div>

    @foreach ($warga as $item)
        <div class="modal fade" id="detailWarga{{ $item->id }}" tabindex="-1"
            aria-labelledby="judulDetail{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="judulDetail{{ $item->id }}">Detail Warga</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="text-center mb-3">
                            <span class="sik-avatar-initial mx-auto mb-2" style="width: 56px; height: 56px; font-size: 20px;">
                                {{ strtoupper(substr($item->nama, 0, 1)) }}
                            </span>
                            <h6 class="fw-bold mb-0">{{ $item->nama }}</h6>
                        </div>
                        <div class="sik-kv-list">
                            <div class="sik-kv-row">
                                <span class="sik-kv-label">Jenis Kelamin</span>
                                <span class="sik-kv-value">{{ $item->jenis_kelamin ?? 'Belum ada data' }}</span>
                            </div>
                            <div class="sik-kv-row">
                                <span class="sik-kv-label">Komplek</span>
                                <span class="sik-kv-value">{{ $item->keluarga?->rumah?->komplek?->nama_komplek ?? 'Belum ada data' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
