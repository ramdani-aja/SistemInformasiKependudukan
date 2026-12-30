@extends('layouts.app')

@section('title', 'Kegiatan - SIK RT 04/11')
@section('page-heading', 'Kegiatan Lingkungan')

@section('content')
<div class="container-fluid p-4">
    <div class="sik-page-header">
        <div>
            <span class="sik-eyebrow bg-success-subtle text-success">
                <i class="bi bi-calendar-event-fill"></i>Agenda Lingkungan
            </span>
            <h2 class="sik-page-title">Kegiatan Lingkungan</h2>
            <p class="sik-page-subtitle">Kegiatan yang dipublikasikan akan tampil di halaman beranda dan dashboard warga.</p>
        </div>
        <a href="{{ route('admin.kegiatan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>Tambah Kegiatan
        </a>
    </div>

    <div class="card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="px-4">Foto</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Pembuat</th>
                        <th class="text-end px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kegiatan as $item)
                        <tr>
                            <td class="px-4">
                                <img src="{{ route('kegiatan.photo', $item) }}" alt="Foto {{ $item->nama }}"
                                    width="80" height="52" class="rounded-3 object-fit-cover border shadow-sm">
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $item->nama }}</div>
                                <div class="small text-secondary">{{ \Illuminate\Support\Str::limit($item->deskripsi, 90) }}</div>
                            </td>
                            <td class="text-nowrap">
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $item->tanggal->format('d M Y') }}
                                </span>
                            </td>
                            <td class="text-secondary small">
                                <i class="bi bi-geo-alt text-primary me-1"></i>{{ $item->lokasi }}
                            </td>
                            <td>
                                <span class="badge rounded-pill px-2 py-1 {{ $item->status === 'published' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border' }}">
                                    {{ $item->status === 'published' ? 'Dipublikasikan' : 'Draft' }}
                                </span>
                            </td>
                            <td class="text-secondary">{{ $item->user?->name ?? 'Akun dihapus' }}</td>
                            <td class="text-end px-4">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.kegiatan.edit', $item) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-pencil"></i>Edit
                                    </a>
                                    <form action="{{ route('admin.kegiatan.destroy', $item) }}" method="POST"
                                        onsubmit="return confirm('Hapus kegiatan dan fotonya?')">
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
                            <td colspan="7">
                                <div class="sik-empty-state">
                                    <div class="sik-empty-icon bg-success-subtle text-success">
                                        <i class="bi bi-calendar-x"></i>
                                    </div>
                                    <p class="mb-0 fw-medium">Belum ada kegiatan yang dibuat.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $kegiatan->links() }}</div>
</div>
@endsection
