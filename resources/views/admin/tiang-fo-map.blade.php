<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Map Fiber Optik (FO) - Admin Jarak Menara</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        :root {
            --primary: #0054A6;
            --border-radius: 0.5rem;
            --shadow-sm: 0 0.15rem 0.35rem rgba(0,0,0,0.08);
        }
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fc; color: #5a5c69; margin: 0; }
        .main-content { margin-left: 250px; padding: 20px; }

        .top-navbar {
            background: white; box-shadow: 0 2px 10px rgba(0, 84, 166, 0.1); padding: 0.8rem 2rem;
            display: flex; justify-content: space-between; align-items: center;
            border-radius: var(--border-radius); margin-bottom: 20px;
            position: relative;
            z-index: 1030;
        }
        .top-navbar h3 { margin: 0; font-weight: 700; color: var(--primary); font-size: 1.35rem; }

        .navbar-right {
            position: relative;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius, 12px);
            transition: all 0.2s ease-in-out;
            position: relative;
            user-select: none;
        }

        .user-profile:hover {
            background-color: #E6F0FA !important;
        }

        .user-profile:hover span {
            color: var(--primary, #0054A6) !important;
        }

        .user-profile img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #3376B8;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .user-profile:hover img {
            transform: scale(1.06);
            border-color: var(--primary, #0054A6);
        }

        .user-profile span {
            font-weight: 500;
            color: #212529;
            transition: color 0.2s ease;
        }

        .user-profile i {
            transition: transform 0.2s ease, color 0.2s ease;
        }

        .user-profile:hover i {
            transform: translateY(1px);
            color: var(--primary, #0054A6) !important;
        }

        #profileDropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 55px;
            background: white;
            border-radius: var(--border-radius, 12px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            padding: 1rem;
            width: 250px;
            z-index: 1050;
            border: 1px solid #e2e8f0;
        }

        #profileDropdown.active {
            display: block;
            animation: fadeIn 0.2s ease-out;
        }

        #profileDropdown form {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            display: block !important;
        }

        #profileDropdown button,
        #profileDropdown .btn {
            background: none;
            border: none;
            color: #dc3545 !important;
            padding: 0.5rem 0 !important;
            width: 100% !important;
            text-align: center !important;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            border-radius: 6px;
            display: block !important;
            box-sizing: border-box !important;
        }

        #profileDropdown button:hover,
        #profileDropdown .btn:hover {
            background-color: rgba(220, 53, 69, 0.1) !important;
            color: #dc3545 !important;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-custom {
            background: white; border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm); border: none; margin-bottom: 20px; overflow: hidden;
        }
        .card-custom .card-header {
            background: white; border-bottom: 1px solid #e3e6f0; padding: 13px 20px;
            font-weight: 700; color: var(--primary); font-size: 1rem;
            display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px;
        }

        #foMap {
            height: 650px;
            width: 100%;
            z-index: 1;
        }

        .leaflet-control-search-custom {
            background: white; padding: 4px 8px; border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2); display: flex; align-items: center; gap: 6px;
        }
        .leaflet-control-search-custom input {
            border: 1px solid #ccc; border-radius: 4px; padding: 4px 8px;
            font-size: 12px; width: 180px; outline: none;
        }

        /* Styling Nama Kecamatan */
        .kecamatan-map-container {
            text-align: center;
            pointer-events: none;
            transform: translate(-50%, -50%);
        }
        .kecamatan-label-text {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #1a252f;
            text-shadow: 1px 1px 3px #fff, -1px -1px 3px #fff, 1px -1px 3px #fff, -1px 1px 3px #fff, 0 0 5px #fff;
            white-space: nowrap;
        }

        .legend-box {
            background: rgba(255,255,255,0.96); padding: 10px 14px; border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15); font-size: 12px;
            font-family: 'Poppins', sans-serif; max-height: 220px; overflow-y: auto;
            min-width: 180px; border: 1px solid #d6eaf8;
        }
        .legend-title { font-weight: 700; font-size: 12px; color: var(--primary); border-bottom: 2px solid var(--primary); padding-bottom: 3px; margin-bottom: 6px; }
        .legend-item { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 4px; }
        .legend-dot { display: inline-block; width: 12px; height: 12px; border-radius: 50%; border: 1px solid rgba(0,0,0,0.2); margin-right: 4px; }
    </style>
</head>
<body>
    @include('layouts.sidebar')

    <div class="main-content">
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-map-marked-alt text-primary fa-lg"></i>
                <h3>Map Fiber Optik (FO)</h3>
            </div>
            <div class="navbar-right">
                <div class="user-profile" onclick="toggleDropdown(event)">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Administrator') }}&background=0054A6&color=fff" alt="{{ auth()->user()->name ?? 'Administrator' }}">
                    <span>{{ auth()->user()->name ?? 'Administrator' }}</span>
                    <i class="fas fa-chevron-down" style="font-size: 0.8rem;"></i>
                </div>

                <div id="profileDropdown">
                    <div style="margin-bottom: 1rem;">
                        <p style="margin: 0 0 0.25rem 0; font-weight: 600; color: #212529;">{{ auth()->user()->name ?? 'Administrator' }}</p>
                        <p style="margin: 0; font-size: 0.8rem; color: #6c757d;">Administrator</p>
                    </div>
                    <hr style="margin: 0.75rem 0; border-color: #dee2e6;">

                    <form method="POST" action="{{ route('logout') }}" class="w-100">
                        @csrf
                        <button type="submit" class="btn btn-link text-danger p-0 w-100">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card-custom">
            <div class="card-header">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <span><i class="fas fa-map-marked-alt me-2"></i> Peta Lokasi Data Tiang FO</span>
                    <div class="d-flex align-items-center gap-2">
                        <label class="mb-0 fw-semibold text-secondary" style="font-size:0.82rem;">
                            <i class="fas fa-building text-primary me-1"></i>Pilih Provider:
                        </label>
                        <select id="providerSelect" class="form-select form-select-sm" style="width:230px;">
                            <option value="">-- Semua Provider --</option>
                        </select>
                    </div>
                </div>
                <span class="badge bg-primary fw-normal" style="font-size:0.85rem;">
                    <i class="fas fa-broadcast-tower me-1"></i> Total: <span id="countNumber">0</span> Titik
                </span>
            </div>
            <div class="card-body p-0">
                <div id="foMap"></div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
    const TULUNGAGUNG_CENTER = [-8.0646325, 111.9000061];
    const TULUNGAGUNG_ZOOM   = 11;

    let map, markersLayer;
    let kecamatanDataGeoJSON = null;
    let kecamatanBoundariesGroup = null; // Garis batas seluruh kecamatan
    let kecamatanLabelsGroup = null;     // Label nama kecamatan
    let allTiangData = [], legendControl = null;

    // ─── Color helper ─────────────────────────────────────────────────
    function getMarkerColor(warna) {
        if (!warna) return '#3498db';
        const w = warna.toLowerCase();
        const colorMap = {
            'merah': '#e74c3c', 'red': '#e74c3c',
            'biru': '#2980b9', 'blue': '#2980b9',
            'hijau muda': '#2ecc71', 'hijau': '#27ae60', 'green': '#27ae60',
            'kuning': '#f1c40f', 'yellow': '#f1c40f',
            'oranye': '#e67e22', 'orange': '#e67e22',
            'putih': '#bdc3c7', 'white': '#bdc3c7',
            'hitam': '#2c3e50', 'black': '#2c3e50',
            'ungu': '#8e44ad', 'purple': '#8e44ad',
            'abu-abu': '#95a5a6', 'abu': '#95a5a6', 'gray': '#95a5a6',
            'coklat': '#7f5539', 'brown': '#7f5539',
            'pink': '#fd79a8',
        };
        for (const [key, val] of Object.entries(colorMap)) {
            if (w.includes(key)) return val;
        }
        return '#3498db';
    }

    // ─── Init map ─────────────────────────────────────────────────────
    function initMap() {
        map = L.map('foMap', { preferCanvas: true })
               .setView(TULUNGAGUNG_CENTER, TULUNGAGUNG_ZOOM);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        markersLayer = L.featureGroup().addTo(map);

        // Search control di kanan atas peta
        const SearchControl = L.Control.extend({
            options: { position: 'topright' },
            onAdd() {
                const div = L.DomUtil.create('div', 'leaflet-bar leaflet-control-search-custom');
                const input = L.DomUtil.create('input', '', div);
                input.id = 'mapSearchInput';
                input.type = 'text';
                input.placeholder = 'Cari Jaringan ID / Provider / Warna...';
                L.DomEvent.disableClickPropagation(div);
                L.DomEvent.disableScrollPropagation(div);
                input.addEventListener('input', applyFilter);
                return div;
            }
        });
        map.addControl(new SearchControl());

        loadKecamatanGeoJSON();
    }

    // ─── Preload Data GeoJSON Kecamatan & Langsung Tampilkan Garis ───
    function loadKecamatanGeoJSON() {
        fetch('/geojson/kecamatan_tulungagung.geojson')
            .then(r => r.json())
            .then(data => {
                kecamatanDataGeoJSON = data;
                renderKecamatanBoundariesAndLabels();
            })
            .catch(e => console.warn('Gagal memuat GeoJSON kecamatan:', e))
            .finally(() => {
                loadTiangData();
            });
    }

    // ─── Render Langsung Garis Batas & Label Seluruh Kecamatan ────────
    function renderKecamatanBoundariesAndLabels() {
        if (!map || !kecamatanDataGeoJSON || !kecamatanDataGeoJSON.features) return;

        if (kecamatanBoundariesGroup) map.removeLayer(kecamatanBoundariesGroup);
        kecamatanBoundariesGroup = L.layerGroup().addTo(map);

        if (kecamatanLabelsGroup) map.removeLayer(kecamatanLabelsGroup);
        kecamatanLabelsGroup = L.layerGroup().addTo(map);

        const borderColors = ['#0054A6', '#2e285c', '#198754', '#d9534f', '#8e44ad', '#fd7e14', '#0dcaf0'];

        kecamatanDataGeoJSON.features.forEach((feature, idx) => {
            const color = borderColors[idx % borderColors.length];

            // 1. Garis batas kecamatan
            const poly = L.geoJSON(feature, {
                style: {
                    color: color,
                    weight: 2,
                    opacity: 0.85,
                    fillColor: color,
                    fillOpacity: 0.06
                }
            });
            kecamatanBoundariesGroup.addLayer(poly);

            // 2. Label nama kecamatan
            const kecId = (feature.properties.id || '').toLowerCase();
            let nameStr = feature.properties.name || feature.properties.kecamatan || kecId;
            if (nameStr.toLowerCase().includes('tulungagung')) {
                nameStr = 'Tulungagung';
            }
            const nameUpper = nameStr.toUpperCase();
            const center = poly.getBounds().getCenter();

            const iconHtml = `
                <div class="kecamatan-map-container" title="${nameUpper}">
                    <div class="kecamatan-label-text">${nameUpper}</div>
                </div>`;

            const labelMarker = L.marker(center, {
                icon: L.divIcon({
                    html: iconHtml,
                    className: '',
                    iconSize: [120, 30],
                    iconAnchor: [60, 15]
                }),
                interactive: false
            });
            kecamatanLabelsGroup.addLayer(labelMarker);
        });

        if (kecamatanBoundariesGroup.getBounds && kecamatanBoundariesGroup.getBounds().isValid()) {
            map.fitBounds(kecamatanBoundariesGroup.getBounds(), { padding: [20, 20] });
        }
    }

    // ─── Load data tiang ──────────────────────────────────────────────
    function loadTiangData() {
        $.get("{{ route('admin.tiang-fo.data') }}", function(data) {
            allTiangData = data || [];
            populateProviderSelect(allTiangData);
            applyFilter();
        });
    }

    // ─── Populate Provider Dropdown ───────────────────────────────────
    function populateProviderSelect(data) {
        const select = $('#providerSelect');
        select.find('option:not(:first)').remove();

        const providers = new Set();
        data.forEach(item => {
            let p = (item.nama_provider || item.badan_usaha || '').trim();
            if (p && p !== '-') providers.add(p);
        });

        Array.from(providers).sort().forEach(p => {
            select.append(new Option(p, p));
        });
    }

    // ─── Main filter & render ─────────────────────────────────────────
    function applyFilter() {
        const selectedProv = ($('#providerSelect').val() || '').toLowerCase().trim();
        const query = ($('#mapSearchInput').val() || '').toLowerCase().trim();

        // Filter data tiang FO berdasarkan Provider & Search Query
        const filtered = allTiangData.filter(item => {
            const lat = parseFloat(item.latitude);
            const lng = parseFloat(item.longitude);
            if (isNaN(lat) || isNaN(lng) || (lat === 0 && lng === 0)) return false;

            // Filter Provider
            if (selectedProv) {
                const prov = (item.nama_provider || item.badan_usaha || '').toLowerCase();
                if (!prov.includes(selectedProv)) return false;
            }

            // Filter pencarian Jaringan ID / Provider / Warna / Keterangan
            if (query) {
                const jId   = (item.jaringan_id || '').toLowerCase();
                const prov  = (item.nama_provider || '').toLowerCase();
                const warna = (item.warna_pengenal_tiang || '').toLowerCase();
                const ket   = (item.keterangan || '').toLowerCase();
                if (!jId.includes(query) && !prov.includes(query) && !warna.includes(query) && !ket.includes(query)) return false;
            }

            return true;
        });

        renderMarkers(filtered);
    }

    // ─── Render markers ───────────────────────────────────────────────
    function renderMarkers(dataList) {
        markersLayer.clearLayers();
        const colorCounts = {};
        const bounds = [];

        dataList.forEach(item => {
            const lat = parseFloat(item.latitude);
            const lng = parseFloat(item.longitude);
            if (isNaN(lat) || isNaN(lng)) return;

            bounds.push([lat, lng]);

            const color = getMarkerColor(item.warna_pengenal_tiang);
            const label = item.warna_pengenal_tiang || 'Lainnya';
            if (!colorCounts[label]) colorCounts[label] = { color, count: 0 };
            colorCounts[label].count++;

            const popup = `
                <div style="font-family:'Poppins',sans-serif;min-width:230px;padding:2px;">
                    <div style="font-weight:700;font-size:.9rem;color:#0054A6;border-bottom:2px solid #0054A6;padding-bottom:4px;margin-bottom:6px;">
                        <i class="fas fa-broadcast-tower me-1"></i> ${item.jaringan_id || '-'}
                    </div>
                    <div style="font-size:.8rem;line-height:1.6;color:#333;">
                        <div><strong>Nama Provider:</strong> ${item.nama_provider || '-'}</div>
                        <div><strong>Latitude:</strong> ${item.latitude}</div>
                        <div><strong>Longitude:</strong> ${item.longitude}</div>
                        <div><strong>Panjang Bentang:</strong> ${item.panjang_bentang ? item.panjang_bentang + ' m' : '-'}</div>
                        <div><strong>Jumlah Tiang:</strong> ${item.jumlah_tiang || 0}</div>
                        <div><strong>Tipe Jaringan:</strong> ${item.tipe_jaringan || 'Udara'}</div>
                        <div><strong>Jumlah Core:</strong> ${item.jumlah_core || 0}</div>
                        <div><strong>Diameter Kabel:</strong> ${item.diameter_kabel ? item.diameter_kabel + ' mm' : '-'}</div>
                        <div><strong>Warna Tiang:</strong>
                            <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:${color};border:1px solid #ccc;vertical-align:middle;margin-right:4px;"></span>
                            ${item.warna_pengenal_tiang || '-'}
                        </div>
                        <div><strong>Keterangan:</strong> ${item.keterangan || '-'}</div>
                    </div>
                </div>`;

            L.circleMarker([lat, lng], {
                radius: 7, fillColor: color, color: '#fff', weight: 1.5, opacity: 1, fillOpacity: 0.9
            }).bindPopup(popup).addTo(markersLayer);
        });

        $('#countNumber').text(markersLayer.getLayers().length);

        if ($('#providerSelect').val() && bounds.length > 0) {
            map.flyToBounds(bounds, { padding: [35, 35], maxZoom: 15, duration: 0.8 });
        }

        renderLegend(colorCounts);
    }

    // ─── Legend ───────────────────────────────────────────────────────
    function renderLegend(colorCounts) {
        if (legendControl) map.removeControl(legendControl);
        legendControl = L.control({ position: 'bottomright' });
        legendControl.onAdd = function() {
            const div = L.DomUtil.create('div', 'legend-box');
            let html = '<div class="legend-title"><i class="fas fa-palette me-1"></i> Legenda Warna Tiang</div>';
            const keys = Object.keys(colorCounts);
            if (!keys.length) {
                html += '<div style="color:#888;font-style:italic;">Tidak ada data</div>';
            } else {
                keys.forEach(k => {
                    const { color, count } = colorCounts[k];
                    html += `<div class="legend-item">
                        <div><span class="legend-dot" style="background:${color};"></span>${k}</div>
                        <span class="badge bg-secondary">${count}</span>
                    </div>`;
                });
            }
            div.innerHTML = html;
            return div;
        };
        legendControl.addTo(map);
    }

    // ─── Init ─────────────────────────────────────────────────────────
    $(document).ready(function() {
        initMap();
        $('#providerSelect').on('change', applyFilter);
    });
    // Profile dropdown toggle
    window.toggleDropdown = function(e) {
        if (e) e.stopPropagation();
        const dropdown = document.getElementById("profileDropdown");
        if (dropdown) {
            dropdown.classList.toggle("active");
        }
    };

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById("profileDropdown");
        const profile = document.querySelector(".user-profile");
        if (dropdown && profile) {
            if (!profile.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.remove("active");
            }
        }
    });
    </script>
</body>
</html>
