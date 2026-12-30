@extends('layouts.app')

@section('title', $pengumuman->judul . ' - SIK RT 04/11')
@section('page-heading', 'Detail Pengumuman')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <a href="{{ route('warga.pengumuman.index') }}" class="sik-back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Pengumuman</span>
        </a>
    </div>

    <article class="card overflow-hidden">
        <div style="height: 5px; background: linear-gradient(90deg, #1d4ed8, #3b82f6);"></div>
        <div class="card-body p-4 p-md-5">
            <div class="mb-3">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2">
                    <i class="bi bi-clock me-1"></i>{{ $pengumuman->published_at?->format('d M Y') ?? $pengumuman->created_at?->format('d M Y') }}
                </span>
            </div>
            <h1 class="h2 fw-bold text-dark mb-4">{{ $pengumuman->judul }}</h1>
            <div class="text-secondary" style="white-space: pre-line; line-height: 1.75;">{{ $pengumuman->isi }}</div>
        </div>
    </article>
</div>
@endsection
