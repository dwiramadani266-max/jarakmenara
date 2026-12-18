<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GIS Map | Analisis Jarak & Menara Telekomunikasi Tulungagung</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    @stack('styles')
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        'navy-dark': '#0f1738',
                        'navy-primary': '#1e2a78',
                        'navy-light': '#3d4fb0',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        #main-container {
            height: calc(100vh - 80px);
        }

        /* Leaflet popup customization */
        .leaflet-popup-content-wrapper {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(4px);
            border-radius: 8px;
            padding: 4px 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            max-width: 140px;
        }

        .leaflet-popup-content {
            font-size: 11px;
            font-weight: 600;
            color: #1e2a78;
            margin: 4px;
            text-align: center;
        }

        .jarak-label {
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            color: #1e2a78;
            background: white;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
            border: 1px solid #cbd5e1;
            pointer-events: none;
            white-space: nowrap;
            text-align: center;
        }

        .provider-label {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 600;
            color: #0f172a;
            padding: 2px 6px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        /* Radius selector pill styling */
        .radius-pill {
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .radius-pill.active {
            background-color: #1e2a78;
            color: white;
            border-color: #1e2a78;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800 antialiased flex flex-col h-full overflow-hidden">

    <!-- Navbar Shared Layout -->
    @include('layouts.navbar')

    <!-- Map and Detail Panel Container -->
    <div id="main-container" class="flex flex-col md:flex-row flex-grow w-full relative overflow-hidden">
        <!-- Map Canvas -->
        <div id="map" class="flex-grow h-full z-0 w-full"></div>

        <!-- Detail Panel Sidebar Card -->
        <div id="detail" class="w-full md:w-[400px] lg:w-[430px] bg-white border-l border-slate-200 shadow-2xl flex flex-col h-full z-10 flex-shrink-0">
            <!-- Header Panel -->
            <div class="bg-gradient-to-r from-[#0d1544] to-[#1e2a78] text-white px-5 py-4 flex items-center justify-between shadow-md flex-shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-blue-300">
                        <i class="fas fa-radar text-base"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base tracking-wide text-white">Analisis Jarak Menara</h3>
                        <p class="text-xs text-blue-200/80">Cari Menara Terdekat & Radius</p>
                    </div>
                </div>
                @auth
                @if(auth()->user()->role === 'admin')
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                    <i class="fas fa-shield-alt mr-1"></i> Admin
                </span>
                @endif
                @endauth
            </div>

            <!-- Scrollable Content -->
            <div class="flex-1 overflow-y-auto p-5 space-y-4">
                <!-- Form Analisis Jarak & Radius -->
                <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-4 shadow-sm space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200/60">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-crosshairs text-[#1e2a78] text-sm"></i>
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-700">Titik Acuan Koordinat</span>
                        </div>
                        <span class="text-[11px] text-blue-600 font-medium">Bisa klik peta langsung</span>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label for="latInput" class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1">
                                Latitude
                            </label>
                            <input type="number" id="latInput" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#1e2a78] text-xs font-mono text-slate-800 bg-white outline-none" placeholder="-8.0646" step="any">
                        </div>

                        <div>
                            <label for="lngInput" class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1">
                                Longitude
                            </label>
                            <input type="number" id="lngInput" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#1e2a78] text-xs font-mono text-slate-800 bg-white outline-none" placeholder="111.9000" step="any">
                        </div>
                    </div>

                    <!-- Radius Selector -->
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1.5 flex items-center justify-between">
                            <span>Pilih Radius Analisis:</span>
                            <span id="radiusLabelValue" class="text-blue-700 font-bold">1 km (1.000 m)</span>
                        </label>
                        <div class="grid grid-cols-4 gap-1.5 mb-2">
                            <button type="button" onclick="selectRadiusPreset(500, this)" class="radius-pill text-xs font-medium py-1.5 px-2 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 text-center">
                                500 m
                            </button>
                            <button type="button" onclick="selectRadiusPreset(1000, this)" class="radius-pill active text-xs font-medium py-1.5 px-2 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 text-center">
                                1 km
                            </button>
                            <button type="button" onclick="selectRadiusPreset(2000, this)" class="radius-pill text-xs font-medium py-1.5 px-2 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 text-center">
                                2 km
                            </button>
                            <button type="button" onclick="selectRadiusPreset('custom', this)" class="radius-pill text-xs font-medium py-1.5 px-2 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 text-center">
                                Bebas
                            </button>
                        </div>

                        <!-- Custom Radius Input (hidden by default) -->
                        <div id="customRadiusWrapper" class="hidden mt-2">
                            <div class="flex items-center gap-2">
                                <input type="number" id="customRadiusInput" min="10" max="100000" step="10" value="1000" class="flex-1 px-3 py-1.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#1e2a78] text-xs font-mono text-slate-800 bg-white outline-none" placeholder="Masukkan meter (misal: 750)">
                                <span class="text-xs text-slate-500 font-semibold">meter</span>
                            </div>
                        </div>
                    </div>

                    @auth
                    @if(auth()->user()->role === 'admin')
                    <!-- Mode Cek Lokasi Usulan Menara Baru (Khusus Admin) -->
                    <div class="pt-2 border-t border-slate-200">
                        <div class="bg-indigo-50/80 border border-indigo-200 rounded-lg p-3">
                            <div class="flex items-center justify-between">
                                <label for="adminUsulanToggle" class="flex items-center gap-2 cursor-pointer select-none">
                                    <input type="checkbox" id="adminUsulanToggle" class="w-4 h-4 text-indigo-600 rounded focus:ring-indigo-500 border-gray-300">
                                    <div>
                                        <span class="text-xs font-bold text-indigo-950 block">Mode Usulan Menara Baru</span>
                                        <span class="text-[11px] text-indigo-700 block">Evaluasi batas minimum jarak (&lt; {{ config('menara.min_jarak_menara_m', 200) }} m)</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endauth

                    <button onclick="cariAnalisisJarakManual()" class="w-full bg-[#1e2a78] hover:bg-[#3d4fb0] active:scale-[0.99] text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center gap-2 text-xs mt-2">
                        <i class="fas fa-search-location text-xs"></i>
                        <span>Hitung Jarak &amp; Menara Terdekat</span>
                    </button>
                </div>

                <!-- Container Hasil Detail Lokasi / Analisis -->
                <div class="detail-content space-y-3">
                    <div class="bg-blue-50/80 border-l-4 border-blue-500 p-4 rounded-r-xl text-blue-900 text-xs sm:text-sm flex items-start gap-3 shadow-sm">
                        <i class="fas fa-info-circle text-blue-500 text-lg mt-0.5 flex-shrink-0"></i>
                        <div class="leading-relaxed">
                            <strong class="font-semibold block mb-0.5">Petunjuk Analisis:</strong>
                            Klik di area peta mana pun atau masukkan koordinat lalu klik tombol analisis. Sistem akan menghitung jarak ke setiap menara menggunakan rumus <em>Haversine</em> dan menggambar lingkaran radius.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaflet JS & Script Map Logic -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        // ====== INISIALISASI MAP ======
        const map = L.map('map', {
            zoomControl: true
        }).setView([-8.0485, 111.9042], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const detailPanel = document.getElementById('detail');
        detailPanel.addEventListener('wheel', e => e.stopPropagation());
        detailPanel.addEventListener('touchmove', e => e.stopPropagation(), {
            passive: false
        });

        // Konfigurasi ambang batas minimum jarak menara (dari config / .env)
        const MIN_JARAK_MENARA_M = {{ (float) config('menara.min_jarak_menara_m', 200) }};

        // State Radius Saat Ini
        let currentRadiusValue = 1000; // default 1 km (1000 m)
        let isCustomRadius = false;

        // Border GeoJSON Tulungagung
        fetch('/geojson/tulungagung.geojson')
            .then(res => res.json())
            .then(data => {
                const defaultStyle = {
                    color: '#1e2a78',
                    weight: 2,
                    fillColor: '#3d4fb0',
                    fillOpacity: 0.08
                };
                const highlightStyle = {
                    color: '#2563eb',
                    weight: 3,
                    fillColor: '#3b82f6',
                    fillOpacity: 0.2
                };
                const tulungagungBorder = L.geoJSON(data, {
                    style: defaultStyle,
                    onEachFeature: (_, layer) => {
                        layer.on({
                            mouseover: e => {
                                e.target.setStyle(highlightStyle);
                                e.target.bringToFront();
                            },
                            mouseout: e => {
                                e.target.setStyle(defaultStyle);
                            }
                        });
                    }
                }).addTo(map);
                map.fitBounds(tulungagungBorder.getBounds());
            })
            .catch(() => {});

        const places = @json($places);
        const providers = @json($providers ?? []);
        const markersData = [];
        const markersList = [];
        const markerById = {};

        const colorPalette = [
            "#e6194b", "#3cb44b", "#ffe119", "#4363d8", "#f58231",
            "#911eb4", "#46f0f0", "#f032e6", "#bcf60c", "#fabebe",
            "#008080", "#e6beff", "#9a6324", "#fffac8", "#800000"
        ];

        const providerColors = {};
        providers.forEach((p, idx) => {
            providerColors[p] = colorPalette[idx % colorPalette.length];
        });

        let radiusCircleLayer = null;
        let centerPointMarker = null;
        let garisTerdekatLayers = [];
        let highlightCircles = [];

        // ====== PASANG MARKER & LABEL DINAMIS MENGIKUTI ZOOM ======
        const labeledProviders = new Set();

        places.forEach((place) => {
            const lat = parseFloat(place.latitude);
            const lng = parseFloat(place.longitude);
            if (isNaN(lat) || isNaN(lng) || (lat === 0 && lng === 0)) return;

            const providerIcon = L.icon({
                iconUrl: '/img/antenna.png',
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32]
            });

            const marker = L.marker([lat, lng], {
                icon: providerIcon
            }).addTo(map);

            marker.on('click', () => {
                updateDetailPanel(place);
                map.closePopup();
            });

            const provName = place.provider || 'Tanpa Nama';
            let isRepresentative = !labeledProviders.has(provName);
            if (isRepresentative) labeledProviders.add(provName);

            markersList.push({
                marker: marker,
                provider: provName,
                isRepresentative: isRepresentative,
                hasTooltip: false
            });

            markersData.push({
                lat,
                lng,
                ...place
            });

            markerById[place.id] = marker;
        });

        const ZOOM_THRESHOLD = 14;

        function updateLabels() {
            const currentZoom = map.getZoom();
            const bounds = map.getBounds();

            markersList.forEach(item => {
                const isInViewport = bounds.contains(item.marker.getLatLng());

                if (currentZoom >= ZOOM_THRESHOLD) {
                    if (isInViewport) {
                        if (!item.hasTooltip) {
                            item.marker.bindTooltip(item.provider, {
                                permanent: true,
                                direction: 'bottom',
                                offset: [0, 0],
                                className: 'provider-label'
                            });
                            item.hasTooltip = true;
                        }
                    } else {
                        if (item.hasTooltip) {
                            item.marker.unbindTooltip();
                            item.hasTooltip = false;
                        }
                    }
                } else {
                    if (item.isRepresentative && isInViewport) {
                        if (!item.hasTooltip) {
                            item.marker.bindTooltip(item.provider, {
                                permanent: true,
                                direction: 'bottom',
                                offset: [0, 0],
                                className: 'provider-label'
                            });
                            item.hasTooltip = true;
                        }
                    } else {
                        if (item.hasTooltip) {
                            item.marker.unbindTooltip();
                            item.hasTooltip = false;
                        }
                    }
                }
            });
        }

        map.on('zoomend moveend', updateLabels);
        setTimeout(updateLabels, 300);

        // ====== PILIHAN PRESET RADIUS ======
        function selectRadiusPreset(radius, btnEl) {
            document.querySelectorAll('.radius-pill').forEach(btn => btn.classList.remove('active'));
            btnEl.classList.add('active');

            const customWrapper = document.getElementById('customRadiusWrapper');
            const radiusLabel = document.getElementById('radiusLabelValue');

            if (radius === 'custom') {
                isCustomRadius = true;
                customWrapper.classList.remove('hidden');
                const customVal = parseFloat(document.getElementById('customRadiusInput').value) || 1000;
                currentRadiusValue = customVal;
                radiusLabel.textContent = `${customVal.toLocaleString('id-ID')} m`;
            } else {
                isCustomRadius = false;
                customWrapper.classList.add('hidden');
                currentRadiusValue = radius;
                if (radius >= 1000) {
                    radiusLabel.textContent = `${(radius / 1000).toFixed(radius % 1000 === 0 ? 0 : 1)} km (${radius.toLocaleString('id-ID')} m)`;
                } else {
                    radiusLabel.textContent = `${radius} m`;
                }
            }

            // Jika koordinat input sudah terisi, langsung jalankan ulang analisis dengan radius baru
            const latVal = parseFloat(document.getElementById('latInput').value);
            const lngVal = parseFloat(document.getElementById('lngInput').value);
            if (!isNaN(latVal) && !isNaN(lngVal)) {
                lakukanAnalisisJarak(latVal, lngVal, currentRadiusValue);
            }
        }

        document.getElementById('customRadiusInput')?.addEventListener('input', function() {
            if (isCustomRadius) {
                const val = parseFloat(this.value) || 0;
                currentRadiusValue = val;
                document.getElementById('radiusLabelValue').textContent = `${val.toLocaleString('id-ID')} m`;
            }
        });

        // ====== EVENT KLIK PETA UNTUK ANALISIS JARAK & MENARA ======
        map.on('click', function(e) {
            const clickedLatLng = e.latlng;
            document.getElementById('latInput').value = clickedLatLng.lat.toFixed(6);
            document.getElementById('lngInput').value = clickedLatLng.lng.toFixed(6);

            let radius = currentRadiusValue;
            if (isCustomRadius) {
                radius = parseFloat(document.getElementById('customRadiusInput').value) || 1000;
            }

            lakukanAnalisisJarak(clickedLatLng.lat, clickedLatLng.lng, radius);
        });

        function cariAnalisisJarakManual() {
            const lat = parseFloat(document.getElementById('latInput').value);
            const lng = parseFloat(document.getElementById('lngInput').value);

            if (isNaN(lat) || isNaN(lng)) {
                return alert('Silakan masukkan nilai Latitude dan Longitude yang valid!');
            }
            if (lat < -90 || lat > 90) {
                return alert('Latitude harus berada pada rentang -90 sampai 90!');
            }
            if (lng < -180 || lng > 180) {
                return alert('Longitude harus berada pada rentang -180 sampai 180!');
            }

            let radius = currentRadiusValue;
            if (isCustomRadius) {
                radius = parseFloat(document.getElementById('customRadiusInput').value);
                if (isNaN(radius) || radius < 1) {
                    return alert('Masukkan nilai radius numerik yang valid (minimal 1 meter)!');
                }
            }

            lakukanAnalisisJarak(lat, lng, radius);
        }

        // ====== FUNGSI INTI: ANALISIS JARAK VIA ENDPOINT JSON (HAVERSINE) ======
        async function lakukanAnalisisJarak(lat, lng, radius) {
            map.closePopup();

            // Bersihkan layer sebelumnya
            garisTerdekatLayers.forEach(l => map.removeLayer(l));
            garisTerdekatLayers = [];
            highlightCircles.forEach(c => map.removeLayer(c));
            highlightCircles = [];

            if (radiusCircleLayer) {
                map.removeLayer(radiusCircleLayer);
                radiusCircleLayer = null;
            }
            if (centerPointMarker) {
                map.removeLayer(centerPointMarker);
                centerPointMarker = null;
            }

            const centerLatLng = L.latLng(lat, lng);

            // 1. Gambar lingkaran radius di peta (L.circle)
            radiusCircleLayer = L.circle(centerLatLng, {
                radius: radius,
                color: '#1e2a78',
                fillColor: '#3b82f6',
                fillOpacity: 0.12,
                weight: 2,
                dashArray: '6, 6'
            }).addTo(map);

            // 2. Tandai titik pusat / titik input
            centerPointMarker = L.circleMarker(centerLatLng, {
                radius: 8,
                color: '#b91c1c',
                fillColor: '#ef4444',
                fillOpacity: 1,
                weight: 2
            }).addTo(map);

            // Tampilkan state loading di panel
            const panelEl = document.querySelector('.detail-content');
            panelEl.innerHTML = `
                <div class="bg-white border border-slate-200 rounded-xl p-4 text-center py-8">
                    <i class="fas fa-spinner fa-spin text-2xl text-[#1e2a78] mb-2"></i>
                    <p class="text-xs text-slate-600 font-medium">Menghitung jarak ke setiap menara (rumus Haversine)...</p>
                </div>
            `;

            try {
                // Panggil Endpoint JSON Haversine
                const res = await fetch(`/api/menara/terdekat?latitude=${lat}&longitude=${lng}&radius=${radius}`);
                const result = await res.json();

                const isUsulanMode = document.getElementById('adminUsulanToggle')?.checked || false;
                const towers = result.data || [];
                const nearest = result.nearest || (towers.length > 0 ? towers[0] : null);

                // Sorot marker menara dalam radius (L.circle sorot warna kuning/oranye)
                towers.forEach(t => {
                    const towerLatLng = L.latLng(parseFloat(t.latitude), parseFloat(t.longitude));
                    const highlight = L.circle(towerLatLng, {
                        radius: 25,
                        color: '#f59e0b',
                        fillColor: '#fbbf24',
                        fillOpacity: 0.6,
                        weight: 2
                    }).addTo(map);
                    highlightCircles.push(highlight);
                });

                // Hubungkan garis putus-putus ke 3 menara terdekat (atau semua jika sedikit)
                const towersToLine = towers.slice(0, 3);
                towersToLine.forEach(t => {
                    const towerLatLng = L.latLng(parseFloat(t.latitude), parseFloat(t.longitude));
                    const garis = L.polyline([centerLatLng, towerLatLng], {
                        color: '#dc2626',
                        dashArray: '6,6',
                        weight: 2
                    }).addTo(map);
                    garisTerdekatLayers.push(garis);

                    const tengah = L.latLng((centerLatLng.lat + towerLatLng.lat) / 2, (centerLatLng.lng + towerLatLng.lng) / 2);
                    const label = L.marker(tengah, {
                        icon: L.divIcon({
                            className: 'jarak-label',
                            html: `${t.jarak_m} m`,
                            iconAnchor: [15, 10],
                        }),
                        interactive: false
                    }).addTo(map);
                    garisTerdekatLayers.push(label);
                });

                // Zoom ke radius agar terlihat jelas
                map.fitBounds(radiusCircleLayer.getBounds(), { padding: [25, 25] });

                // Susun tampilan HTML panel samping
                let html = `
                    <div class="bg-white border border-slate-200/80 rounded-xl p-4 shadow-sm space-y-3.5">
                        <div class="bg-slate-50 border border-slate-200 rounded-lg p-3 text-xs">
                            <div class="flex items-center justify-between pb-1 border-b border-slate-200">
                                <span class="font-bold text-slate-800">📍 Titik Acuan</span>
                                <span class="text-blue-700 font-bold">Radius: ${radius.toLocaleString('id-ID')} m</span>
                            </div>
                            <div class="font-mono text-slate-600 mt-1.5 text-[11px]">Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}</div>
                        </div>
                `;

                // Evaluasi khusus mode usulan menara baru (Admin)
                if (isUsulanMode) {
                    if (nearest && nearest.jarak_m < MIN_JARAK_MENARA_M) {
                        html += `
                            <div class="bg-red-50 border-2 border-red-500 rounded-xl p-3.5 text-red-950 shadow-sm animate-pulse">
                                <div class="flex items-center gap-2 font-bold text-xs text-red-800 uppercase tracking-wide">
                                    <i class="fas fa-exclamation-triangle text-base text-red-600"></i>
                                    Peringatan: Tidak Memenuhi Jarak Minimum!
                                </div>
                                <p class="text-xs text-red-900 mt-1.5 leading-relaxed">
                                    Jarak ke menara terdekat (<strong>${nearest.provider}</strong>) adalah <strong>${nearest.jarak_m} meter</strong>.
                                    Jarak ini <strong>kurang dari batas minimum ${MIN_JARAK_MENARA_M} meter</strong> yang disyaratkan untuk usulan lokasi menara baru.
                                </p>
                            </div>
                        `;
                    } else if (nearest && nearest.jarak_m >= MIN_JARAK_MENARA_M) {
                        html += `
                            <div class="bg-emerald-50 border-2 border-emerald-500 rounded-xl p-3.5 text-emerald-950 shadow-sm">
                                <div class="flex items-center gap-2 font-bold text-xs text-emerald-800 uppercase tracking-wide">
                                    <i class="fas fa-check-circle text-base text-emerald-600"></i>
                                    Memenuhi Batas Jarak Minimum
                                </div>
                                <p class="text-xs text-emerald-900 mt-1.5 leading-relaxed">
                                    Jarak ke menara terdekat adalah <strong>${nearest.jarak_m} meter</strong> (&ge; batas minimum ${MIN_JARAK_MENARA_M} meter). Lokasi layak dipertimbangkan untuk rekomendasi usulan menara telekomunikasi baru.
                                </p>
                            </div>
                        `;
                    } else {
                        html += `
                            <div class="bg-emerald-50 border-2 border-emerald-500 rounded-xl p-3.5 text-emerald-950 shadow-sm">
                                <div class="flex items-center gap-2 font-bold text-xs text-emerald-800 uppercase tracking-wide">
                                    <i class="fas fa-check-circle text-base text-emerald-600"></i>
                                    Memenuhi Batas Jarak Minimum
                                </div>
                                <p class="text-xs text-emerald-900 mt-1.5 leading-relaxed">
                                    Tidak ditemukan menara dalam radius ${radius} meter. Jarak terhadap menara lain aman (&ge; ${MIN_JARAK_MENARA_M} m).
                                </p>
                            </div>
                        `;
                    }
                }

                // Daftar hasil menara dalam radius
                if (towers.length === 0) {
                    html += `
                        <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-center text-slate-500 text-xs italic">
                            Tidak ada menara pada radius yang dipilih
                        </div>
                    `;
                } else {
                    html += `
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">
                                    Menara Dalam Radius (${towers.length}):
                                </h4>
                                <span class="text-[11px] text-slate-500 font-medium">Urut dari terdekat</span>
                            </div>
                    `;

                    towers.forEach((t, i) => {
                        const isNearestItem = (i === 0);
                        html += `
                            <div class="bg-slate-50 border ${isNearestItem ? 'border-blue-400 bg-blue-50/40' : 'border-slate-200/80'} rounded-lg p-3 text-xs space-y-1.5 hover:shadow transition-all">
                                <div class="flex items-center justify-between pb-1 border-b border-slate-200/70">
                                    <span class="font-bold text-[#1e2a78] text-sm">
                                        ${i + 1}. ${t.provider}
                                    </span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold ${isNearestItem ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-800'}">
                                        ${t.jarak_m} m
                                    </span>
                                </div>
                                <p class="text-slate-600 leading-relaxed">
                                    <span class="font-semibold text-slate-700">Alamat:</span> ${t.alamat || '-'}
                                </p>
                                <p class="text-slate-500 text-[11px]">
                                    ${t.desa}, Kec. ${t.kecamatan}
                                </p>
                                <div class="pt-1 flex items-center justify-between">
                                    <span class="text-[10px] font-mono text-slate-400">Lat: ${parseFloat(t.latitude).toFixed(5)}, Lng: ${parseFloat(t.longitude).toFixed(5)}</span>
                                    <button type="button" onclick="fokusKeMenara(${t.latitude}, ${t.longitude}, ${t.id})" class="text-[11px] text-blue-700 font-semibold hover:underline">
                                        <i class="fas fa-search-plus mr-0.5"></i> Fokus
                                    </button>
                                </div>
                            </div>
                        `;
                    });

                    html += `</div>`;
                }

                html += `</div>`;
                panelEl.innerHTML = html;

            } catch (err) {
                console.error('Error saat analisis jarak:', err);
                panelEl.innerHTML = `
                    <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-xs text-red-800">
                        <strong class="block font-bold mb-1">Gagal Menghitung Jarak:</strong>
                        Terjadi kesalahan saat memproses permintaan jarak ke server. Silakan coba kembali.
                    </div>
                `;
            }
        }

        // Fokus ke menara tertentu
        function fokusKeMenara(lat, lng, id) {
            map.flyTo([lat, lng], 17, { duration: 1 });
            if (markerById[id]) {
                const place = places.find(p => p.id === id);
                if (place) {
                    setTimeout(() => updateDetailPanel(place), 600);
                }
            }
        }

        // ====== PANEL DETAIL MARKER (KLIK PADA MARKER MENARA) ======
        function updateDetailPanel(place) {
            const el = document.querySelector('.detail-content');
            if (!el) return;

            const latVal = parseFloat(place.latitude).toFixed(6);
            const lngVal = parseFloat(place.longitude).toFixed(6);
            const tinggiVal = parseFloat(place.tinggi || 0).toFixed(2);
            const fullLat = parseFloat(place.latitude).toFixed(8);
            const fullLng = parseFloat(place.longitude).toFixed(8);

            el.innerHTML = `
                <div class="bg-white border border-slate-200/80 rounded-xl p-4 space-y-3 text-xs shadow-sm text-slate-700">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                        <div>
                            <span class="font-bold text-slate-900 text-sm block">${place.provider || '-'}</span>
                            <span class="text-[11px] text-slate-500">ID Menara: #${place.id}</span>
                        </div>
                        <button onclick="lakukanAnalisisJarak(${place.latitude}, ${place.longitude}, currentRadiusValue)" class="bg-[#1e2a78] text-white text-[11px] font-semibold py-1 px-2.5 rounded-lg hover:bg-[#3d4fb0] shadow-sm">
                            <i class="fas fa-radar mr-1"></i> Cek Radius
                        </button>
                    </div>

                    <div class="space-y-1.5 pb-3 border-b border-slate-200">
                        <p><span class="font-bold text-slate-900">Alamat:</span> <span class="font-normal text-slate-600">${place.alamat || '-'}</span></p>
                        <p><span class="font-bold text-slate-900">Kecamatan:</span> <span class="font-medium text-slate-800">${place.kecamatan || '-'}</span></p>
                        <p><span class="font-bold text-slate-900">Desa:</span> <span class="font-medium text-slate-800">${place.desa || '-'}</span></p>
                        <p><span class="font-bold text-slate-900">Koordinat:</span> <span class="font-mono text-slate-700">${fullLat}, ${fullLng}</span></p>
                        <p><span class="font-bold text-slate-900">Tinggi Menara:</span> <span class="font-medium text-slate-800">${tinggiVal} m</span></p>
                        <p><span class="font-bold text-slate-900">Tahun Pembangunan:</span> <span class="font-medium text-slate-800">${place.tahun || '-'}</span></p>
                    </div>

                    <div class="space-y-1.5 pt-1">
                        <p><span class="font-bold text-slate-900">Pemilik Lahan:</span> <span class="font-medium text-slate-800">${place.pemilik_lahan || '-'}</span></p>
                        <p><span class="font-bold text-slate-900">Masa Sewa:</span> <span class="font-medium text-slate-800">${place.masa_sewa || '-'}</span></p>
                        <p><span class="font-bold text-slate-900">Tanggal Mulai Sewa:</span> <span class="font-medium text-slate-800">${place.tanggal_mulai_sewa ? place.tanggal_mulai_sewa.substring(0, 10) : '-'}</span></p>
                        <p><span class="font-bold text-slate-900">Lama Sewa Lahan:</span> <span class="font-medium text-slate-800">${place.lama_sewa_lahan || '-'} tahun</span></p>
                        <p><span class="font-bold text-slate-900">Tanggal Survei:</span> <span class="font-medium text-slate-800">${place.tanggal_survei ? place.tanggal_survei.substring(0, 10) : '-'}</span></p>
                        <p><span class="font-bold text-slate-900">Penanggung Jawab:</span> <span class="font-medium text-slate-800">${place.penanggung_jawab || '-'}</span></p>
                        <p><span class="font-bold text-slate-900">No Telepon:</span> <span class="font-medium text-slate-800">${place.no_telepon || '-'}</span></p>
                    </div>
                </div>
            `;
        }

        // Cek URL params jika membawa mode usulan atau koordinat
        document.addEventListener('DOMContentLoaded', function() {
            const params = new URLSearchParams(window.location.search);
            if (params.get('mode') === 'usulan') {
                const toggle = document.getElementById('adminUsulanToggle');
                if (toggle) toggle.checked = true;
            }
            if (params.get('lat') && params.get('lng')) {
                const lat = parseFloat(params.get('lat'));
                const lng = parseFloat(params.get('lng'));
                const r = parseFloat(params.get('radius')) || 1000;
                document.getElementById('latInput').value = lat;
                document.getElementById('lngInput').value = lng;
                lakukanAnalisisJarak(lat, lng, r);
            }
        });
    </script>
</body>

</html>
