@extends('layouts.app')

@section('title', 'Verifikasi Akun Warga - SIK RT 04/11')
@section('page-heading', 'Verifikasi Akun Warga')

@section('content')
<div class="container-fluid p-4">
    <div class="sik-page-header">
        <div>
            <span class="sik-eyebrow">
                <i class="bi bi-person-check-fill"></i>Manajemen Akun
            </span>
            <h2 class="sik-page-title">Verifikasi Akun Warga</h2>
            <p class="sik-page-subtitle">Kelola dan verifikasi permintaan pendaftaran akun warga RT 04/11.</p>
        </div>
        <a href="{{ route('admin') }}" class="sik-back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Pengaturan</span>
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card sik-stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="sik-icon-box bg-primary-subtle text-primary">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-medium">Total Pendaftar</div>
                        <div class="h4 fw-bold mb-0">{{ $totalPendaftar }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card sik-stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="sik-icon-box bg-warning-subtle text-warning">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-medium">Menunggu Verifikasi</div>
                        <div class="h4 fw-bold mb-0">{{ $menungguVerifikasi }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card sik-stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="sik-icon-box bg-success-subtle text-success">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-medium">Akun Disetujui</div>
                        <div class="h4 fw-bold mb-0">{{ $akunDisetujui }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card sik-stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="sik-icon-box bg-danger-subtle text-danger">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-medium">Akun Ditolak</div>
                        <div class="h4 fw-bold mb-0">{{ $akunDitolak }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Search and Filter Bar --}}
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.users') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-secondary"></i></span>
                        <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control border-start-0 ps-1" placeholder="Cari nama, email, NIK, atau No. KK...">
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected(($status ?? '') === 'pending')>Menunggu Verifikasi (Pending)</option>
                        <option value="active" @selected(($status ?? '') === 'active')>Disetujui (Active)</option>
                        <option value="rejected" @selected(($status ?? '') === 'rejected')>Ditolak (Rejected)</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i>Filter</button>
                    @if($search || $status)
                        <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Verification Table --}}
    <div class="card overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="px-4">No</th>
                            <th>Nama Warga</th>
                            <th>Email</th>
                            <th>NIK Kepala Keluarga</th>
                            <th>Komplek</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th class="text-end px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $user)
                            @php
                                $rawNoKk = $user->keluarga?->no_kk ?? '';
                                $maskedNoKk = $rawNoKk ? substr($rawNoKk, 0, 4) . '********' . substr($rawNoKk, -4) : '-';
                                $rawNik = $user->warga?->nik ?? '';
                                $maskedNik = $rawNik ? substr($rawNik, 0, 4) . '********' . substr($rawNik, -4) : '-';
                                $komplek = $user->keluarga?->rumah?->komplek?->nama_komplek ?? '-';
                            @endphp
                            <tr>
                                <td class="px-4 text-secondary">{{ $users->firstItem() + $index }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="sik-avatar-initial" style="width: 34px; height: 34px; flex-basis: 34px; font-size: .8rem;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </span>
                                        <span class="fw-bold text-dark">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="text-secondary">{{ $user->email }}</td>
                                <td class="font-monospace text-secondary">{{ $maskedNik }}</td>
                                <td><span class="badge bg-light text-dark border px-2 py-1">{{ $komplek }}</span></td>
                                <td class="text-secondary small">{{ $user->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    @if($user->status === 'active')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill">Disetujui</span>
                                    @elseif($user->status === 'pending')
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 rounded-pill">Pending</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill">Ditolak</span>
                                    @endif
                                </td>
                                <td class="text-end px-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal{{ $user->id }}" title="Detail" aria-label="Detail {{ $user->name }}">
                                            <i class="bi bi-eye"></i>
                                        </button>

                                        @if($user->role !== 'admin')
                                            @if($user->status === 'pending')
                                                <form action="{{ route('admin.users.approve', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui akun warga {{ $user->name }}?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm" title="Setujui Akun">
                                                        <i class="bi bi-check-lg"></i>Setujui
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.users.reject', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tolak akun warga {{ $user->name }}?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Tolak Akun">
                                                        <i class="bi bi-x-lg"></i>Tolak
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <span class="badge bg-primary-subtle text-primary border px-2 py-1 align-self-center">Admin</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            {{-- Detail Modal --}}
                            <div class="modal fade" id="detailModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold">Detail Pendaftaran Warga</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="text-center mb-4">
                                                <div class="sik-avatar-initial mx-auto mb-3" style="width: 60px; height: 60px; font-size: 22px;">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                                                <p class="text-secondary small mb-0">{{ $user->email }}</p>
                                            </div>

                                            <div class="sik-kv-list">
                                                <div class="sik-kv-row">
                                                    <span class="sik-kv-label">NIK Kepala Keluarga (Masked)</span>
                                                    <span class="sik-kv-value font-monospace">{{ $maskedNik }}</span>
                                                </div>
                                                <div class="sik-kv-row">
                                                    <span class="sik-kv-label">No. KK (Masked)</span>
                                                    <span class="sik-kv-value font-monospace">{{ $maskedNoKk }}</span>
                                                </div>
                                                <div class="sik-kv-row">
                                                    <span class="sik-kv-label">Komplek / Blok</span>
                                                    <span class="sik-kv-value">{{ $komplek }}</span>
                                                </div>
                                                <div class="sik-kv-row">
                                                    <span class="sik-kv-label">No. Rumah</span>
                                                    <span class="sik-kv-value">{{ $user->keluarga?->rumah?->nomor_rumah ?? '-' }}</span>
                                                </div>
                                                <div class="sik-kv-row">
                                                    <span class="sik-kv-label">No. Handphone</span>
                                                    <span class="sik-kv-value">{{ $user->warga?->no_hp ?? '-' }}</span>
                                                </div>
                                                <div class="sik-kv-row">
                                                    <span class="sik-kv-label">Tanggal Pendaftaran</span>
                                                    <span class="sik-kv-value">{{ $user->created_at->format('d M Y, H:i') }}</span>
                                                </div>
                                                <div class="sik-kv-row">
                                                    <span class="sik-kv-label">Status Akun</span>
                                                    <span>
                                                        @if($user->status === 'active')
                                                            <span class="badge bg-success-subtle text-success border rounded-pill px-2 py-1">Disetujui</span>
                                                        @elseif($user->status === 'pending')
                                                            <span class="badge bg-warning-subtle text-warning border rounded-pill px-2 py-1">Pending</span>
                                                        @else
                                                            <span class="badge bg-danger-subtle text-danger border rounded-pill px-2 py-1">Ditolak</span>
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="sik-empty-state">
                                        <div class="sik-empty-icon">
                                            <i class="bi bi-people"></i>
                                        </div>
                                        <p class="mb-0 fw-medium">Tidak ada data pendaftaran warga ditemukan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
