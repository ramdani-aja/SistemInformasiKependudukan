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
                        <h4 class="fw-bold mb-0">{{ $totalWarga }}</h4>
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
                        <h4 class="fw-bold mb-0">{{ count($lokasiRumah) }}</h4>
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
                        <h4 class="fw-bold mb-0">{{ $jumlahKomplek }}</h4>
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
                        value="{{ $namaWargaTerpilih }}">
                </div>

                <div class="col-12 col-lg-6">
                    <label for="filterKomplek" class="form-label small fw-semibold">
                        Pilih Komplek
                    </label>
                    <select id="filterKomplek" class="form-select">
                        <option value="Semua" @if($filterKomplekTerpilih === 'Semua') selected @endif>Semua Komplek</option>
                        <option value="E1" @if($filterKomplekTerpilih === 'E1') selected @endif>Komplek E1</option>
                        <option value="E2" @if($filterKomplekTerpilih === 'E2') selected @endif>Komplek E2</option>
                        <option value="E3" @if($filterKomplekTerpilih === 'E3') selected @endif>Komplek E3</option>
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

            @if ($wargaTerpilih && (!$rumahTerpilih || !$rumahTerpilih->latitude))
                <div class="alert alert-warning small mt-3 mb-0">
                    Koordinat rumah {{ $rumahTerpilih ? $rumahTerpilih->nomor_rumah : '' }} belum tersedia.
                    Peta hanya dapat menampilkan lokasi rumah setelah koordinat rumah disimpan.
                    @if ($isAdmin && $alamatPeta !== '')
                        <a class="alert-link ms-1" target="_blank" rel="noopener"
                            href="https://www.google.com/maps/search/?api=1&query={{ urlencode($alamatPeta) }}">
                            Cari alamat ini di Google Maps
                        </a>
                    @endif
                </div>
            @elseif (!$adaRumahBerkoordinat)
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
    const rumahWarga = @json($lokasiRumah);
    const rumahTerpilihId = @json($rumahTerpilihId);
    const konfigurasiPeta = @json($konfigurasiPeta);

    // const batasKomplek = [
    //     [-6.731781, 106.807854],
    //     [-6.732536, 106.807453],
    //     [-6.733186, 106.808553],
    //     [-6.732398, 106.808988]
    // ];

    // Menyimpan konfigurasi peta berdasarkan nama komplek.
    const petaKomplek = {};

    konfigurasiPeta.forEach(peta => {
        if (!peta.nama_komplek) return;

        const batasArea = Array.isArray(peta.batas_area)
            ? peta.batas_area.map(titik => [
                Number(titik[0]),
                Number(titik[1])
            ])
            : [];

        petaKomplek[peta.nama_komplek] = {
            center: [
                Number(peta.center_latitude),
                Number(peta.center_longitude)
            ],
            zoom: Number(peta.zoom_level),
            batas: batasArea
        };
    });

    // Mengambil seluruh batas wilayah komplek yang tersedia.
    const semuaBatas = Object.values(petaKomplek)
        .filter(peta => peta.batas.length >= 3)
        .flatMap(peta => peta.batas);

    // Membuat batas keseluruhan wilayah peta.
    const boundsSemuaKomplek = semuaBatas.length
        ? L.latLngBounds(semuaBatas)
        : null;

    // Menyiapkan pengaturan awal peta.
    const opsiPeta = {};

    if (boundsSemuaKomplek) {
        opsiPeta.maxBounds = boundsSemuaKomplek.pad(0.5);
        opsiPeta.maxBoundsViscosity = 0.8;
    }

    const map = L.map('mapKomplek', opsiPeta);

    // Menentukan tampilan awal peta.
    if (boundsSemuaKomplek) {
        map.fitBounds(boundsSemuaKomplek, {
            padding: [20, 20],
            maxZoom: 18
        });
    } else {
        map.setView([0, 0], 2);
    }

    // Menambahkan layer citra satelit.
    L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        {
            attribution: 'Tiles &copy; Esri — Source: Esri, Maxar, Earthstar Geographics, and the GIS User Community',
            maxZoom: 19
        }
    ).addTo(map);

    // Menampilkan polygon setiap komplek.
    const polygonLayer = L.layerGroup().addTo(map);

    Object.entries(petaKomplek).forEach(([namaKomplek, peta]) => {
        if (peta.batas.length < 3) return;

        L.polygon(peta.batas, {
            color: '#0d6efd',
            weight: 3,
            fillColor: '#0d6efd',
            fillOpacity: 0.12,
            interactive: false
        }).addTo(polygonLayer);
    });

    const markerLayer = L.layerGroup().addTo(map);

    const statusPencarian = document.getElementById(
        'statusPencarianPeta'
    );

    // Mengarahkan peta ke komplek yang dipilih.
    function fokusKomplek(namaKomplek) {
        const peta = petaKomplek[namaKomplek];

        if (!peta) return;

        if (peta.batas.length >= 3) {
            const bounds = L.latLngBounds(peta.batas);

            map.flyToBounds(bounds.pad(0.2), {
                duration: 0.8,
                maxZoom: 18
            });
        } else if (
            Number.isFinite(peta.center[0]) &&
            Number.isFinite(peta.center[1])
        ) {
            map.flyTo(peta.center, peta.zoom || 17, {
                duration: 0.8
            });
        }
    }

    function tampilkanWarga() {
        // Menghapus marker sebelumnya.
        markerLayer.clearLayers();

        const namaCari = document.getElementById('searchWarga')
            .value.toLowerCase().trim();

        const komplekDipilih = document.getElementById('filterKomplek')
            .value;

        // Memfilter rumah berdasarkan nama warga dan komplek.
        const hasilCari = rumahWarga.filter(rumah => {
            const cocokNama = namaCari === ''
                || rumah.warga.some(nama =>
                    nama.toLowerCase().includes(namaCari)
                );

            const cocokKomplek = komplekDipilih === 'Semua'
                || rumah.komplek === komplekDipilih;

            return cocokNama && cocokKomplek;
        });

        // Memastikan koordinat rumah valid.
        const rumahBerkoordinat = hasilCari.filter(rumah =>
            rumah.latitude !== null &&
            rumah.longitude !== null &&
            Number.isFinite(Number(rumah.latitude)) &&
            Number.isFinite(Number(rumah.longitude))
        );

        const markerHasil = [];

        rumahBerkoordinat.forEach(rumah => {
            // Menentukan warna marker berdasarkan komplek.
            const warna = rumah.komplek === 'E1'
                ? 'blue'
                : rumah.komplek === 'E2'
                    ? 'green'
                    : 'orange';

            const marker = L.circleMarker(
                [
                    Number(rumah.latitude),
                    Number(rumah.longitude)
                ],
                {
                    radius: 9,
                    color: warna,
                    fillColor: warna,
                    fillOpacity: 0.9,
                    weight: 2
                }
            );

            // Membuat popup informasi rumah.
            const popup = document.createElement('div');
            const nama = document.createElement('strong');

            nama.textContent = rumah.warga.join(', ');

            popup.append(nama, document.createElement('br'));

            popup.append(
                `Komplek ${rumah.komplek ?? '-'} — Rumah ${rumah.nomor ?? '-'}`
            );

            if (rumah.alamat) {
                popup.append(
                    document.createElement('br'),
                    rumah.alamat
                );
            }

            marker.bindPopup(popup).addTo(markerLayer);

            markerHasil.push(marker);

            // Membuka popup jika rumah merupakan rumah warga terpilih.
            if (Number(rumah.id) === Number(rumahTerpilihId)) {
                marker.openPopup();
            }
        });

        // Mengatur tampilan berdasarkan hasil pencarian.
        if (namaCari !== '' || komplekDipilih !== 'Semua') {
            if (markerHasil.length === 1) {
                map.flyTo(
                    markerHasil[0].getLatLng(),
                    18,
                    { duration: 0.8 }
                );

                markerHasil[0].openPopup();

            } else if (markerHasil.length > 1) {
                map.flyToBounds(
                    L.featureGroup(markerHasil).getBounds().pad(0.2),
                    {
                        duration: 0.8,
                        maxZoom: 17
                    }
                );

            } else if (namaCari === '' && komplekDipilih !== 'Semua') {
                fokusKomplek(komplekDipilih);
            }

            // Menampilkan status pencarian.
            if (hasilCari.length === 0) {
                statusPencarian.textContent =
                    'Warga tidak ditemukan di komplek yang dipilih.';

                statusPencarian.className =
                    'small text-warning mb-3';

            } else if (markerHasil.length === 0) {
                statusPencarian.textContent =
                    'Warga ditemukan, tetapi koordinat rumah belum tersedia.';

                statusPencarian.className =
                    'small text-warning mb-3';

            } else {
                statusPencarian.textContent =
                    `${markerHasil.length} lokasi rumah ditemukan dan ditampilkan pada peta.`;

                statusPencarian.className =
                    'small text-success mb-3';
            }

        } else {
            statusPencarian.textContent = '';
            statusPencarian.className =
                'small text-secondary mb-3';

            // Kembali menampilkan seluruh wilayah komplek.
            if (boundsSemuaKomplek) {
                map.flyToBounds(boundsSemuaKomplek, {
                    padding: [20, 20],
                    maxZoom: 18,
                    duration: 0.8
                });
            }
        }
    }

    // Menjalankan pencarian ketika nama warga berubah.
    document.getElementById('searchWarga')
        .addEventListener('input', tampilkanWarga);

    // Menjalankan filter ketika komplek berubah.
    document.getElementById('filterKomplek')
        .addEventListener('change', tampilkanWarga);

    // Menampilkan data pertama kali.
    tampilkanWarga();

    // Memperbarui ukuran peta setelah halaman selesai ditampilkan.
    setTimeout(() => map.invalidateSize(), 300);
</script>


@endsection
