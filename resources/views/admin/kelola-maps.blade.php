<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GIS Map</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    @stack('styles')
    <style>
        :root {
            --primary-color: #1a3e72;
            --secondary-color: #4e73df;
            --accent-color: #36b9cc;
            --text-color: #333;
            --light-bg: #f8f9fc;
            --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--light-bg);
            color: var(--text-color);
        }

        #main-container {
            display: flex;
            height: calc(100vh - 60px);
        }

        #map {
            flex: 1;
            height: 100%;
            z-index: 1;
        }

        #detail {
            width: 280px;
            background-color: white;
            box-shadow: var(--card-shadow);
            overflow-y: auto;
            transition: all 0.3s ease;
            border-left: 1px solid rgba(0, 0, 0, 0.1);
        }

        .detail-header {

            color: black;
            padding: 15px;
            margin: 0;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
        }

        .detail-header i {
            margin-right: 10px;
        }

        .detail-content {
            padding: 15px;
        }

        .location-info {
            margin-bottom: 15px;
        }

        .location-info p {
            margin: 8px 0;
            line-height: 1.5;
        }

        .info-label {
            font-weight: 600;
            color: var(--primary-color);
            display: inline-block;
            min-width: 80px;
        }

        .info-value {
            color: #555;
        }

        /* Navbar styling */
        .navbar {
            background: var(--primary-color);
            color: white;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 1.1rem;
            transition: all 0.3s;
        }

        .navbar-brand i {
            margin-right: 8px;
            font-size: 1.1rem;
        }

        .navbar-brand:hover {
            color: #b7c9e8;
            transform: translateX(-3px);
        }

        /* Custom marker popup */
        .leaflet-popup-content {
            font-family: 'Poppins', sans-serif;
            min-width: 200px;
        }

        .leaflet-popup-content h3 {
            color: var(--primary-color);
            margin-top: 0;
            font-size: 1rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            #main-container {
                flex-direction: column-reverse;
                height: 100vh;
            }

            #detail {
                width: 100%;
                height: 35vh;
                border-left: none;
                border-top: 1px solid rgba(0, 0, 0, 0.1);
            }

            #map {
                height: 65vh;
            }

            .detail-header {
                padding: 12px 15px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="/home" class="navbar-brand">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </nav>

    <!-- Map and Detail Panel -->
    <div id="main-container">
        <div id="map"></div>
        <div id="detail">
            <h3 class="detail-header"><i class="fas fa-map-marker-alt"></i> Detail Lokasi</h3>
            <div class="detail-content">
                <div class="location-info">
                    <p>Klik pada marker di peta untuk melihat detail lokasi</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        // Initialize map
        var map = L.map('map').setView([-8.0485, 111.9042], 13);

        // Tile layer OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Custom marker icon
        var customIcon = L.icon({
            iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34]
        });

        // Function to update detail panel
        function updateDetailPanel(place) {
            const detailContent = `
        <div class="location-info">
            <p><span class="info-label">Provider:</span> <span class="info-value">${place.provider || '-'}</span></p>
            <p><span class="info-label">Alamat:</span> <span class="info-value">${place.alamat || '-'}</span></p>
            <p><span class="info-label">Desa:</span> <span class="info-value">${place.desa || '-'}</span></p>
            <p><span class="info-label">Kecamatan:</span> <span class="info-value">${place.kecamatan || '-'}</span></p>
            <p><span class="info-label">Tinggi:</span> <span class="info-value">${place.tinggi} m</span></p>
            <p><span class="info-label">Jumlah Penyewa:</span> <span class="info-value">${place.jumlah_penyewa}</span></p>
            <p><span class="info-label">Jumlah Kaki:</span> <span class="info-value">${place.jumlah_kaki}</span></p>
            <p><span class="info-label">Tahun:</span> <span class="info-value">${place.tahun}</span></p>
            <p><span class="info-label">Pemilik Lahan:</span> <span class="info-value">${place.pemilik_lahan}</span></p>
            <p><span class="info-label">Masa Sewa:</span> <span class="info-value">${place.masa_sewa}</span></p>
            <p><span class="info-label">Tanggal Survei:</span> <span class="info-value">${place.tanggal_survei}</span></p>
            <p><span class="info-label">Lama Sewa:</span> <span class="info-value">${place.lama_sewa_lahan}</span></p>
            <p><span class="info-label">Penanggung Jawab:</span> <span class="info-value">${place.penanggung_jawab}</span></p>
            <p><span class="info-label">Email:</span> <span class="info-value">${place.email}</span></p>
            <p><span class="info-label">No Telepon:</span> <span class="info-value">${place.no_telepon}</span></p>
            <p><span class="info-label">Tgl Rekomendasi:</span> <span class="info-value">${place.tgl_rekomendasi_surat}</span></p>
            <p><span class="info-label">No Surat Pengantar:</span> <span class="info-value">${place.no_surat_pengantar}</span></p>
            <p><span class="info-label">No Surat Rekomendasi:</span> <span class="info-value">${place.no_surat_rekomendasi}</span></p>
            <p><span class="info-label">Koordinat:</span> <span class="info-value">${place.latitude}, ${place.longitude}</span></p>
            <p><span class="info-label">Status:</span> <span class="info-value">${place.status}</span></p>
        </div>
    `;
            document.querySelector('.detail-content').innerHTML = detailContent;
        }


        // Fetch data from database (Laravel)
        fetch('{{route("admin.map.data" ) }}')
            .then(response => response.json())
            .then(data => {
                data.forEach(place => {
                    const marker = L.marker([place.latitude, place.longitude], {
                        icon: customIcon
                    }).addTo(map);

                    // Bind popup to marker
                    marker.bindPopup(`
    <h3>${place.provider}</h3>
    <p><b>Alamat:</b> ${place.alamat || '-'}</p>
    <p><b>Kecamatan:</b> ${place.kecamatan || '-'}</p>
`);

                    // Update detail panel on click
                    marker.on('click', () => {
                        updateDetailPanel(place);
                    });
                });
            })
            .catch(error => {
                console.error('Error fetching map data:', error);
                document.querySelector('.detail-content').innerHTML += `
          <div class="location-info" style="color: #e74a3b;">
            <i class="fas fa-exclamation-triangle"></i> Gagal memuat data lokasi
          </div>
        `;
            });

        // Add zoom controls
        L.control.zoom({
            position: 'topright'
        }).addTo(map);
    </script>

</body>

</html>