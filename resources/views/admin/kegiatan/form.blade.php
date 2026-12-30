@extends('layouts.app')

@php
    $isEditing = $kegiatan->exists;
@endphp

@section('title', ($isEditing ? 'Edit' : 'Tambah') . ' Kegiatan - SIK RT 04/11')
@section('page-heading', $isEditing ? 'Edit Kegiatan' : 'Tambah Kegiatan')

@section('content')
<div class="container-fluid p-4">
    <div class="mb-3">
        <a href="{{ route('admin.kegiatan.index') }}" class="sik-back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Daftar Kegiatan</span>
        </a>
    </div>

    <div class="sik-page-header">
        <div>
            <span class="sik-eyebrow bg-success-subtle text-success">
                <i class="bi bi-calendar-event-fill"></i>Agenda Lingkungan
            </span>
            <h2 class="sik-page-title">{{ $isEditing ? 'Edit Kegiatan' : 'Tambah Kegiatan' }}</h2>
            <p class="sik-page-subtitle">Draft tidak tampil kepada warga; kegiatan yang dipublikasikan tersedia di halaman beranda dan dashboard warga.</p>
        </div>
    </div>

    <form action="{{ $isEditing ? route('admin.kegiatan.update', $kegiatan) : route('admin.kegiatan.store') }}"
        method="POST" enctype="multipart/form-data" class="card">
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <div class="card-body">
            <div class="mb-3">
                <label for="nama" class="form-label fw-semibold small">Nama Kegiatan</label>
                <input id="nama" name="nama" class="form-control" maxlength="150"
                    placeholder="Masukkan nama kegiatan..."
                    value="{{ old('nama', $kegiatan->nama) }}" required>
                @error('nama')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label fw-semibold small">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="6" class="form-control"
                    placeholder="Jelaskan detail kegiatan..." required>{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                @error('deskripsi')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6 mb-3">
                    <label for="tanggal" class="form-label fw-semibold small">Tanggal</label>
                    <input id="tanggal" name="tanggal" type="date" class="form-control"
                        value="{{ old('tanggal', $kegiatan->tanggal?->format('Y-m-d')) }}" required>
                    @error('tanggal')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="lokasi" class="form-label fw-semibold small">Lokasi</label>
                    <input id="lokasi" name="lokasi" class="form-control" maxlength="255"
                        placeholder="Contoh: Balai Warga RT 04"
                        value="{{ old('lokasi', $kegiatan->lokasi) }}" required>
                    @error('lokasi')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="foto" class="form-label fw-semibold small">Foto Kegiatan</label>
                @if ($isEditing)
                    <div class="mb-2">
                        <img src="{{ route('kegiatan.photo', $kegiatan) }}" alt="Foto {{ $kegiatan->nama }}"
                            width="200" class="rounded-3 border shadow-sm">
                    </div>
                @endif
                <input id="foto" name="foto" type="file" class="form-control"
                    accept="image/jpeg,image/png,image/webp" @required(!$isEditing)>
                <div class="form-text">JPG, PNG, atau WEBP, maksimal 5 MB. Kosongkan jika foto tidak diganti.</div>
                @error('foto')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="status" class="form-label fw-semibold small">Status Publikasi</label>
                <select id="status" name="status" class="form-select" required>
                    <option value="draft" @selected(old('status', $kegiatan->status ?? 'draft') === 'draft')>Draft</option>
                    <option value="published" @selected(old('status', $kegiatan->status ?? 'draft') === 'published')>Publikasikan</option>
                </select>
                @error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save"></i>{{ $isEditing ? 'Simpan Perubahan' : 'Simpan Kegiatan' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
