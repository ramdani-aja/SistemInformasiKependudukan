@extends('layouts.app')

@section('title', 'Dashboard - SIK RT 04/11')
@section('page-heading', 'Tambah Data Warga')

@section('content')
<div class="d-flex min-vh-100 bg-light">
    <div class="flex-grow-1">
        <main class="p-3 p-md-4">
            <div class="mb-4">
                <a href="{{ route('data-warga') }}"
                    class="text-decoration-none text-dark d-flex align-items-center gap-3">
                    <span class="bg-white border rounded-circle d-flex justify-content-center align-items-center flex-shrink-0"
                        style="width: 38px; height: 38px;">
                        <i class="fa-solid fa-arrow-left"></i>
                    </span>
                    <div>
                        <div class="fw-bold">Kembali ke Data Warga</div>
                        <small class="text-secondary">
                            Formulir pendaftaran dasar kepala keluarga RT 04/11
                        </small>
                    </div>
                </a>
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
                
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">Data Dasar Kepala Keluarga (Input RT)</h6>
                        <p class="text-secondary small mb-4">RT cukup memasukkan data dasar kepala keluarga. Selanjutnya warga dapat registrasi dan melengkapi data anggota keluarga secara mandiri.</p>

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
                                    <option value="E1">E1</option>
                                    <option value="E2">E2</option>
                                    <option value="E3">E3</option>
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
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Data Dasar
                    </button>
                </div>
            </form>
        </main>
    </div>
</div>
@endsection
