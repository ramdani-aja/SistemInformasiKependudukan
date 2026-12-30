@extends('layouts.app')

@section('title', 'Lengkapi Data Keluarga - SIK RT 04/11')
@section('page-heading', 'Lengkapi Data Keluarga')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <a href="{{ route('warga.dashboard') }}" class="sik-back-link">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Dashboard Warga</span>
        </a>
    </div>

    <div class="sik-page-header">
        <div>
            <span class="sik-eyebrow">
                <i class="bi bi-card-checklist"></i>Pendataan Mandiri
            </span>
            <h2 class="sik-page-title">Formulir Pelengkapan Data Keluarga</h2>
            <p class="sik-page-subtitle">Lengkapi data anggota keluarga, upload dokumen Kartu Keluarga (KK), serta KTP masing-masing anggota keluarga (Ayah, Ibu, Anak).</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div class="fw-semibold mb-1">Periksa kembali data yang diinput:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('warga.lengkapi-data.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- KEPALA KELUARGA --}}
        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <div class="sik-icon-box-sm bg-primary-subtle text-primary fw-bold">1</div>
                    <div>
                        <h5 class="fw-bold mb-0">Data Kepala Keluarga (Ayah)</h5>
                        <small class="text-secondary">Identitas utama kepala keluarga beserta dokumen KTP.</small>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="kepala[nama]" class="form-control" value="{{ old('kepala.nama', $kepalaKeluarga->nama ?? '') }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">NIK (16 Digit)</label>
                        <input type="text" name="kepala[nik]" class="form-control" value="{{ old('kepala.nik', $kepalaKeluarga->nik ?? '') }}" maxlength="16" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tempat Lahir</label>
                        <input type="text" name="kepala[tempat_lahir]" class="form-control" value="{{ old('kepala.tempat_lahir', $kepalaKeluarga->tempat_lahir ?? '') }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Lahir</label>
                        <input type="date" name="kepala[tanggal_lahir]" class="form-control" value="{{ old('kepala.tanggal_lahir', optional($kepalaKeluarga?->tanggal_lahir)->format('Y-m-d')) }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Jenis Kelamin</label>
                        <select name="kepala[jenis_kelamin]" class="form-select">
                            <option value="Laki-laki" selected>Laki-laki</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Agama</label>
                        <select name="kepala[agama]" class="form-select">
                            <option value="">Pilih agama</option>
                            @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                                <option value="{{ $agama }}" @selected(old('kepala.agama', $kepalaKeluarga?->agama) === $agama)>{{ $agama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nomor Handphone</label>
                        <input type="text" name="kepala[no_hp]" class="form-control" value="{{ old('kepala.no_hp', $kepalaKeluarga->no_hp ?? '') }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Status Pernikahan</label>
                        <select name="kepala[status_nikah]" id="status_nikah" class="form-select">
                            <option value="Menikah" @selected(old('kepala.status_nikah', $kepalaKeluarga?->status_nikah) === 'Menikah')>Menikah</option>
                            <option value="Belum Menikah" @selected(old('kepala.status_nikah', $kepalaKeluarga?->status_nikah) === 'Belum Menikah')>Belum Menikah</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <label class="form-label small fw-semibold">Upload KTP Kepala Keluarga (Ayah)</label>
                            <input type="file" name="kepala[foto_ktp]" class="form-control" accept="image/*,.pdf">
                            <small class="text-secondary d-block mt-1">Format: JPG, PNG, PDF (Maks. 2MB)</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- PASANGAN / IBU --}}
        <div id="section-pasangan" class="card mb-4" style="display: none;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <div class="sik-icon-box-sm bg-success-subtle text-success fw-bold">2</div>
                    <div>
                        <h5 class="fw-bold mb-0">Identitas Pasangan (Ibu / Istri)</h5>
                        <small class="text-secondary">Data diri pasangan yang tercatat dalam Kartu Keluarga.</small>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nama Lengkap Pasangan</label>
                        <input type="text" name="pasangan[nama]" class="form-control" value="{{ old('pasangan.nama', $pasangan?->nama ?? '') }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">NIK Pasangan (16 Digit)</label>
                        <input type="text" name="pasangan[nik]" class="form-control" value="{{ old('pasangan.nik', $pasangan?->nik ?? '') }}" maxlength="16">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tempat Lahir</label>
                        <input type="text" name="pasangan[tempat_lahir]" class="form-control" value="{{ old('pasangan.tempat_lahir', $pasangan?->tempat_lahir ?? '') }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Lahir</label>
                        <input type="date" name="pasangan[tanggal_lahir]" class="form-control" value="{{ old('pasangan.tanggal_lahir', optional($pasangan?->tanggal_lahir)->format('Y-m-d')) }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Jenis Kelamin</label>
                        <select name="pasangan[jenis_kelamin]" class="form-select">
                            <option value="Perempuan" selected>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Agama</label>
                        <select name="pasangan[agama]" class="form-select">
                            <option value="">Pilih agama</option>
                            @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                                <option value="{{ $agama }}" @selected(old('pasangan.agama', $pasangan?->agama) === $agama)>{{ $agama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <label class="form-label small fw-semibold">Upload KTP Pasangan (Ibu)</label>
                            <input type="file" name="pasangan[foto_ktp]" class="form-control" accept="image/*,.pdf">
                            <small class="text-secondary d-block mt-1">Format: JPG, PNG, PDF (Maks. 2MB)</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ANAK --}}
        <div id="section-anak" class="card mb-4" style="display: none;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <div class="sik-icon-box-sm bg-warning-subtle text-warning fw-bold">3</div>
                    <div>
                        <h5 class="fw-bold mb-0">Data Anak</h5>
                        <small class="text-secondary">Tambahkan data anak apabila terdapat anak dalam keluarga.</small>
                    </div>
                </div>
                <div id="daftar-anak">
                    @php $anakList = old('anak', $anak ?? []); @endphp
                    @foreach($anakList as $index => $item)
                        <div class="border rounded-3 p-3 mb-3 bg-light-subtle anak-item">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0">Anak #{{ $index + 1 }}</h6>
                                <button type="button" class="btn btn-sm btn-outline-danger hapus-anak">Hapus</button>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Nama Anak</label>
                                    <input type="text" name="anak[{{ $index }}][nama]" class="form-control" value="{{ $item['nama'] ?? '' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">NIK Anak</label>
                                    <input type="text" name="anak[{{ $index }}][nik]" class="form-control" value="{{ $item['nik'] ?? '' }}" maxlength="16">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Tanggal Lahir</label>
                                    <input type="date" name="anak[{{ $index }}][tanggal_lahir]" class="form-control" value="{{ $item['tanggal_lahir'] ?? '' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Jenis Kelamin</label>
                                    <select name="anak[{{ $index }}][jenis_kelamin]" class="form-select">
                                        <option value="">Pilih jenis kelamin</option>
                                        <option value="Laki-laki" @selected(($item['jenis_kelamin'] ?? '') === 'Laki-laki')>Laki-laki</option>
                                        <option value="Perempuan" @selected(($item['jenis_kelamin'] ?? '') === 'Perempuan')>Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Upload KTP / KIA / Akta Anak (Opsional)</label>
                                    <input type="file" name="anak[{{ $index }}][foto_ktp]" class="form-control" accept="image/*,.pdf">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" id="tambah-anak" class="btn btn-outline-primary btn-sm mt-2">
                    <i class="fa-solid fa-plus"></i>Tambah Data Anak
                </button>
            </div>
        </div>

        {{-- UPLOAD KARTU KELUARGA (KK) --}}
        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <div class="sik-icon-box-sm bg-info-subtle text-info fw-bold">4</div>
                    <div>
                        <h5 class="fw-bold mb-0">Dokumen Kartu Keluarga (KK)</h5>
                        <small class="text-secondary">Unggah foto atau scan Kartu Keluarga resmi.</small>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <label class="form-label small fw-semibold">Upload Foto / Scan Kartu Keluarga (KK)</label>
                            <input type="file" name="foto_kk" class="form-control" accept="image/*,.pdf">
                            <small class="text-secondary d-block mt-1">Format: JPG, PNG, PDF (Maks. 2MB)</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('warga.dashboard') }}" class="btn btn-light border px-4">Batal</a>
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-send"></i>Ajukan Data ke Admin RT
            </button>
        </div>
    </form>
</div>

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const statusNikah = document.getElementById('status_nikah');
    const sectionPasangan = document.getElementById('section-pasangan');
    const sectionAnak = document.getElementById('section-anak');
    const tombolTambahAnak = document.getElementById('tambah-anak');
    const daftarAnak = document.getElementById('daftar-anak');

    function toggleKeluarga() {
        if (statusNikah.value === 'Menikah') {
            sectionPasangan.style.display = 'block';
            sectionAnak.style.display = 'block';
        } else {
            sectionPasangan.style.display = 'none';
            sectionAnak.style.display = 'none';
        }
    }

    toggleKeluarga();
    statusNikah.addEventListener('change', toggleKeluarga);

    let anakIndex = {{ count($anakList ?? []) }};
    tombolTambahAnak.addEventListener('click', function () {
        anakIndex++;
        daftarAnak.insertAdjacentHTML('beforeend', `
            <div class="border rounded-3 p-3 mb-3 bg-light-subtle anak-item">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Anak #${anakIndex}</h6>
                    <button type="button" class="btn btn-sm btn-outline-danger hapus-anak">Hapus</button>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Anak</label>
                        <input type="text" name="anak[${anakIndex}][nama]" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">NIK Anak</label>
                        <input type="text" name="anak[${anakIndex}][nik]" class="form-control" maxlength="16">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Lahir</label>
                        <input type="date" name="anak[${anakIndex}][tanggal_lahir]" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Jenis Kelamin</label>
                        <select name="anak[${anakIndex}][jenis_kelamin]" class="form-select">
                            <option value="">Pilih jenis kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Upload KTP / KIA / Akta Anak (Opsional)</label>
                        <input type="file" name="anak[${anakIndex}][foto_ktp]" class="form-control" accept="image/*,.pdf">
                    </div>
                </div>
            </div>
        `);
    });

    daftarAnak.addEventListener('click', function (e) {
        if (e.target.classList.contains('hapus-anak')) {
            e.target.closest('.anak-item').remove();
        }
    });
});
</script>
@endpush
@endsection
