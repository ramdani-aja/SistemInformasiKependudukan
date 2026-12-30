@extends('layouts.app')

@section('title', 'Tambah Data Warga - SIK RT 04/11')
@section('page-heading', 'Tambah Data Warga')

@section('content')
<div class="page-content">
    <div class="mb-3">
        <a href="{{ route('data-warga') }}" class="sik-back-link">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Data Warga</span>
        </a>
    </div>

    <div class="sik-page-header">
        <div>
            <span class="sik-eyebrow">
                <i class="bi bi-person-plus-fill"></i>Input Kepala Keluarga
            </span>
            <h2 class="sik-page-title">Tambah Data Warga</h2>
            <p class="sik-page-subtitle">Formulir pendaftaran data dasar kepala keluarga RT 04/11.</p>
        </div>
    </div>

    <form action="{{ route('tambah-data-warga.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <p class="fw-semibold mb-2">Data belum dapat disimpan. Periksa kembali:</p>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <div class="sik-icon-box-sm bg-primary-subtle text-primary">
                        <i class="bi bi-person-vcard-fill"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Data Dasar Kepala Keluarga (Input RT)</h6>
                        <small class="text-secondary">Setelah didaftarkan, warga dapat registrasi akun dan melengkapi data anggota keluarga secara mandiri.</small>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nama Kepala Keluarga</label>
                        <input type="text" name="nama_lengkap" class="form-control"
                            placeholder="Masukkan nama lengkap" value="{{ old('nama_lengkap') }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">NIK (16 Digit)</label>
                        <input type="text" name="nik" class="form-control"
                            placeholder="Masukkan 16 digit NIK" value="{{ old('nik') }}" maxlength="16" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nomor Kartu Keluarga (KK)</label>
                        <input type="text" name="no_kk" class="form-control"
                            placeholder="Masukkan 16 digit nomor KK" value="{{ old('no_kk') }}" maxlength="16" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nomor Handphone</label>
                        <input type="text" name="no_hp" class="form-control"
                            placeholder="08xxxxxxxxxx" value="{{ old('no_hp') }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Komplek (Blok)</label>
                        <select name="komplek" class="form-select" required>
                            <option value="" selected disabled>Pilih komplek</option>
                            <option value="E1" @selected(old('komplek') === 'E1')>E1</option>
                            <option value="E2" @selected(old('komplek') === 'E2')>E2</option>
                            <option value="E3" @selected(old('komplek') === 'E3')>E3</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nomor Rumah</label>
                        <input type="text" name="nomor_rumah" class="form-control"
                            placeholder="Contoh: 14A" value="{{ old('nomor_rumah') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="2" placeholder="Masukkan alamat lengkap rumah">{{ old('alamat') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('data-warga') }}" class="btn btn-light border px-4">Batal</a>
            <button type="submit" class="btn btn-primary px-4">
                <i class="fa-solid fa-floppy-disk"></i>Simpan Data Dasar
            </button>
        </div>
    </form>
</div>
@endsection
