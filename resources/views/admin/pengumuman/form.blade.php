@extends('layouts.app')

@php
    $isEditing = $pengumuman->exists;
@endphp

@section('title', ($isEditing ? 'Edit' : 'Tambah') . ' Pengumuman - SIK RT 04/11')
@section('page-heading', $isEditing ? 'Edit Pengumuman' : 'Tambah Pengumuman')

@section('content')
<div class="container-fluid p-4">
    <div class="mb-3">
        <a href="{{ route('admin.pengumuman.index') }}" class="sik-back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Daftar Pengumuman</span>
        </a>
    </div>

    <div class="sik-page-header">
        <div>
            <span class="sik-eyebrow">
                <i class="bi bi-megaphone-fill"></i>Informasi Warga
            </span>
            <h2 class="sik-page-title">{{ $isEditing ? 'Edit Pengumuman' : 'Tambah Pengumuman' }}</h2>
            <p class="sik-page-subtitle">Draft tidak tampil kepada warga; pengumuman yang dipublikasikan tersedia di beranda dan dashboard warga.</p>
        </div>
    </div>

    <form action="{{ $isEditing ? route('admin.pengumuman.update', $pengumuman) : route('admin.pengumuman.store') }}"
        method="POST" class="card">
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <div class="card-body">
            <div class="mb-3">
                <label for="judul" class="form-label fw-semibold small">Judul</label>
                <input id="judul" name="judul" class="form-control" maxlength="150"
                    placeholder="Masukkan judul pengumuman..."
                    value="{{ old('judul', $pengumuman->judul) }}" required>
                @error('judul')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="isi" class="form-label fw-semibold small">Isi Pengumuman</label>
                <textarea id="isi" name="isi" rows="8" class="form-control"
                    placeholder="Tuliskan isi pengumuman secara lengkap..." required>{{ old('isi', $pengumuman->isi) }}</textarea>
                @error('isi')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="status" class="form-label fw-semibold small">Status Publikasi</label>
                <select id="status" name="status" class="form-select" required>
                    <option value="draft" @selected(old('status', $pengumuman->status ?? 'draft') === 'draft')>Draft</option>
                    <option value="published" @selected(old('status', $pengumuman->status ?? 'draft') === 'published')>Publikasikan</option>
                </select>
                @error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save"></i>{{ $isEditing ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
