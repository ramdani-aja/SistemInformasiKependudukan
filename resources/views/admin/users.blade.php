@extends('layouts.app')

@section('title', 'Verifikasi Akun Warga - SIK RT 05/11')
@section('page-heading', 'Verifikasi Akun Warga')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Verifikasi Akun Warga</h1>
            <p class="text-secondary mb-0">Kelola dan verifikasi permintaan pendaftaran akun warga RT 05/11.</p>
        </div>
        <a href="{{ route('admin') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Admin
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary-subtle text-primary p-3 fs-4">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-semibold">Total Pendaftar</div>
                        <div class="h4 fw-bold mb-0">{{ $totalPendaftar }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-warning-subtle text-warning p-3 fs-4">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-semibold">Menunggu Verifikasi</div>
                        <div class="h4 fw-bold mb-0">{{ $menungguVerifikasi }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success-subtle text-success p-3 fs-4">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-semibold">Akun Disetujui</div>
                        <div class="h4 fw-bold mb-0">{{ $akunDisetujui }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-danger-subtle text-danger p-3 fs-4">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>
                    <div>
                        <div class="text-secondary small fw-semibold">Akun Ditolak</div>
                        <div class="h4 fw-bold mb-0">{{ $akunDitolak }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Search and Filter Bar --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form action="{{ route('admin.users') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-secondary"></i></span>
                        <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control border-start-0" placeholder="Cari nama, email, NIK, atau No. KK...">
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
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter me-1"></i>Filter</button>
                    @if($search || $status)
                        <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Verification Table --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3 px-4">No</th>
                            <th class="py-3">Nama Warga</th>
                            <th class="py-3">Email</th>
                            <th class="py-3">NIK Kepala Keluarga</th>
                            <th class="py-3">Komplek</th>
                            <th class="py-3">Tanggal Daftar</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-end px-4">Aksi</th>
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
                                <td class="py-3 px-4 text-secondary">{{ $users->firstItem() + $index }}</td>
                                <td class="py-3">
                                    <div class="fw-bold text-dark">{{ $user->name }}</div>
                                </td>
                                <td class="py-3 text-secondary">{{ $user->email }}</td>
                                <td class="py-3 font-monospace text-secondary">{{ $maskedNik }}</td>
                                <td class="py-3"><span class="badge bg-light text-dark border">{{ $komplek }}</span></td>
                                <td class="py-3 text-secondary">{{ $user->created_at->format('d M Y H:i') }}</td>
                                <td class="py-3">
                                    @if($user->status === 'active')
                                        <span class="badge bg-success-subtle text-success border px-2 py-1">Disetujui</span>
                                    @elseif($user->status === 'pending')
                                        <span class="badge bg-warning-subtle text-warning border px-2 py-1">Pending</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border px-2 py-1">Ditolak</span>
                                    @endif
                                </td>
                                <td class="py-3 text-end px-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        {{-- Detail Button --}}
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal{{ $user->id }}" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </button>

                                        @if($user->role !== 'admin')
                                            @if($user->status === 'pending')
                                                <form action="{{ route('admin.users.approve', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui akun warga {{ $user->name }}?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm" title="Setujui Akun">
                                                        <i class="bi bi-check-lg"></i> Setujui
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.users.reject', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tolak akun warga {{ $user->name }}?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Tolak Akun">
                                                        <i class="bi bi-x-lg"></i> Tolak
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <span class="text-muted small">Admin</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            {{-- Detail Modal --}}
                            <div class="modal fade" id="detailModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow rounded-4">
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold">Detail Pendaftaran Warga</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="text-center mb-4">
                                                <div class="rounded-circle bg-primary-subtle text-primary d-flex justify-content-center align-items-center mx-auto mb-3" style="width: 60px; height: 60px; font-size: 24px;">
                                                    <i class="bi bi-person"></i>
                                                </div>
                                                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                                                <p class="text-secondary small mb-0">{{ $user->email }}</p>
                                            </div>

                                            <ul class="list-group list-group-flush small">
                                                <li class="list-group-item d-flex justify-content-between px-0">
                                                    <span class="text-secondary">NIK Kepala Keluarga (Masked)</span>
                                                    <span class="fw-semibold font-monospace">{{ $maskedNik }}</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between px-0">
                                                    <span class="text-secondary">No. KK (Masked)</span>
                                                    <span class="fw-semibold font-monospace">{{ $maskedNoKk }}</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between px-0">
                                                    <span class="text-secondary">Komplek / Blok</span>
                                                    <span class="fw-semibold">{{ $komplek }}</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between px-0">
                                                    <span class="text-secondary">No. Rumah</span>
                                                    <span class="fw-semibold">{{ $user->keluarga?->rumah?->nomor_rumah ?? '-' }}</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between px-0">
                                                    <span class="text-secondary">No. Handphone</span>
                                                    <span class="fw-semibold">{{ $user->warga?->no_hp ?? '-' }}</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between px-0">
                                                    <span class="text-secondary">Tanggal Pendaftaran</span>
                                                    <span class="fw-semibold">{{ $user->created_at->format('d M Y, H:i') }}</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between px-0">
                                                    <span class="text-secondary">Status Akun</span>
                                                    <span>
                                                        @if($user->status === 'active')
                                                            <span class="badge bg-success-subtle text-success border">Disetujui</span>
                                                        @elseif($user->status === 'pending')
                                                            <span class="badge bg-warning-subtle text-warning border">Pending</span>
                                                        @else
                                                            <span class="badge bg-danger-subtle text-danger border">Ditolak</span>
                                                        @endif
                                                    </span>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Tidak ada data pendaftaran warga ditemukan.</td>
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
