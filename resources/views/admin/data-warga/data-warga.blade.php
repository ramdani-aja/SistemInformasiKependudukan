@extends('layouts.app')

@section('title', 'Data Warga - SIK RT 04/11')
@section('page-heading', 'Data Warga')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<div class="min-vh-100 bg-light">
    <div class="container-fluid px-3 px-md-4 py-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold mb-1">Data Warga RT 04/11</h5>
                <p class="text-secondary small mb-0">Kelola semua data penduduk tetap dan sementara.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('data-warga.excel') }}" class="btn btn-outline-success">
                    <i class="bi bi-file-earmark-excel me-1"></i>Export Excel (CSV)
                </a>
                <a href="{{ route('data-warga.pdf') }}" class="btn btn-outline-danger" target="_blank">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Cetak / Simpan PDF
                </a>
                <a href="{{ route('tambah-data-warga') }}" class="btn btn-success">
                    <i class="fa-solid fa-plus me-1"></i>Tambah Data
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-3 mb-3">
            <div class="card-body d-flex flex-wrap gap-2">
                <a href="{{ route('data-warga') }}"
                    class="btn {{ !request('komplek') ? 'btn-primary' : 'btn-outline-primary' }}">
                    Semua Komplek
                </a>
                @foreach (['E1', 'E2', 'E3'] as $kode)
                    <a href="{{ route('data-warga', ['komplek' => $kode]) }}"
                        class="btn {{ request('komplek') === $kode ? 'btn-primary' : 'btn-outline-primary' }}">
                        {{ $kode }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="card-header bg-white border-0 px-3 px-md-4 py-3">
                <h6 class="fw-bold mb-1">Daftar Warga</h6>
                <small class="text-secondary">Cari nama, NIK, atau nomor KK; urutkan kolom untuk menyesuaikan daftar.</small>
            </div>
            <div class="table-responsive px-3">
                <table id="warga-table" class="table table-hover table-striped align-middle w-100">
                    <thead class="table-light">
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
        </div>
    </div>
</div>
@endsection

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
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            order: [[1, 'asc']],
            ajax: {
                url: @json(route('data-warga.data')),
                data: function (data) {
                    data.komplek = new URLSearchParams(window.location.search).get('komplek') || '';
                }
            },
            columns: [
                { data: 'id', name: 'warga.id', orderable: false, searchable: false, render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }},
                { data: 'nama', name: 'warga.nama' },
                { data: 'nik', name: 'warga.nik' },
                { data: 'hubungan_keluarga', name: 'warga.hubungan_keluarga', defaultContent: 'Belum ada data' },
                { data: 'no_kk', name: 'keluarga.no_kk' },
                { data: 'nama_komplek', name: 'komplek.nama_komplek' },
                { data: 'nomor_rumah', name: 'rumah.nomor_rumah' },
                { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
            ],
            language: {
                search: 'Cari:',
                searchPlaceholder: 'Nama, NIK, atau nomor KK',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ warga',
                infoEmpty: 'Tidak ada data warga',
                infoFiltered: '(disaring dari _MAX_ total warga)',
                zeroRecords: 'Data warga tidak ditemukan',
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
