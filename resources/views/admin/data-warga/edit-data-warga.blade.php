@extends('layouts.app')

@section('title', 'Edit Identitas Warga - SIK RT 04/11')
@section('page-heading', 'Edit Identitas Warga')

@section('content')
<div class="page-content">
    <div class="mb-4">
        <a href="{{ route('data-warga') }}" class="text-decoration-none text-secondary small">
            <i class="fa-solid fa-arrow-left me-1"></i>Kembali ke Data Warga
        </a>
        <h2 class="h4 fw-bold mt-3 mb-1">Edit Identitas Warga</h2>
        <p class="page-description mb-0">Perbarui identitas {{ $warga->nama }}.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div class="fw-semibold mb-1">Data belum dapat disimpan:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('data-warga.update', $warga->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-body p-4">
                <h3 class="h6 fw-bold mb-3">Identitas Pribadi</h3>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="nama" class="form-label small fw-semibold">Nama Lengkap</label>
                        <input id="nama" name="nama" class="form-control" value="{{ old('nama', $warga->nama) }}" required maxlength="100">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="nik" class="form-label small fw-semibold">NIK</label>
                        <input id="nik" name="nik" class="form-control" value="{{ old('nik', $warga->nik) }}" required maxlength="20">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="tempat_lahir" class="form-label small fw-semibold">Tempat Lahir</label>
                        <input id="tempat_lahir" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $warga->tempat_lahir) }}" maxlength="100">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="tanggal_lahir" class="form-label small fw-semibold">Tanggal Lahir</label>
                        <input id="tanggal_lahir" type="date" name="tanggal_lahir" class="form-control"
                            value="{{ old('tanggal_lahir', $warga->tanggal_lahir?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="jenis_kelamin" class="form-label small fw-semibold">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="form-select">
                            <option value="">Pilih jenis kelamin</option>
                            @foreach (['Laki-laki', 'Perempuan'] as $jenisKelamin)
                                <option value="{{ $jenisKelamin }}" @selected(old('jenis_kelamin', $warga->jenis_kelamin) === $jenisKelamin)>
                                    {{ $jenisKelamin }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="agama" class="form-label small fw-semibold">Agama</label>
                        <select id="agama" name="agama" class="form-select">
                            <option value="">Pilih agama</option>
                            @foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                                <option value="{{ $agama }}" @selected(old('agama', $warga->agama) === $agama)>
                                    {{ $agama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="no_hp" class="form-label small fw-semibold">Nomor Handphone</label>
                        <input id="no_hp" name="no_hp" class="form-control" value="{{ old('no_hp', $warga->no_hp) }}" maxlength="20">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="status_nikah" class="form-label small fw-semibold">Status Pernikahan</label>
                        <select id="status_nikah" name="status_nikah" class="form-select">
                            <option value="">Pilih status</option>
                            @foreach (['Belum Menikah', 'Menikah'] as $status)
                                <option value="{{ $status }}" @selected(old('status_nikah', $warga->status_nikah) === $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="hubungan_keluarga" class="form-label small fw-semibold">Hubungan Keluarga</label>
                        <input id="hubungan_keluarga" name="hubungan_keluarga" class="form-control"
                            value="{{ old('hubungan_keluarga', $warga->hubungan_keluarga) }}" maxlength="30">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="asal_warga" class="form-label small fw-semibold">Asal Warga</label>
                        <select id="asal_warga" name="asal_warga" class="form-select">
                            <option value="">Pilih asal warga</option>
                            @foreach (['Asli Ciburuy', 'Pendatang'] as $asal)
                                <option value="{{ $asal }}" @selected(old('asal_warga', $warga->asal_warga) === $asal)>
                                    {{ $asal }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="asal_daerah" class="form-label small fw-semibold">Asal Daerah</label>
                        <input id="asal_daerah" name="asal_daerah" class="form-control"
                            value="{{ old('asal_daerah', $warga->asal_daerah) }}" maxlength="100">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="tahun_mulai_tinggal" class="form-label small fw-semibold">Tahun Mulai Tinggal</label>
                        <input id="tahun_mulai_tinggal" type="number" name="tahun_mulai_tinggal" class="form-control"
                            value="{{ old('tahun_mulai_tinggal', $warga->tahun_mulai_tinggal) }}" min="1900" max="2100">
                    </div>
                    <div class="col-12">
                        <label for="alamat" class="form-label small fw-semibold">Alamat</label>
                        <textarea id="alamat" name="alamat" class="form-control" rows="3">{{ old('alamat', $warga->alamat ?? $warga->keluarga?->rumah?->alamat) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('data-warga') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk me-1"></i>Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
