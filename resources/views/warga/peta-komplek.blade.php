@extends('layouts.app')

@section('title', 'Dashboard - SIK RT 04/11')
@section('page-heading', 'Peta Komplek')

@section('content')

<div class="container-fluid p-4">

    {{-- Header halaman --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Peta Komplek</h4>
        <p class="text-secondary mb-0">
            Lihat lokasi rumah dan persebaran warga RT 04/11.
        </p>
    </div>

    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-primary-subtle text-primary rounded-3 p-3">
                        <i class="fas fa-users fa-lg"></i>
                    </div>
                    <div>
                        <div class="text-secondary small">Total Warga</div>
                        <h4 class="fw-bold mb-0">{{ $lokasiRumah->sum(fn ($rumah) => $rumah['warga']->count()) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-success-subtle text-success rounded-3 p-3">
                        <i class="fas fa-house fa-lg"></i>
                    </div>
                    <div>
                        <div class="text-secondary small">Total Rumah</div>
                        <h4 class="fw-bold mb-0">{{ $lokasiRumah->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-warning-subtle text-warning rounded-3 p-3">
                        <i class="fas fa-map-marked-alt fa-lg"></i>
                    </div>
                    <div>
                        <div class="text-secondary small">Jumlah Komplek</div>
                        <h4 class="fw-bold mb-0">{{ $lokasiRumah->pluck('komplek')->filter()->unique()->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Konten peta --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">

            <div class="d-flex flex-wrap justify-content-between
                        align-items-center gap-3 mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Lokasi Rumah Warga</h5>
                    <p class="text-secondary small mb-0">
                        Cari warga atau pilih komplek untuk melihat lokasi.
                    </p>
                </div>

                <button type="button" class="btn btn-primary"
                        onclick="map.invalidateSize()">
                    <i class="fas fa-expand me-2"></i>Perbarui Peta
                </button>
            </div>

            {{-- Pencarian dan filter --}}
            <div class="row g-3 mb-3">

                <div class="col-12 col-lg-6">
                    <label for="searchWarga" class="form-label small fw-semibold">
                        Cari Nama Warga
                    </label>
                    <input type="text" id="searchWarga" class="form-control"
                        placeholder="Masukkan nama warga..."
                        value="{{ $wargaTerpilih?->nama }}">
                </div>

                <div class="col-12 col-lg-6">
                    <label for="filterKomplek" class="form-label small fw-semibold">
                        Pilih Komplek
                    </label>
                    <select id="filterKomplek" class="form-select">
                        <option value="Semua" @selected(!$wargaTerpilih)>Semua Komplek</option>
                        <option value="E1" @selected($wargaTerpilih?->keluarga?->rumah?->komplek?->nama_komplek === 'E1')>Komplek E1</option>
                        <option value="E2" @selected($wargaTerpilih?->keluarga?->rumah?->komplek?->nama_komplek === 'E2')>Komplek E2</option>
                        <option value="E3" @selected($wargaTerpilih?->keluarga?->rumah?->komplek?->nama_komplek === 'E3')>Komplek E3</option>
                    </select>
                </div>

            </div>
            <div id="statusPencarianPeta" class="small text-secondary mb-3" aria-live="polite"></div>

            {{-- Peta --}}
            <div id="mapKomplek" class="map-frame">
            </div>

            {{-- Legenda --}}
            <div class="d-flex flex-wrap gap-4 mt-3 small text-secondary">
                <span>
                    <i class="fas fa-location-dot text-primary me-1"></i>
                    Komplek E1
                </span>
                <span>
                    <i class="fas fa-location-dot text-success me-1"></i>
                    Komplek E2
                </span>
                <span>
                    <i class="fas fa-location-dot text-warning me-1"></i>
                    Komplek E3
                </span>
            </div>

            @if ($wargaTerpilih && !$wargaTerpilih->keluarga?->rumah?->latitude)
                <div class="alert alert-warning small mt-3 mb-0">
                    Koordinat rumah {{ $wargaTerpilih->keluarga?->rumah?->nomor_rumah ?? '' }} belum tersedia.
                    Peta hanya dapat menampilkan lokasi rumah setelah koordinat rumah disimpan.
                    @if ($isAdmin)
                        @php
                            $alamatPeta = collect([
                                $wargaTerpilih->alamat,
                                $wargaTerpilih->keluarga?->rumah?->alamat,
                                $wargaTerpilih->keluarga?->rumah?->komplek?->nama_komplek,
                                $wargaTerpilih->keluarga?->rumah?->nomor_rumah,
                                'RT 04 RW 11',
                            ])->filter()->implode(', ');
                        @endphp
                        @if ($alamatPeta !== '')
                            <a class="alert-link ms-1" target="_blank" rel="noopener"
                                href="https://www.google.com/maps/search/?api=1&query={{ urlencode($alamatPeta) }}">
                                Cari alamat ini di Google Maps
                            </a>
                        @endif
                    @endif
                </div>
            @elseif ($lokasiRumah->filter(fn ($rumah) => $rumah['latitude'] !== null && $rumah['longitude'] !== null)->isEmpty())
                <div class="alert alert-info small mt-3 mb-0">
                    Koordinat rumah belum dimasukkan. Peta belum dapat menampilkan marker lokasi rumah yang akurat.
                </div>
            @endif

        </div>
    </div>

</div>

{{-- Leaflet --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // @json mengubah data PHP dari controller menjadi data JavaScript.
    const rumahWarga = @json($lokasiRumah);
    const rumahTerpilihId = @json($rumahTerpilihId);
    const rumahAwal = rumahWarga.find(rumah => Number(rumah.id) === Number(rumahTerpilihId));

    // Titik polygon ditulis dengan urutan [latitude, longitude].
    const batasKomplek = [
        [-6.731781, 106.807854],
        [-6.732536, 106.807453],
        [-6.733186, 106.808553],
        [-6.732398, 106.808988]
    ];

    // Buat batas peta dari polygon dan batasi area yang dapat digeser pengguna.
    const boundsKomplek = L.latLngBounds(batasKomplek);
    const map = L.map('mapKomplek', {
        maxBounds: boundsKomplek.pad(0.5),
        maxBoundsViscosity: 0.8
    });

    // Atur posisi dan zoom awal agar seluruh polygon terlihat.
    map.fitBounds(boundsKomplek, { padding: [20, 20], maxZoom: 18 });

    // Tambahkan layer citra satelit sebagai latar peta.
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri — Source: Esri, Maxar, Earthstar Geographics, and the GIS User Community',
        maxZoom: 19
    }).addTo(map);

    // Gambar batas komplek di atas layer peta.
    L.polygon(batasKomplek, {
        color: '#0d6efd',
        weight: 3,
        fillColor: '#0d6efd',
        fillOpacity: 0.12,
        interactive: false
    }).addTo(map);

    const markerLayer = L.layerGroup().addTo(map);
    const statusPencarian = document.getElementById('statusPencarianPeta');

    function tampilkanWarga() {
        // Hapus marker sebelumnya sebelum menampilkan hasil filter terbaru.
        markerLayer.clearLayers();

        const namaCari = document.getElementById('searchWarga')
            .value.toLowerCase().trim();

        const komplekDipilih = document.getElementById('filterKomplek')
            .value;

        // Pilih rumah yang nama penghuninya dan kompleknya cocok dengan input.
        const hasilCari = rumahWarga.filter(rumah => {
            const cocokNama = namaCari === ''
                || rumah.warga.some(nama => nama.toLowerCase().includes(namaCari));
            const cocokKomplek = komplekDipilih === 'Semua'
                || rumah.komplek === komplekDipilih;

            return cocokNama && cocokKomplek;
        });

        // Hanya gunakan rumah yang memiliki latitude dan longitude berupa angka valid.
        const rumahBerkoordinat = hasilCari.filter(rumah =>
            rumah.latitude !== null && rumah.longitude !== null
            && Number.isFinite(Number(rumah.latitude))
            && Number.isFinite(Number(rumah.longitude))
        );
        const markerHasil = [];

        rumahBerkoordinat.forEach(rumah => {
                // Warna marker dibedakan berdasarkan kode komplek.
                const marker = L.circleMarker([Number(rumah.latitude), Number(rumah.longitude)], {
                    radius: 9,
                    color: rumah.komplek === 'E1' ? 'blue' : (rumah.komplek === 'E2' ? 'green' : 'orange'),
                    fillColor: rumah.komplek === 'E1' ? 'blue' : (rumah.komplek === 'E2' ? 'green' : 'orange'),
                    fillOpacity: 0.9,
                    weight: 2
                })
                // Susun popup dengan elemen teks agar nama penghuni tidak diperlakukan sebagai HTML.
                .bindPopup((() => {
                    const popup = document.createElement('div');
                    const nama = document.createElement('strong');
                    nama.textContent = rumah.warga.join(', ');
                    popup.append(nama, document.createElement('br'));
                    popup.append(`Komplek ${rumah.komplek ?? '-'} — Rumah ${rumah.nomor ?? '-'}`);
                    if (rumah.alamat) {
                        popup.append(document.createElement('br'), rumah.alamat);
                    }
                    return popup;
                })()).addTo(markerLayer);
                markerHasil.push(marker);

                // Jika halaman dibuka dengan ?warga=id, buka popup rumah warga tersebut.
                if (Number(rumah.id) === Number(rumahTerpilihId)) {
                    marker.openPopup();
                }
            });

        if (namaCari !== '' || komplekDipilih !== 'Semua') {
            if (markerHasil.length === 1) {
                // Satu hasil: arahkan peta langsung ke marker tersebut.
                map.flyTo(markerHasil[0].getLatLng(), 18, { duration: 0.8 });
                markerHasil[0].openPopup();
            } else if (markerHasil.length > 1) {
                // Banyak hasil: sesuaikan tampilan agar semua marker terlihat.
                map.flyToBounds(L.featureGroup(markerHasil).getBounds().pad(0.2), {
                    duration: 0.8,
                    maxZoom: 17
                });
            }

            if (hasilCari.length === 0) {
                statusPencarian.textContent = 'Warga tidak ditemukan di komplek yang dipilih.';
                statusPencarian.className = 'small text-warning mb-3';
            } else if (markerHasil.length === 0) {
                statusPencarian.textContent = 'Warga ditemukan, tetapi koordinat rumah belum tersedia.';
                statusPencarian.className = 'small text-warning mb-3';
            } else {
                statusPencarian.textContent = `${markerHasil.length} lokasi rumah ditemukan dan ditampilkan pada peta.`;
                statusPencarian.className = 'small text-success mb-3';
            }
        } else {
            statusPencarian.textContent = '';
            statusPencarian.className = 'small text-secondary mb-3';
        }
    }

    // Perbarui marker saat teks pencarian atau pilihan komplek berubah.
    document.getElementById('searchWarga')
        .addEventListener('input', tampilkanWarga);

    document.getElementById('filterKomplek')
        .addEventListener('change', tampilkanWarga);

    tampilkanWarga();

    // Hitung ulang ukuran peta setelah layout halaman selesai ditampilkan.
    setTimeout(() => map.invalidateSize(), 300);
</script>

@endsection
