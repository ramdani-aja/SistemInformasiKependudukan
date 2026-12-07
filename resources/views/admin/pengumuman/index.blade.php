@extends('layouts.app')

@section('title', 'Pengumuman - SIK RT 04/11')
@section('page-heading', 'Pengumuman')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Pengumuman</h1>
            <p class="text-secondary mb-0">Kelola dari dashboard Admin. Pengumuman yang dipublikasikan dapat dibaca warga di halaman beranda dan dashboard warga.</p>
        </div>
        <a href="{{ route('admin.pengumuman.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Pengumuman
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Pembuat</th>
                        <th>Diperbarui</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengumuman as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $item->judul }}</div>
                                <div class="small text-secondary">{{ \Illuminate\Support\Str::limit($item->isi, 100) }}</div>
                            </td>
                            <td>
                                <span class="badge {{ $item->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $item->status === 'published' ? 'Dipublikasikan' : 'Draft' }}
                                </span>
                            </td>
                            <td>{{ $item->user?->name ?? 'Akun dihapus' }}</td>
                            <td>{{ $item->updated_at?->format('d M Y H:i') }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.pengumuman.edit', $item) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                    <form action="{{ route('admin.pengumuman.destroy', $item) }}" method="POST"
                                        onsubmit="return confirm('Hapus pengumuman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">Belum ada pengumuman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $pengumuman->links() }}</div>
</div>
@endsection
