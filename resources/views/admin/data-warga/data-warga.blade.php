
@extends('layouts.app')

@section('title', 'Data Warga - SIK RT 04/11')
@section('page-heading', 'Data Warga')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<div class="resident-page">
    <div class="container-fluid px-3 px-md-4 py-4">

        {{-- Header halaman --}}
        <div class="resident-heading mb-4">
            <div>
                <span class="resident-eyebrow">
                    <i class="bi bi-people-fill me-1"></i>
                    MANAJEMEN PENDUDUK
                </span>
                <h2 class="resident-title">Data Warga RT 04/11</h2>
                <p class="resident-description">
                    Kelola dan pantau informasi seluruh warga yang terdaftar.
                </p>
            </div>

            <div class="resident-actions">
                <a href="{{ route('data-warga.excel') }}"
                    class="btn btn-export-excel">
                    <i class="bi bi-file-earmark-excel me-2"></i>
                    Export Excel
                </a>

                <a href="{{ route('data-warga.pdf') }}"
                    class="btn btn-export-pdf" target="_blank">
                    <i class="bi bi-file-earmark-pdf me-2"></i>
                    Cetak PDF
                </a>

                <a href="{{ route('tambah-data-warga') }}"
                    class="btn btn-add-resident">
                    <i class="bi bi-plus-lg me-2"></i>
                    Tambah Warga
                </a>
            </div>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show resident-alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show resident-alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        {{-- Filter komplek --}}
        <div class="resident-filter-card mb-4">
            <div class="filter-heading">
                <div class="filter-icon">
                    <i class="bi bi-buildings"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold">Filter Wilayah</h6>
                    <small class="text-secondary">
                        Pilih komplek untuk melihat data warga.
                    </small>
                </div>
            </div>

            <div class="resident-filter-options">
                <a href="{{ route('data-warga') }}"
                    class="filter-option {{ !request('komplek') ? 'active' : '' }}">
                    <i class="bi bi-grid-fill me-2"></i>
                    Semua Komplek
                </a>

                @foreach (['E1', 'E2', 'E3'] as $kode)
                    <a href="{{ route('data-warga', ['komplek' => $kode]) }}"
                        class="filter-option {{ request('komplek') === $kode ? 'active' : '' }}">
                        {{ $kode }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Tabel warga --}}
        <div class="resident-table-card">

            <div class="resident-table-header">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="table-heading-icon">
                            <i class="bi bi-table"></i>
                        </span>
                        <h5 class="fw-bold mb-0">Daftar Warga</h5>
                    </div>

                    <p class="text-secondary small mb-0">
                        Informasi identitas, keluarga, dan lokasi tempat tinggal warga.
                    </p>
                </div>

                <span class="table-info-label">
                    <i class="bi bi-database me-1"></i>
                    Data Penduduk
                </span>
            </div>

            <div class="table-responsive resident-table-wrapper">
                <table id="warga-table"
                    class="table align-middle w-100 mb-0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Warga</th>
                            <th>NIK</th>
                            <th>Hubungan</th>
                            <th>Nomor KK</th>
                            <th>Komplek</th>
                            <th>Rumah</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>

            <div class="resident-table-footer">
                <small>
                    <i class="bi bi-info-circle me-1"></i>
                    Gunakan pencarian untuk menemukan data warga dengan cepat.
                </small>
            </div>
        </div>

    </div>
</div>
@endsection

@push('style')
<style>
    .resident-page {
        min-height: 100vh;
        background: #f5f7fb;
    }

    .resident-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .resident-eyebrow {
        display: inline-block;
        color: #2563eb;
        font-size: .72rem;
        font-weight: 750;
        letter-spacing: .09em;
        margin-bottom: 8px;
    }

    .resident-title {
        color: #172b4d;
        font-size: clamp(1.4rem, 2.5vw, 1.85rem);
        font-weight: 800;
        letter-spacing: -.04em;
        margin-bottom: 6px;
    }

    .resident-description {
        color: #718096;
        font-size: .9rem;
        margin: 0;
    }

    .resident-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
    }

    .resident-actions .btn {
        min-height: 42px;
        padding: 9px 14px;
        font-size: .84rem;
        font-weight: 650;
        border-radius: 10px;
    }

    .btn-export-excel {
        color: #15803d;
        background: #fff;
        border: 1px solid #bbf7d0;
    }

    .btn-export-excel:hover {
        color: #166534;
        background: #f0fdf4;
        border-color: #86efac;
    }

    .btn-export-pdf {
        color: #dc2626;
        background: #fff;
        border: 1px solid #fecaca;
    }

    .btn-export-pdf:hover {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fca5a5;
    }

    .btn-add-resident {
        color: #fff;
        background: #2563eb;
        border: 1px solid #2563eb;
        box-shadow: 0 5px 12px rgba(37, 99, 235, .16);
    }

    .btn-add-resident:hover {
        color: #fff;
        background: #1d4ed8;
        border-color: #1d4ed8;
    }

    .resident-alert {
        border-radius: 12px;
        border: 0;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .resident-filter-card,
    .resident-table-card {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 15px;
        box-shadow: 0 4px 18px rgba(30, 50, 80, .035);
    }

    .resident-filter-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        padding: 19px 22px;
    }

    .filter-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .filter-icon,
    .table-heading-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        color: #2563eb;
        background: #eff6ff;
        border-radius: 11px;
        font-size: 1.05rem;
    }

    .filter-heading h6 {
        color: #24344d;
        font-size: .9rem;
    }

    .filter-heading small {
        font-size: .77rem;
    }

    .resident-filter-options {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .filter-option {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        min-height: 38px;
        padding: 8px 15px;
        color: #526176;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        font-size: .83rem;
        font-weight: 650;
        text-decoration: none;
        transition: .18s ease;
    }

    .filter-option:hover {
        color: #2563eb;
        border-color: #93b4fa;
        background: #f8faff;
    }

    .filter-option.active {
        color: #fff;
        background: #2563eb;
        border-color: #2563eb;
        box-shadow: 0 4px 10px rgba(37, 99, 235, .16);
    }

    .resident-table-card {
        overflow: hidden;
    }

    .resident-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 21px 23px;
        border-bottom: 1px solid #edf1f6;
    }

    .resident-table-header h5 {
        color: #24344d;
        font-size: 1rem;
    }

    .resident-table-header p {
        font-size: .8rem;
        padding-left: 52px;
    }

    .table-heading-icon {
        width: 36px;
        height: 36px;
        flex-basis: 36px;
    }

    .table-info-label {
        display: inline-flex;
        align-items: center;
        padding: 7px 11px;
        color: #64748b;
        background: #f8fafc;
        border: 1px solid #edf1f6;
        border-radius: 8px;
        font-size: .74rem;
        font-weight: 650;
        white-space: nowrap;
    }

    .resident-table-wrapper {
        padding: 0 18px;
    }

    #warga-table {
        border-collapse: separate;
        border-spacing: 0;
        font-size: .84rem;
    }

    #warga-table thead th {
        padding: 15px 12px;
        color: #64748b;
        background: #f8fafc;
        border-bottom: 1px solid #e8edf5;
        font-size: .72rem;
        font-weight: 750;
        letter-spacing: .035em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    #warga-table tbody td {
        padding: 15px 12px;
        color: #334155;
        border-bottom: 1px solid #f0f3f8;
        vertical-align: middle;
    }

    #warga-table tbody tr:hover {
        background: #f8faff;
    }

    #warga-table tbody tr:last-child td {
        border-bottom: 0;
    }

    #warga-table .btn {
        min-width: 34px;
        min-height: 34px;
        padding: 5px 8px;
        border-radius: 8px;
    }

    .resident-table-footer {
        padding: 13px 22px;
        color: #8793a5;
        background: #fcfdff;
        border-top: 1px solid #edf1f6;
        font-size: .75rem;
    }

    /* DataTables */
    .resident-table-card .dataTables_wrapper {
        padding: 18px 22px;
    }

    .resident-table-card .dataTables_length,
    .resident-table-card .dataTables_filter {
        color: #64748b;
        font-size: .82rem;
    }

    .resident-table-card .dataTables_length label,
    .resident-table-card .dataTables_filter label {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .resident-table-card .dataTables_filter label {
        justify-content: flex-end;
    }

    .resident-table-card .dataTables_length select,
    .resident-table-card .dataTables_filter input {
        min-height: 39px;
        padding: 7px 12px;
        color: #334155;
        background: #fff;
        border: 1px solid #dfe6ef;
        border-radius: 9px;
        outline: none;
    }

    .resident-table-card .dataTables_filter input {
        width: min(260px, 100%);
        margin-left: 0;
    }

    .resident-table-card .dataTables_length select:focus,
    .resident-table-card .dataTables_filter input:focus {
        border-color: #93b4fa;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .09);
    }

    .resident-table-card .dataTables_info {
        padding-top: 16px;
        color: #8491a3;
        font-size: .78rem;
    }

    .resident-table-card .dataTables_paginate {
        padding-top: 10px;
    }

    .resident-table-card .page-link {
        min-width: 34px;
        min-height: 34px;
        margin: 0 2px;
        border: 0;
        border-radius: 8px !important;
        color: #64748b;
        font-size: .8rem;
    }

    .resident-table-card .page-item.active .page-link {
        color: #fff;
        background: #2563eb;
    }

    .resident-table-card .page-link:hover {
        color: #2563eb;
        background: #eff6ff;
    }

    .resident-table-card .dataTables_processing {
        color: #2563eb;
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(15, 23, 42, .08);
    }

    @media (max-width: 767.98px) {
        .resident-heading {
            align-items: flex-start;
        }

        .resident-actions {
            width: 100%;
        }

        .resident-actions .btn {
            flex: 1 1 auto;
        }

        .resident-filter-card {
            align-items: flex-start;
            flex-direction: column;
        }

        .resident-filter-options {
            width: 100%;
        }

        .resident-table-header {
            align-items: flex-start;
        }

        .table-info-label {
            display: none;
        }

        .resident-table-card .dataTables_wrapper {
            padding: 15px;
        }

        .resident-table-card .dataTables_filter {
            margin-top: 12px;
        }

        .resident-table-card .dataTables_filter label {
            justify-content: flex-start;
        }

        .resident-table-card .dataTables_filter input {
            width: 100%;
        }

        .resident-table-header p {
            padding-left: 0;
        }
    }

    @media (max-width: 480px) {
        .resident-actions .btn {
            flex: 1 1 100%;
        }

        .resident-filter-options .filter-option {
            flex: 1;
        }

        .resident-table-wrapper {
            padding: 0 10px;
        }
    }
</style>
@endpush

@push('script')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<script>
    $(function () {
        $('#warga-table').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: false,
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],
            order: [[1, 'asc']],

            dom:
                "<'row g-3 align-items-center mb-3'<'col-md-6'l><'col-md-6'f>>" +
                "<'row'<'col-12'tr>>" +
                "<'row align-items-center mt-2'<'col-md-6'i><'col-md-6'p>>",

            ajax: {
                url: @json(route('data-warga.data')),
                data: function (data) {
                    data.komplek =
                        new URLSearchParams(window.location.search).get('komplek') || '';
                }
            },

            columns: [
                {
                    data: 'id',
                    name: 'warga.id',
                    orderable: false,
                    searchable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: 'nama',
                    name: 'warga.nama'
                },
                {
                    data: 'nik',
                    name: 'warga.nik'
                },
                {
                    data: 'hubungan_keluarga',
                    name: 'warga.hubungan_keluarga',
                    defaultContent: 'Belum ada data'
                },
                {
                    data: 'no_kk',
                    name: 'keluarga.no_kk'
                },
                {
                    data: 'nama_komplek',
                    name: 'komplek.nama_komplek'
                },
                {
                    data: 'nomor_rumah',
                    name: 'rumah.nomor_rumah'
                },
                {
                    data: 'aksi',
                    name: 'aksi',
                    orderable: false,
                    searchable: false
                }
            ],

            language: {
                search: 'Cari:',
                searchPlaceholder: 'Nama, NIK, atau nomor KK',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ warga',
                infoEmpty: 'Tidak ada data warga',
                infoFiltered: '(disaring dari _MAX_ total warga)',
                zeroRecords: 'Data warga tidak ditemukan',
                emptyTable: 'Belum ada data warga.',
                processing: 'Memuat data...',
                paginate: {
                    first: 'Pertama',
                    last: 'Terakhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });
    });
</script>
@endpush
