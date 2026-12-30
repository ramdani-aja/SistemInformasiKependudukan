@extends('layouts.app')

@section('title', 'Semua Pengumuman - SIK RT 04/11')
@section('page-heading', 'Semua Pengumuman')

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
                <i class="bi bi-megaphone-fill"></i>Informasi RT
            </span>
            <h1 class="sik-page-title">Semua Pengumuman</h1>
            <p class="sik-page-subtitle">Informasi resmi yang telah dipublikasikan oleh Admin RT 04/11.</p>
        </div>
    </div>

    <div class="row g-3">
        @forelse ($pengumuman as $item)
            <div class="col-12">
                <article class="card hover-card">
                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1">
                                <i class="bi bi-clock me-1"></i>{{ $item->published_at?->format('d M Y') ?? $item->created_at?->format('d M Y') }}
                            </span>
                        </div>
                        <h2 class="h5 fw-bold mb-2">
                            <a href="{{ route('warga.pengumuman.show', $item) }}"
                                class="text-dark text-decoration-none">{{ $item->judul }}</a>
                        </h2>
                        <p class="text-secondary mb-3" style="white-space: pre-line;">{{ \Illuminate\Support\Str::limit($item->isi, 300) }}</p>
                        <a href="{{ route('warga.pengumuman.show', $item) }}" class="btn btn-outline-primary btn-sm">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="sik-empty-state py-5">
                        <div class="sik-empty-icon">
                            <i class="bi bi-megaphone"></i>
                        </div>
                        <p class="mb-0 fw-medium">Belum ada pengumuman yang dipublikasikan.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $pengumuman->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
