@extends('layouts.app')

@section('title', $kegiatan->nama . ' - SIK RT 04/11')
@section('page-heading', 'Detail Kegiatan')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <a href="{{ route('warga.kegiatan.index') }}" class="sik-back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Kegiatan</span>
        </a>
    </div>

    <article class="card overflow-hidden">
        @if ($kegiatan->foto)
            <img src="{{ route('kegiatan.photo', $kegiatan) }}" class="card-img-top"
                alt="Foto {{ $kegiatan->nama }}" style="max-height: 460px; object-fit: cover;">
        @endif
        <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="badge rounded-pill px-3 py-2 {{ $kegiatan->tanggal->toDateString() >= $today ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border' }}">
                    {{ $kegiatan->tanggal->toDateString() >= $today ? 'Akan datang' : 'Sudah berlangsung' }}
                </span>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                    <i class="bi bi-calendar3 me-1"></i>{{ $kegiatan->tanggal->format('d M Y') }}
                </span>
                <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                    <i class="bi bi-geo-alt me-1 text-primary"></i>{{ $kegiatan->lokasi }}
                </span>
            </div>
            <h1 class="h2 fw-bold text-dark mb-4">{{ $kegiatan->nama }}</h1>
            <div class="text-secondary" style="white-space: pre-line; line-height: 1.75;">{{ $kegiatan->deskripsi }}</div>
        </div>
    </article>
</div>
@endsection
