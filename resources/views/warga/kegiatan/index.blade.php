@extends('layouts.app')

@section('title', 'Semua Kegiatan - SIK RT 04/11')
@section('page-heading', 'Semua Kegiatan')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Semua Kegiatan</h1>
            <p class="text-secondary mb-0">Kegiatan mendatang ditampilkan lebih dahulu, diikuti riwayat kegiatan.</p>
        </div>
        <a href="{{ route('warga.dashboard') }}" class="btn btn-outline-secondary">Kembali ke Dashboard</a>
    </div>

    <div class="row g-3">
        @forelse ($kegiatan as $item)
            <div class="col-12 col-md-6">
                <article class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                    @if ($item->foto)
                        <img src="{{ route('kegiatan.photo', $item) }}" class="card-img-top"
                            alt="Foto {{ $item->nama }}" style="height: 220px; object-fit: cover;">
                    @endif
                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <span class="badge {{ $item->tanggal->toDateString() >= $today ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $item->tanggal->toDateString() >= $today ? 'Akan datang' : 'Sudah berlangsung' }}
                            </span>
                            <small class="text-secondary">{{ $item->tanggal->format('d M Y') }}</small>
                        </div>
                        <h2 class="h5 fw-bold text-dark">{{ $item->nama }}</h2>
                        <p class="small text-primary fw-semibold mb-2">{{ $item->lokasi }}</p>
                        <p class="text-secondary" style="white-space: pre-line;">{{ \Illuminate\Support\Str::limit($item->deskripsi, 220) }}</p>
                        <a href="{{ route('warga.kegiatan.show', $item) }}" class="btn btn-outline-success btn-sm">
                            Lihat Detail
                        </a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body text-center text-secondary py-5">
                        Belum ada kegiatan yang dipublikasikan.
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $kegiatan->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
