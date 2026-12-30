@extends('layouts.app')

@section('title', 'Edit Identitas Warga - SIK RT 04/11')
@section('page-heading', 'Edit Identitas Warga')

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
                <i class="bi bi-pencil-square"></i>Perbarui Data
            </span>
            <h2 class="sik-page-title">Edit Identitas Warga</h2>
            <p class="sik-page-subtitle">Perbarui informasi kependudukan dan dokumen milik {{ $warga->nama }}.</p>
        </div>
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

    <form action="{{ route('data-warga.update', $warga->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <div class="sik-icon-box-sm bg-primary-subtle text-primary fw-bold">1</div>
                    <div>
                        <h3 class="h6 fw-bold mb-0">Identitas Pribadi</h3>
                        <small class="text-secondary">Data diri utama warga yang bersangkutan.</small>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="nama" class="form-label small fw-semibold">Nama Lengkap</label>
                        <input id="nama" name="nama" class="form-control"
                            value="{{ old('nama', $warga->nama) }}" required maxlength="100"
                            data-validation="name">
                        <small class="field-error text-danger d-block">@error('nama'){{ $message }}@enderror</small>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="nik" class="form-label small fw-semibold">NIK</label>
                        <input id="nik" name="nik" class="form-control"
                            value="{{ old('nik', $warga->nik) }}" required maxlength="20"
                            inputmode="numeric" data-validation="nik">
                        <small class="field-error text-danger d-block">@error('nik'){{ $message }}@enderror</small>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="tempat_lahir" class="form-label small fw-semibold">Tempat Lahir</label>
                        <input id="tempat_lahir" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $warga->tempat_lahir) }}" maxlength="100">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="tanggal_lahir" class="form-label small fw-semibold">Tanggal Lahir</label>
                        <input id="tanggal_lahir" type="date" name="tanggal_lahir" class="form-control"
                            max="{{ now()->subDay()->toDateString() }}"
                            value="{{ old('tanggal_lahir', $warga->tanggal_lahir?->format('Y-m-d')) }}">
                        @error('tanggal_lahir')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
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
                        <input id="no_hp" name="no_hp" type="tel" class="form-control"
                            value="{{ old('no_hp', $warga->no_hp) }}" maxlength="20"
                            placeholder="+628xxxxxxxxxx" required data-validation="phone">
                        <small class="text-secondary d-block">Format wajib: diawali +62 diikuti 8–13 digit angka (contoh: +6281234567890).</small>
                        <small class="field-error text-danger d-block">@error('no_hp'){{ $message }}@enderror</small>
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
                        <select id="asal_warga" name="asal_warga" class="form-select" required>
                            <option value="">Pilih asal warga</option>
                            @foreach (['Asli Ciburuy', 'Pendatang'] as $asal)
                                <option value="{{ $asal }}" @selected(old('asal_warga', $warga->asal_warga) === $asal)>
                                    {{ $asal }}
                                </option>
                            @endforeach
                        </select>
                        @error('asal_warga')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6" id="asal-daerah-wrapper">
                        <label for="asal_daerah" class="form-label small fw-semibold">Asal Daerah</label>
                        <input id="asal_daerah" name="asal_daerah" class="form-control"
                            value="{{ old('asal_daerah', $warga->asal_daerah) }}" maxlength="100">
                        @error('asal_daerah')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="tahun_mulai_tinggal" class="form-label small fw-semibold">Tahun Mulai Tinggal</label>
                        <input id="tahun_mulai_tinggal" type="number" name="tahun_mulai_tinggal" class="form-control"
                            value="{{ old('tahun_mulai_tinggal', $warga->tahun_mulai_tinggal) }}" min="1900" max="2100">
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <div class="sik-icon-box-sm bg-success-subtle text-success fw-bold">2</div>
                    <div>
                        <h3 class="h6 fw-bold mb-0">Keluarga, Rumah, dan Dokumen</h3>
                        <small class="text-secondary">Informasi domisili komplek serta dokumen pendukung.</small>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="no_kk" class="form-label small fw-semibold">Nomor Kartu Keluarga</label>
                        <input id="no_kk" name="no_kk" class="form-control"
                            value="{{ old('no_kk', $warga->keluarga?->no_kk) }}" required
                            inputmode="numeric" minlength="16" maxlength="16"
                            pattern="[0-9]{16}" placeholder="Masukkan 16 digit No. KK"
                            data-validation="no-kk">
                        <small class="field-error text-danger d-block">
                            @error('no_kk'){{ $message }}@enderror
                        </small>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="komplek" class="form-label small fw-semibold">Komplek (Blok)</label>
                        <select id="komplek" name="komplek" class="form-select" required>
                            <option value="">Pilih komplek</option>
                            @foreach (['E1', 'E2', 'E3'] as $namaKomplek)
                                <option value="{{ $namaKomplek }}" @selected(old('komplek', $warga->keluarga?->rumah?->komplek?->nama_komplek) === $namaKomplek)>
                                    {{ $namaKomplek }}
                                </option>
                            @endforeach
                        </select>
                        @error('komplek')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="nomor_rumah" class="form-label small fw-semibold">Nomor Rumah</label>
                        <input id="nomor_rumah" name="nomor_rumah" class="form-control"
                            value="{{ old('nomor_rumah', $warga->keluarga?->rumah?->nomor_rumah) }}"
                            maxlength="20" required>
                        @error('nomor_rumah')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-12">
                        <label for="alamat" class="form-label small fw-semibold">Alamat Lengkap</label>
                        <textarea id="alamat" name="alamat" class="form-control" rows="3">{{ old('alamat', $warga->alamat ?: $warga->keluarga?->rumah?->alamat) }}</textarea>
                        @error('alamat')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="latitude" class="form-label small fw-semibold">Latitude</label>
                        <input id="latitude" type="number" name="latitude" class="form-control"
                            value="{{ old('latitude', $warga->keluarga?->rumah?->latitude) }}"
                            step="any" min="-90" max="90">
                        @error('latitude')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="longitude" class="form-label small fw-semibold">Longitude</label>
                        <input id="longitude" type="number" name="longitude" class="form-control"
                            value="{{ old('longitude', $warga->keluarga?->rumah?->longitude) }}"
                            step="any" min="-180" max="180">
                        @error('longitude')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                @php
                    $dokumenKtp = $warga->dokumen->firstWhere('jenis_dokumen', 'KTP');
                    $dokumenKk = $warga->keluarga?->dokumen->firstWhere('jenis_dokumen', 'KK');
                @endphp
                <hr class="my-4">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <div class="p-3 bg-light rounded-3 border h-100">
                            <label for="foto_ktp" class="form-label small fw-semibold">Ganti Dokumen KTP</label>
                            @if ($dokumenKtp && filled($dokumenKtp->file_path))
                                <div class="small mb-2">
                                    Dokumen saat ini:
                                    <a href="{{ route('dokumen.download', $dokumenKtp) }}">
                                        {{ $dokumenKtp->nama_file ?: 'Unduh KTP' }}
                                    </a>
                                </div>
                            @else
                                <div class="small text-secondary mb-2">Belum ada dokumen KTP.</div>
                            @endif
                            <input id="foto_ktp" type="file" name="foto_ktp" class="form-control"
                                accept=".jpg,.jpeg,.png,.pdf">
                            @error('foto_ktp')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="p-3 bg-light rounded-3 border h-100">
                            <label for="foto_kk" class="form-label small fw-semibold">Ganti Dokumen KK</label>
                            @if ($dokumenKk && filled($dokumenKk->file_path))
                                <div class="small mb-2">
                                    Dokumen saat ini:
                                    <a href="{{ route('dokumen.download', $dokumenKk) }}">
                                        {{ $dokumenKk->nama_file ?: 'Unduh KK' }}
                                    </a>
                                </div>
                            @else
                                <div class="small text-secondary mb-2">Belum ada dokumen KK.</div>
                            @endif
                            <input id="foto_kk" type="file" name="foto_kk" class="form-control"
                                accept=".jpg,.jpeg,.png,.pdf">
                            @error('foto_kk')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>
                <small class="text-secondary d-block mt-2">Kosongkan unggahan jika dokumen tidak ingin diganti.</small>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('data-warga') }}" class="btn btn-light border px-4">Batal</a>
            <button type="submit" class="btn btn-primary px-4">
                <i class="fa-solid fa-floppy-disk"></i>Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const asalWarga = document.getElementById('asal_warga');
    const asalDaerah = document.getElementById('asal-daerah-wrapper');

    function aturAsalDaerah() {
        const pendatang = asalWarga.value === 'Pendatang';
        asalDaerah.hidden = !pendatang;
        asalDaerah.querySelector('input').required = pendatang;
    }

    function tampilkanKesalahan(input) {
        const pesan = input.parentElement.querySelector('.field-error');
        if (!pesan) {
            return;
        }

        const nilai = input.value.trim();
        let kesalahan = '';

        if (!nilai && input.required) {
            kesalahan = 'Bagian ini wajib diisi.';
        } else if (nilai && input.dataset.validation === 'name'
            && !/^(?=.*[\p{L}\p{M}])[\p{L}\p{M}\s'.-]+$/u.test(nilai)) {
            kesalahan = 'Nama hanya boleh berisi huruf dan tanda pemisah nama.';
        } else if (nilai && input.dataset.validation === 'nik'
            && !/^[0-9]{16}$/.test(nilai)) {
            kesalahan = 'NIK harus tepat 16 digit angka.';
        } else if (nilai && input.dataset.validation === 'no-kk'
            && !/^[0-9]{16}$/.test(nilai)) {
            kesalahan = 'Nomor KK harus tepat 16 digit angka.';
        } else if (nilai && input.dataset.validation === 'phone'
            && !/^\+62[0-9]{8,13}$/.test(nilai)) {
            kesalahan = 'Nomor handphone harus diawali +62 dan diikuti angka.';
        }

        pesan.textContent = kesalahan;
    }

    document.querySelectorAll('[data-validation]').forEach(function (input) {
        input.addEventListener('input', function () {
            tampilkanKesalahan(input);
        });
        input.addEventListener('blur', function () {
            tampilkanKesalahan(input);
        });
    });

    asalWarga.addEventListener('change', aturAsalDaerah);
    aturAsalDaerah();
});
</script>
@endpush
