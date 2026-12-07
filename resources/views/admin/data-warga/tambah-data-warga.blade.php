@extends('layouts.app')

@section('title', 'Dashboard - SIK RT 04/11')
@section('page-heading', 'Tambah Data Warga')

@section('content')
<div class="d-flex min-vh-100 bg-light">

    {{-- MAIN --}}
    <div class="flex-grow-1">
        {{-- CONTENT --}}
        <main class="p-3 p-md-4">

            {{-- KEMBALI --}}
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
                            Formulir pendaftaran warga RT 04/11
                        </small>
                    </div>
                </a>
            </div>

            {{-- FORM --}}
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
                <div class="row g-4">
                    {{-- KOLOM KIRI --}}
                    <div class="col-12 col-xl-6">
                        {{-- IDENTITAS PRIBADI --}}
                        <div class="card border-0 shadow-sm rounded-3 mb-4">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-4">Identitas Pribadi</h6>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-control"
                                        placeholder="Masukkan nama lengkap" value="{{ old('nama_lengkap') }}"
                                        data-validation="name" required>
                                    <small class="field-error text-danger d-block">
                                        @error('nama_lengkap'){{ $message }}@enderror
                                    </small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Nomor Induk Kependudukan (NIK)</label>
                                    <input type="text" name="nik" class="form-control"
                                        placeholder="Masukkan 16 digit NIK" value="{{ old('nik') }}"
                                        inputmode="numeric" maxlength="20" data-validation="nik" required>
                                    <small class="field-error text-danger d-block">
                                        @error('nik'){{ $message }}@enderror
                                    </small>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir" class="form-control" placeholder="Contoh: Bogor">
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Tanggal Lahir</label>
                                        <input type="date" name="tanggal_lahir" class="form-control"
                                            max="{{ now()->subDay()->toDateString() }}"
                                            value="{{ old('tanggal_lahir') }}">
                                        @error('tanggal_lahir')
                                            <small class="text-danger d-block">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Jenis Kelamin</label>
                                        <select name="jenis_kelamin" class="form-select">
                                            <option value="" selected disabled>Pilih jenis kelamin</option>
                                            <option value="Laki-laki">Laki-laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Agama</label>
                                        <select name="agama" class="form-select">
                                            <option value="" selected disabled>Pilih agama</option>
                                            <option value="Islam">Islam</option>
                                            <option value="Kristen">Kristen</option>
                                            <option value="Katolik">Katolik</option>
                                            <option value="Hindu">Hindu</option>
                                            <option value="Buddha">Buddha</option>
                                            <option value="Konghucu">Konghucu</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Pekerjaan</label>
                                        <input type="text" name="pekerjaan"
                                            class="form-control"
                                            placeholder="Contoh: Karyawan Swasta">
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Nomor Handphone</label>
                                        <input type="tel" name="no_hp"
                                            class="form-control"
                                            placeholder="+628xxxxxxxxxx" value="{{ old('no_hp') }}"
                                            data-validation="phone" required>
                                        <small class="field-error text-danger d-block">
                                            @error('no_hp'){{ $message }}@enderror
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- STATUS WARGA --}}
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4">

                                <h6 class="fw-bold mb-4">Status Warga</h6>

                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Status Pernikahan</label>
                                        <select name="status_pernikahan" id="status_pernikahan" class="form-select" required>
                                            <option value="Belum Menikah" @selected(old('status_pernikahan', 'Belum Menikah') === 'Belum Menikah')>Belum Menikah</option>
                                            <option value="Menikah" @selected(old('status_pernikahan') === 'Menikah')>Menikah</option>
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Asal Warga</label>
                                        <select name="asal_warga" id="asal_warga" class="form-select" required>
                                            <option value="Asli Ciburuy" @selected(old('asal_warga', 'Asli Ciburuy') === 'Asli Ciburuy')>Asli Ciburuy</option>
                                            <option value="Pendatang" @selected(old('asal_warga') === 'Pendatang')>Pendatang</option>
                                        </select>
                                        @error('asal_warga')
                                            <small class="text-danger d-block">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-12" id="asal-daerah-wrapper">
                                        <label class="form-label small fw-semibold">Asal Daerah</label>
                                        <input type="text" name="asal_daerah" class="form-control"
                                            placeholder="Contoh: Bandung" value="{{ old('asal_daerah') }}">
                                        @error('asal_daerah')
                                            <small class="text-danger d-block">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- KOLOM KANAN --}}
                    <div class="col-12 col-xl-6">
                        {{-- ALAMAT & RUMAH --}}
                        <div class="card border-0 shadow-sm rounded-3 mb-4">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-4">Alamat & Rumah</h6>
                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Komplek (Blok)</label>
                                        <select name="komplek" class="form-select" required>
                                            <option value="E1">E1</option>
                                            <option value="E2">E2</option>
                                            <option value="E3">E3</option>
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Nomor Rumah</label>
                                        <input type="text" name="nomor_rumah"
                                            class="form-control"
                                            placeholder="Contoh: 14A" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Alamat Lengkap</label>
                                        <textarea name="alamat" class="form-control" rows="2"
                                            placeholder="Masukkan alamat rumah warga"></textarea>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Koordinat Rumah (opsional)</label>
                                        <div class="row g-2">
                                            <div class="col-12 col-md-6">
                                                <input type="number" name="latitude" class="form-control"
                                                    step="any" min="-90" max="90" placeholder="Latitude">
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <input type="number" name="longitude" class="form-control"
                                                    step="any" min="-180" max="180" placeholder="Longitude">
                                            </div>
                                        </div>
                                        <small class="text-secondary">Isi koordinat agar rumah dapat ditandai pada peta.</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- KELUARGA & DOKUMEN --}}
                        <div class="card border-0 shadow-sm rounded-3 mb-4">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-4">Keluarga & Dokumen</h6>
                                <div class="row g-3 mb-3">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Nomor Kartu Keluarga (KK)</label>
                                        <input type="text" name="no_kk"
                                            class="form-control"
                                            placeholder="Masukkan 16 digit nomor KK" value="{{ old('no_kk') }}"
                                            inputmode="numeric" minlength="16" maxlength="16"
                                            pattern="[0-9]{16}" data-validation="no-kk" required>
                                        <small class="field-error text-danger d-block">
                                            @error('no_kk'){{ $message }}@enderror
                                        </small>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Hubungan Keluarga</label>
                                        <select name="hubungan_keluarga" class="form-select">
                                            <option value="Kepala Keluarga">Kepala Keluarga</option>
                                            <option value="Istri">Istri</option>
                                            <option value="Anak">Anak</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Upload Foto KTP</label>
                                        <input type="file" name="foto_ktp"
                                            class="form-control"
                                            accept=".jpg,.jpeg,.png,.pdf">
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Upload Foto KK</label>
                                        <input type="file" name="foto_kk"
                                            class="form-control"
                                            accept=".jpg,.jpeg,.png,.pdf">
                                    </div>
                                </div>
                            </div>
                        </div>
                {{-- ANGGOTA KELUARGA --}}
                <div id="form-pasangan" style="display: none;">
                            <h6 class="fw-bold mb-4">Identitas Pasangan</h6>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama Pasangan</label>
                                <input type="text" name="nama_pasangan"
                                    class="form-control" placeholder="Masukkan nama pasangan"
                                    value="{{ old('nama_pasangan') }}" data-validation="name"
                                    data-wajib-menikah>
                                <small class="field-error text-danger d-block">
                                    @error('nama_pasangan'){{ $message }}@enderror
                                </small>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">NIK Pasangan</label>
                                    <input type="text" name="nik_pasangan"
                                        class="form-control" placeholder="Masukkan 16 digit NIK pasangan"
                                        value="{{ old('nik_pasangan') }}" inputmode="numeric"
                                        maxlength="20" data-validation="nik" data-wajib-menikah>
                                    <small class="field-error text-danger d-block">
                                        @error('nik_pasangan'){{ $message }}@enderror
                                    </small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Tanggal Lahir Pasangan</label>
                                    <input type="date" name="tanggal_lahir_pasangan" id="tanggal_lahir_pasangan"
                                        class="form-control" max="{{ now()->subDay()->toDateString() }}"
                                        value="{{ old('tanggal_lahir_pasangan') }}" data-wajib-menikah>
                                    @error('tanggal_lahir_pasangan')
                                        <small class="text-danger d-block">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3" id="ktp-pasangan-wrapper" hidden>
                                <label class="form-label small fw-semibold">Upload KTP Pasangan (usia di atas 17 tahun)</label>
                                <input type="file" name="foto_ktp_pasangan" class="form-control"
                                    accept=".jpg,.jpeg,.png,.pdf">
                                <small class="field-error text-danger d-block">
                                    @error('foto_ktp_pasangan'){{ $message }}@enderror
                                </small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Pekerjaan Pasangan</label>
                                <input type="text" name="pekerjaan_pasangan"
                                    class="form-control" placeholder="Masukkan pekerjaan pasangan">
                            </div>
                </div>
                <hr>
                <h6 class="fw-bold mb-3">Data Anak</h6>
                <div id="daftar-anak">
                                @foreach(old('anak.nama', []) as $index => $namaAnak)
                                    <div class="border rounded-3 p-3 mb-3 data-anak">
                                        <div class="d-flex justify-content-between mb-3">
                                            <h6 class="fw-semibold mb-0">Anak {{ $loop->iteration }}</h6>
                                            <button type="button" class="btn btn-sm btn-outline-danger hapus-anak">Hapus</button>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Nama Anak</label>
                                            <input type="text" name="anak[nama][]" class="form-control"
                                                value="{{ $namaAnak }}" data-validation="name">
                                            <small class="field-error text-danger d-block">
                                                @error('anak.nama.'.$index){{ $message }}@enderror
                                            </small>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">NIK Anak</label>
                                            <input type="text" name="anak[nik][]" class="form-control"
                                                value="{{ old('anak.nik.'.$index) }}" inputmode="numeric"
                                                maxlength="20" data-validation="nik">
                                            <small class="field-error text-danger d-block">
                                                @error('anak.nik.'.$index){{ $message }}@enderror
                                            </small>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label small fw-semibold">Tanggal Lahir</label>
                                                <input type="date" name="anak[tanggal_lahir][]"
                                                    class="form-control" max="{{ now()->subDay()->toDateString() }}"
                                                    value="{{ old('anak.tanggal_lahir.'.$index) }}">
                                                @error('anak.tanggal_lahir.'.$index)
                                                    <small class="text-danger d-block">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-semibold">Jenis Kelamin</label>
                                                <select name="anak[jenis_kelamin][]" class="form-select">
                                                    <option value="">Pilih jenis kelamin</option>
                                                    @foreach(['Laki-laki', 'Perempuan'] as $jenisKelamin)
                                                        <option value="{{ $jenisKelamin }}" @selected(old('anak.jenis_kelamin.'.$index) === $jenisKelamin)>
                                                            {{ $jenisKelamin }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="mt-3 ktp-anak-wrapper" hidden>
                                        <label class="form-label small fw-semibold">Upload KTP Anak (usia minimal 17 tahun)</label>
                                            <input type="file" name="anak[foto_ktp][]" class="form-control"
                                                accept=".jpg,.jpeg,.png,.pdf" data-ktp-anak>
                                            <small class="field-error text-danger d-block">
                                                @error('anak.foto_ktp.'.$index){{ $message }}@enderror
                                            </small>
                                        </div>
                                    </div>
                                @endforeach
                </div>
                <button type="button" id="tambah-anak"
                    class="btn btn-outline-primary btn-sm w-100">
                    <i class="fa-solid fa-plus me-1"></i>
                    Tambah Data Anak
                </button>
                </div>
                </div>
                {{-- TOMBOL SIMPAN --}}
                <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4">
                    <a href="{{ route('data-warga') }}"
                        class="btn btn-light border px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i>
                        Simpan Data Warga
                    </button>
                </div>
            </form>
        </main>
    </div>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form');
    const statusPernikahan = document.getElementById('status_pernikahan');
    const formPasangan = document.getElementById('form-pasangan');
    const tanggalLahirPasangan = document.getElementById('tanggal_lahir_pasangan');
    const ktpPasangan = document.getElementById('ktp-pasangan-wrapper');
    const asalWarga = document.getElementById('asal_warga');
    const asalDaerah = document.getElementById('asal-daerah-wrapper');
    const daftarAnak = document.getElementById('daftar-anak');
    const tombolTambahAnak = document.getElementById('tambah-anak');

    function berusiaMinimal(tanggalLahir, umurMinimal) {
        if (!tanggalLahir) {
            return false;
        }

        const lahir = new Date(tanggalLahir + 'T00:00:00');
        const hariIni = new Date();
        let umur = hariIni.getFullYear() - lahir.getFullYear();
        const belumUlangTahun =
            hariIni.getMonth() < lahir.getMonth()
            || (hariIni.getMonth() === lahir.getMonth() && hariIni.getDate() < lahir.getDate());

        if (belumUlangTahun) {
            umur--;
        }

        return umur >= umurMinimal;
    }

    function aturInputKtp(tanggalLahir, pembungkus, umurMinimal) {
        const tampilkan = berusiaMinimal(tanggalLahir.value, umurMinimal);
        pembungkus.hidden = !tampilkan;

        if (!tampilkan) {
            const inputFile = pembungkus.querySelector('input[type="file"]');
            if (inputFile) {
                inputFile.value = '';
            }
        }
    }

    function aturFormPasangan() {
        const sudahMenikah = statusPernikahan.value === 'Menikah';
        formPasangan.style.display = sudahMenikah ? 'block' : 'none';

        formPasangan.querySelectorAll('[data-wajib-menikah]').forEach(function (input) {
            input.required = sudahMenikah;
        });

        if (sudahMenikah) {
            aturInputKtp(tanggalLahirPasangan, ktpPasangan, 18);
        } else {
            ktpPasangan.hidden = true;
            ktpPasangan.querySelector('input[type="file"]').value = '';
        }
    }

    function aturAsalDaerah() {
        const pendatang = asalWarga.value === 'Pendatang';
        asalDaerah.hidden = !pendatang;
        asalDaerah.querySelector('input').required = pendatang;
    }

    function tambahPesanValidasi(input) {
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

    form.querySelectorAll('[data-validation]').forEach(function (input) {
        input.addEventListener('input', function () {
            tambahPesanValidasi(input);
        });
        input.addEventListener('blur', function () {
            tambahPesanValidasi(input);
        });
    });

    statusPernikahan.addEventListener('change', aturFormPasangan);
    tanggalLahirPasangan.addEventListener('change', function () {
        aturInputKtp(tanggalLahirPasangan, ktpPasangan, 18);
    });
    asalWarga.addEventListener('change', aturAsalDaerah);

    function tambahFormAnak() {
        const nomorAnak = daftarAnak.querySelectorAll('.data-anak').length + 1;
        const isiFormAnak = `
            <div class="border rounded-3 p-3 mb-3 data-anak">
                <div class="d-flex justify-content-between mb-3">
                    <h6 class="fw-semibold mb-0">Anak ${nomorAnak}</h6>
                    <button type="button" class="btn btn-sm btn-outline-danger hapus-anak">Hapus</button>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Anak</label>
                    <input type="text" name="anak[nama][]" class="form-control" data-validation="name">
                    <small class="field-error text-danger d-block"></small>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">NIK Anak</label>
                    <input type="text" name="anak[nik][]" class="form-control"
                        inputmode="numeric" maxlength="20" data-validation="nik">
                    <small class="field-error text-danger d-block"></small>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Lahir</label>
                        <input type="date" name="anak[tanggal_lahir][]" class="form-control"
                            max="{{ now()->subDay()->toDateString() }}">
                        <small class="field-error text-danger d-block"></small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Jenis Kelamin</label>
                        <select name="anak[jenis_kelamin][]" class="form-select">
                            <option value="">Pilih jenis kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                </div>
                <div class="mt-3 ktp-anak-wrapper" hidden>
                    <label class="form-label small fw-semibold">Upload KTP Anak (usia minimal 17 tahun)</label>
                    <input type="file" name="anak[foto_ktp][]" class="form-control"
                        accept=".jpg,.jpeg,.png,.pdf" data-ktp-anak>
                    <small class="field-error text-danger d-block"></small>
                </div>
            </div>
        `;

        daftarAnak.insertAdjacentHTML('beforeend', isiFormAnak);
        aturWajibFieldAnak(daftarAnak.lastElementChild);
        daftarAnak.lastElementChild.querySelectorAll('[data-validation]').forEach(function (input) {
            input.addEventListener('input', function () {
                tambahPesanValidasi(input);
            });
            input.addEventListener('blur', function () {
                tambahPesanValidasi(input);
            });
        });
    }

    function aturWajibFieldAnak(formAnak) {
        const fields = [
            formAnak.querySelector('input[name="anak[nama][]"]'),
            formAnak.querySelector('input[name="anak[nik][]"]'),
            formAnak.querySelector('input[name="anak[tanggal_lahir][]"]'),
        ];
        const adaData = fields.some(function (input) {
            return input.value.trim() !== '';
        });

        fields.forEach(function (input) {
            input.required = adaData;
        });
    }

    tombolTambahAnak.addEventListener('click', tambahFormAnak);

    daftarAnak.addEventListener('click', function (event) {
        const tombolHapus = event.target.closest('.hapus-anak');
        if (tombolHapus) {
            tombolHapus.closest('.data-anak').remove();
        }
    });

    daftarAnak.addEventListener('change', function (event) {
        if (event.target.matches('input[name="anak[tanggal_lahir][]"]')) {
            const formAnak = event.target.closest('.data-anak');
            aturInputKtp(event.target, formAnak.querySelector('.ktp-anak-wrapper'), 17);
            aturWajibFieldAnak(formAnak);
        }
    });

    daftarAnak.addEventListener('input', function (event) {
        if (event.target.matches('input[name="anak[nama][]"], input[name="anak[nik][]"]')) {
            aturWajibFieldAnak(event.target.closest('.data-anak'));
        }
    });

    aturFormPasangan();
    aturAsalDaerah();
    daftarAnak.querySelectorAll('input[name="anak[tanggal_lahir][]"]').forEach(function (tanggalLahir) {
        const formAnak = tanggalLahir.closest('.data-anak');
        aturInputKtp(tanggalLahir, formAnak.querySelector('.ktp-anak-wrapper'), 17);
        aturWajibFieldAnak(formAnak);
    });
});
</script>
@endpush
