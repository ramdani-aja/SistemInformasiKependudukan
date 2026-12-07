@extends('layouts.app')

@section('title', $kegiatan->nama . ' - SIK RT 04/11')
@section('page-heading', 'Detail Kegiatan')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <a href="{{ route('warga.kegiatan.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Kegiatan
        </a>
    </div>

    <article class="card border-0 shadow-sm rounded-4 overflow-hidden">
        @if ($kegiatan->foto)
            <img src="{{ route('kegiatan.photo', $kegiatan) }}" class="card-img-top"
                alt="Foto {{ $kegiatan->nama }}" style="max-height: 460px; object-fit: cover;">
        @endif
        <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="badge {{ $kegiatan->tanggal->toDateString() >= $today ? 'text-bg-success' : 'text-bg-secondary' }}">
                    {{ $kegiatan->tanggal->toDateString() >= $today ? 'Akan datang' : 'Sudah berlangsung' }}
                </span>
                <span class="text-secondary">{{ $kegiatan->tanggal->format('d M Y') }}</span>
                <span class="text-secondary">·</span>
                <span class="text-secondary">{{ $kegiatan->lokasi }}</span>
            </div>
            <h1 class="h2 fw-bold text-dark mb-4">{{ $kegiatan->nama }}</h1>
            <div class="text-secondary" style="white-space: pre-line;">{{ $kegiatan->deskripsi }}</div>
        </div>
    </article>
</div>
@endsection
