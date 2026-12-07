@extends('layouts.app')

@section('title', 'Semua Pengumuman - SIK RT 04/11')
@section('page-heading', 'Semua Pengumuman')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Semua Pengumuman</h1>
            <p class="text-secondary mb-0">Informasi yang telah dipublikasikan oleh Admin RT.</p>
        </div>
        <a href="{{ route('warga.dashboard') }}" class="btn btn-outline-secondary">Kembali ke Dashboard</a>
    </div>

    <div class="row g-3">
        @forelse ($pengumuman as $item)
            <div class="col-12">
                <article class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <small class="text-secondary d-block mb-2">
                            {{ $item->published_at?->format('d M Y') ?? $item->created_at?->format('d M Y') }}
                        </small>
                        <h2 class="h5 fw-bold mb-2">
                            <a href="{{ route('warga.pengumuman.show', $item) }}"
                                class="text-dark text-decoration-none">{{ $item->judul }}</a>
                        </h2>
                        <p class="text-secondary mb-3" style="white-space: pre-line;">{{ \Illuminate\Support\Str::limit($item->isi, 300) }}</p>
                        <a href="{{ route('warga.pengumuman.show', $item) }}" class="btn btn-outline-primary btn-sm">
                            Baca Selengkapnya
                        </a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body text-center text-secondary py-5">
                        Belum ada pengumuman yang dipublikasikan.
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $pengumuman->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
