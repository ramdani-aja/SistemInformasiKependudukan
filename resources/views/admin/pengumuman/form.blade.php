@extends('layouts.app')

@php
    $isEditing = $pengumuman->exists;
@endphp

@section('title', ($isEditing ? 'Edit' : 'Tambah') . ' Pengumuman - SIK RT 04/11')
@section('page-heading', $isEditing ? 'Edit Pengumuman' : 'Tambah Pengumuman')

@section('content')
<div class="container-fluid p-4">
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">{{ $isEditing ? 'Edit Pengumuman' : 'Tambah Pengumuman' }}</h1>
        <p class="text-secondary mb-0">Kelola pengumuman dari dashboard Admin. Draft tidak tampil kepada warga; pengumuman yang dipublikasikan tersedia di halaman beranda dan dashboard warga.</p>
    </div>

    <form action="{{ $isEditing ? route('admin.pengumuman.update', $pengumuman) : route('admin.pengumuman.store') }}"
        method="POST" class="card border-0">
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <div class="card-body">
            <div class="mb-3">
                <label for="judul" class="form-label fw-semibold">Judul</label>
                <input id="judul" name="judul" class="form-control" maxlength="150"
                    value="{{ old('judul', $pengumuman->judul) }}" required>
                @error('judul')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="isi" class="form-label fw-semibold">Isi Pengumuman</label>
                <textarea id="isi" name="isi" rows="8" class="form-control" required>{{ old('isi', $pengumuman->isi) }}</textarea>
                @error('isi')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="status" class="form-label fw-semibold">Status</label>
                <select id="status" name="status" class="form-select" required>
                    <option value="draft" @selected(old('status', $pengumuman->status ?? 'draft') === 'draft')>Draft</option>
                    <option value="published" @selected(old('status', $pengumuman->status ?? 'draft') === 'published')>Publikasikan</option>
                </select>
                @error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ $isEditing ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}</button>
                <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </form>
</div>
@endsection
