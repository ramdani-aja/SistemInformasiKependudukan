@extends('layouts.app')

@section('title', 'Data Warga - SIK RT 04/11')
@section('page-heading', 'Data Warga')

@section('content')
<div class="container-fluid p-4">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Data Warga RT 04/11</h4>
        <p class="text-secondary mb-0">Lihat informasi umum warga di komplek E1, E2, dan E3.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-3">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-lg">
                    <form action="{{ route('warga.data-warga') }}" method="GET" class="d-flex gap-2">
                        @if (request('komplek'))
                            <input type="hidden" name="komplek" value="{{ request('komplek') }}">
                        @endif
                        <input type="search" name="cari" class="form-control"
                            placeholder="Cari nama warga..." value="{{ request('cari') }}">
                        <button type="submit" class="btn btn-primary">Cari</button>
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

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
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
                            <td class="fw-semibold">{{ $item->nama }}</td>
                            <td>{{ $item->jenis_kelamin ?? 'Belum ada data' }}</td>
                            <td>{{ $item->keluarga?->rumah?->komplek?->nama_komplek ?? 'Belum ada data' }}</td>
                            <td class="text-center pe-4">
                                <button type="button" class="btn btn-outline-primary btn-sm"
                                    data-bs-toggle="modal" data-bs-target="#detailWarga{{ $item->id }}">
                                    <i class="bi bi-eye me-1"></i>Lihat Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">
                                Tidak ada data warga yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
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
                        <h5 class="modal-title" id="judulDetail{{ $item->id }}">Detail Warga</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-5">Nama</dt>
                            <dd class="col-sm-7">{{ $item->nama }}</dd>
                            <dt class="col-sm-5">Jenis Kelamin</dt>
                            <dd class="col-sm-7">{{ $item->jenis_kelamin ?? 'Belum ada data' }}</dd>
                            <dt class="col-sm-5">Komplek</dt>
                            <dd class="col-sm-7">{{ $item->keluarga?->rumah?->komplek?->nama_komplek ?? 'Belum ada data' }}</dd>
                        </dl>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
