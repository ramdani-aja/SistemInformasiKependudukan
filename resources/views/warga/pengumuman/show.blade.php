@extends('layouts.app')

@section('title', $pengumuman->judul . ' - SIK RT 04/11')
@section('page-heading', 'Detail Pengumuman')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <a href="{{ route('warga.pengumuman.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Pengumuman
        </a>
    </div>

    <article class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">
            <small class="text-secondary d-block mb-2">
                {{ $pengumuman->published_at?->format('d M Y') ?? $pengumuman->created_at?->format('d M Y') }}
            </small>
            <h1 class="h2 fw-bold text-dark mb-4">{{ $pengumuman->judul }}</h1>
            <div class="text-secondary" style="white-space: pre-line;">{{ $pengumuman->isi }}</div>
        </div>
    </article>
</div>
@endsection
