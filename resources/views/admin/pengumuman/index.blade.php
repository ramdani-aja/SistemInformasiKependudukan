@extends('layouts.app')

@section('title', 'Pengumuman - SIK RT 04/11')
@section('page-heading', 'Pengumuman')

@section('content')
<div class="container-fluid p-4">
    <div class="sik-page-header">
        <div>
            <span class="sik-eyebrow">
                <i class="bi bi-megaphone-fill"></i>Informasi Warga
            </span>
            <h2 class="sik-page-title">Pengumuman</h2>
            <p class="sik-page-subtitle">Pengumuman yang dipublikasikan akan tampil di halaman beranda dan dashboard warga.</p>
        </div>
        <a href="{{ route('admin.pengumuman.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>Tambah Pengumuman
        </a>
    </div>

    <div class="card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="px-4">Judul</th>
                        <th>Status</th>
                        <th>Pembuat</th>
                        <th>Diperbarui</th>
                        <th class="text-end px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengumuman as $item)
                        <tr>
                            <td class="px-4">
                                <div class="fw-bold text-dark">{{ $item->judul }}</div>
                                <div class="small text-secondary">{{ \Illuminate\Support\Str::limit($item->isi, 100) }}</div>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-2 py-1 {{ $item->status === 'published' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border' }}">
                                    {{ $item->status === 'published' ? 'Dipublikasikan' : 'Draft' }}
                                </span>
                            </td>
                            <td class="text-secondary">{{ $item->user?->name ?? 'Akun dihapus' }}</td>
                            <td class="text-secondary small">{{ $item->updated_at?->format('d M Y H:i') }}</td>
                            <td class="text-end px-4">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.pengumuman.edit', $item) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-pencil"></i>Edit
                                    </a>
                                    <form action="{{ route('admin.pengumuman.destroy', $item) }}" method="POST"
                                        onsubmit="return confirm('Hapus pengumuman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="sik-empty-state">
                                    <div class="sik-empty-icon">
                                        <i class="bi bi-megaphone"></i>
                                    </div>
                                    <p class="mb-0 fw-medium">Belum ada pengumuman yang dibuat.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $pengumuman->links() }}</div>
</div>
@endsection
