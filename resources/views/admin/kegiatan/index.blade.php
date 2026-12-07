@extends('layouts.app')

@section('title', 'Kegiatan - SIK RT 04/11')
@section('page-heading', 'Kegiatan Lingkungan')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Kegiatan Lingkungan</h1>
            <p class="text-secondary mb-0">Kelola dari dashboard Admin. Kegiatan yang dipublikasikan dapat dibaca warga di halaman beranda dan dashboard warga.</p>
        </div>
        <a href="{{ route('admin.kegiatan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kegiatan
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
                        <th>Foto</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Pembuat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kegiatan as $item)
                        <tr>
                            <td>
                                <img src="{{ route('kegiatan.photo', $item) }}" alt="Foto {{ $item->nama }}"
                                    width="72" height="48" class="rounded object-fit-cover">
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $item->nama }}</div>
                                <div class="small text-secondary">{{ \Illuminate\Support\Str::limit($item->deskripsi, 90) }}</div>
                            </td>
                            <td>{{ $item->tanggal->format('d M Y') }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>
                                <span class="badge {{ $item->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $item->status === 'published' ? 'Dipublikasikan' : 'Draft' }}
                                </span>
                            </td>
                            <td>{{ $item->user?->name ?? 'Akun dihapus' }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.kegiatan.edit', $item) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                    <form action="{{ route('admin.kegiatan.destroy', $item) }}" method="POST"
                                        onsubmit="return confirm('Hapus kegiatan dan fotonya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Belum ada kegiatan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $kegiatan->links() }}</div>
</div>
@endsection
