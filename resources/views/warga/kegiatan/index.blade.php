@extends('layouts.app')

@section('title', 'Semua Kegiatan - SIK RT 04/11')
@section('page-heading', 'Semua Kegiatan')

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
            <span class="sik-eyebrow bg-success-subtle text-success">
                <i class="bi bi-calendar-event-fill"></i>Agenda Lingkungan
            </span>
            <h1 class="sik-page-title">Semua Kegiatan</h1>
            <p class="sik-page-subtitle">Kegiatan mendatang ditampilkan lebih dahulu, diikuti riwayat kegiatan.</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse ($kegiatan as $item)
            <div class="col-12 col-md-6">
                <article class="card hover-card h-100 overflow-hidden">
                    @if ($item->foto)
                        <img src="{{ route('kegiatan.photo', $item) }}" class="card-img-top"
                            alt="Foto {{ $item->nama }}" style="height: 220px; object-fit: cover;">
                    @endif
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <span class="badge rounded-pill px-3 py-1 {{ $item->tanggal->toDateString() >= $today ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border' }}">
                                {{ $item->tanggal->toDateString() >= $today ? 'Akan datang' : 'Sudah berlangsung' }}
                            </span>
                            <small class="text-secondary">
                                <i class="bi bi-calendar3 me-1"></i>{{ $item->tanggal->format('d M Y') }}
                            </small>
                        </div>
                        <h2 class="h5 fw-bold text-dark mb-1">{{ $item->nama }}</h2>
                        <p class="small text-primary fw-semibold mb-2">
                            <i class="bi bi-geo-alt me-1"></i>{{ $item->lokasi }}
                        </p>
                        <p class="text-secondary small mb-3" style="white-space: pre-line;">{{ \Illuminate\Support\Str::limit($item->deskripsi, 220) }}</p>
                        <div class="mt-auto">
                            <a href="{{ route('warga.kegiatan.show', $item) }}" class="btn btn-outline-success btn-sm">
                                Lihat Detail <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="sik-empty-state py-5">
                        <div class="sik-empty-icon bg-success-subtle text-success">
                            <i class="bi bi-calendar-x"></i>
                        </div>
                        <p class="mb-0 fw-medium">Belum ada kegiatan yang dipublikasikan.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $kegiatan->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
