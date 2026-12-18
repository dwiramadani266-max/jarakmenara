<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Lokasi - Admin</title>
    <link rel="stylesheet" href="{{ asset('css/locations.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0054A6;
            --primary-hover: #003F7D;
            --primary-light: #3376B8;
            --primary-soft: #E6F0FA;
            --primary-dark: #3a56c4;
            --secondary: #6c757d;
            --success: #1cc88a;
            --success-dark: #17a673;
            --info: #36b9cc;
            --info-dark: #2a8c9a;
            --warning: #f6c23e;
            --warning-dark: #dda20a;
            --danger: #e74a3b;
            --danger-dark: #be2617;
            --light: #f8f9fc;
            --dark: #5a5c69;
            --gradient-primary: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            --gradient-success: linear-gradient(180deg, #1cc88a 10%, #13855c 100%);
            --gradient-info: linear-gradient(180deg, #36b9cc 10%, #258391 100%);
            --gradient-warning: linear-gradient(180deg, #f6c23e 10%, #dda20a 100%);
            --gradient-danger: linear-gradient(180deg, #e74a3b 10%, #be2617 100%);
            --shadow-sm: 0 0.15rem 0.35rem rgba(0, 0, 0, 0.08);
            --shadow-md: 0 0.35rem 0.75rem rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.12);
            --border-radius: 0.5rem;
            --border-radius-lg: 0.75rem;
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fc;
            color: #5a5c69;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: var(--transition);
        }

        /* Top Navbar */
        .top-navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 84, 166, 0.1);
            padding: 0.8rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1030;
            border-bottom: 1px solid rgba(0, 84, 166, 0.1);
        }

        .navbar-left h3 {
            margin: 0;
            font-weight: 700;
            color: var(--primary);
            font-size: 1.35rem;
            letter-spacing: -0.5px;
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
            background-color: var(--primary-soft, #E6F0FA) !important;
        }

        .user-profile:hover span {
            color: var(--primary, #0054A6) !important;
        }

        .user-profile img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary-light, #3376B8);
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
            color: #212529;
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
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 1rem;
            width: 250px;
            z-index: 1000;
            border: 1px solid var(--gray-200);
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
            color: var(--danger) !important;
            padding: 0.5rem 0 !important;
            width: 100% !important;
            text-align: center !important;
            cursor: pointer;
            font-size: 0.9rem;
            transition: var(--transition);
            border-radius: var(--border-radius-sm);
            display: block !important;
            box-sizing: border-box !important;
        }

        #profileDropdown button:hover,
        #profileDropdown .btn:hover {
            background-color: rgba(220, 53, 69, 0.1) !important;
            color: var(--danger) !important;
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


        /* Cards */
        .card {
            border: none;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-sm);
            margin-bottom: 1.5rem;
            transition: var(--transition);
        }

        .card:hover {
            box-shadow: var(--shadow-md);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #eaecf4;
            padding: 1.25rem 1.5rem;
            border-radius: var(--border-radius-lg) var(--border-radius-lg) 0 0 !important;
        }

        .card-title {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .card-subtitle {
            color: var(--secondary);
            font-size: 0.875rem;
        }

        .card-body {
            padding: 1.5rem;
        }


        /* Buttons */
        .btn {
            border-radius: var(--border-radius);
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary {
            background: var(--gradient-primary);
            border: none;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(78, 115, 223, 0.3);
        }

        .btn-success {
            background: var(--gradient-success);
            border: none;
        }

        .btn-success:hover {
            background: var(--success-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(28, 200, 138, 0.3);
        }

        .btn-info {
            background: var(--gradient-info);
            border: none;
        }

        .btn-info:hover {
            background: var(--info-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(54, 185, 204, 0.3);
        }

        .btn-warning {
            background: var(--gradient-warning);
            border: none;
            color: #fff;
        }

        .btn-warning:hover {
            background: var(--warning-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(246, 194, 62, 0.3);
            color: #fff;
        }

        .btn-danger {
            background: var(--gradient-danger);
            border: none;
        }

        .btn-danger:hover {
            background: var(--danger-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(231, 74, 59, 0.3);
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        /* Action buttons */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        /* Search and Action Wrapper */
        .search-action-wrapper {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .search-box {
            position: relative;
            flex-grow: 1;
            max-width: 300px;
        }

        .search-box input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.75rem;
            border: 1px solid #d1d3e2;
            border-radius: 50px;
            font-size: 0.9rem;
            background-color: #fff;
            transition: var(--transition);
        }

        .search-box input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
            outline: none;
        }

        .search-box i {
            position: absolute;
            top: 50%;
            left: 1rem;
            transform: translateY(-50%);
            color: #b7b9cc;
        }

        .delete-selected-form button {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
        }

        /* Table */
        .table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }

        .table th {
            background-color: #eaecf4;
            color: var(--dark);
            font-weight: 600;
            padding: 0.75rem 1rem;
            border-top: 1px solid #e3e6f0;
        }

        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-top: 1px solid #e3e6f0;
        }

        .table tbody tr {
            transition: var(--transition);
        }

        .table tbody tr:hover {
            background-color: #f8f9fc;
        }

        /* Checkbox */
        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        /* Modal Enhanced Styles */
        .modal-content {
            border: none;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }

        .modal-dialog-scrollable .modal-content {
            max-height: calc(100vh - 3.5rem);
            display: flex;
            flex-direction: column;
        }

        .modal-dialog-scrollable .modal-content form {
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
            margin: 0;
        }

        .modal-dialog-scrollable .modal-header {
            position: sticky;
            top: 0;
            z-index: 1050;
            background: #ffffff;
            border-bottom: 2px solid #e2e8f0;
            padding: 1.15rem 1.5rem;
            flex-shrink: 0;
        }

        .modal-dialog-scrollable .modal-body {
            flex: 1 1 auto;
            overflow-y: auto;
            background-color: #f8fafc;
            padding: 1.5rem;
        }

        .modal-dialog-scrollable .modal-footer {
            position: sticky;
            bottom: 0;
            z-index: 1050;
            background: #ffffff;
            border-top: 2px solid #e2e8f0;
            padding: 1rem 1.5rem;
            flex-shrink: 0;
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.04);
        }

        /* Section Cards in Modal */
        .form-section-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
            transition: var(--transition);
        }

        .form-section-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-color: #cbd5e1;
        }

        .form-section-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding-bottom: 0.75rem;
            margin-bottom: 1rem;
            border-bottom: 2px solid #f1f5f9;
        }

        .form-section-icon {
            font-size: 1.1rem;
            color: var(--primary);
            background: #eef2ff;
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            border: 1px solid #dbeafe;
            flex-shrink: 0;
        }

        .form-section-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
            line-height: 1.2;
        }

        .form-section-subtitle {
            font-size: 0.775rem;
            color: #64748b;
            margin: 0;
        }

        /* Form Labels & Controls */
        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.4rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .form-label i {
            color: var(--primary);
            font-size: 0.85rem;
            width: 16px;
            text-align: center;
        }

        .form-control,
        .form-select {
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            padding: 0.6rem 0.85rem;
            font-size: 0.875rem;
            color: #1e293b;
            background-color: #ffffff;
            transition: all 0.2s ease-in-out;
            height: auto;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3.5px rgba(0, 84, 166, 0.15);
            outline: none;
        }

        .form-control::placeholder {
            color: #94a3b8;
            font-size: 0.825rem;
        }

        .btn-submit-primary {
            background: linear-gradient(135deg, #0054A6 0%, #003870 100%);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.925rem;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0, 84, 166, 0.25);
            transition: all 0.2s ease;
        }

        .btn-submit-primary:hover {
            background: linear-gradient(135deg, #004385 0%, #002750 100%);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 12px -2px rgba(0, 84, 166, 0.35);
        }

        /* Map */
        #locationMap,
        #locationPickerMap {
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .map-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: var(--secondary);
            background: #f8f9fc;
        }

        .map-placeholder i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #d1d3e2;
        }

        /* Alert */
        .alert {
            border: none;
            border-radius: var(--border-radius);
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow-sm);
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
            }

            to {
                opacity: 0;
            }
        }

        /* Responsive */
        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
            }
        }

        @media (max-width: 768px) {
            .search-action-wrapper {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                max-width: 100%;
            }

            .action-group {
                flex-wrap: wrap;
            }

            .action-buttons {
                flex-wrap: wrap;
            }
        }

        /* Improved action buttons layout */
        .location-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .action-group {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        /* Custom styling for DataTables */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: var(--border-radius) !important;
            padding: 0.375rem 0.75rem !important;
            margin: 0 0.15rem !important;
            border: 1px solid transparent !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--gradient-primary) !important;
            color: white !important;
            border: none !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #eaecf4 !important;
            border: 1px solid #d1d3e2 !important;
        }

        .dataTables_filter {
            display: none;
        }

        /* Leaflet popup styling */
        .leaflet-popup-content-wrapper {
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
        }

        .leaflet-popup-content {
            font-family: 'Poppins', sans-serif;
        }

    </style>
</head>

<body>

    @include('layouts.sidebar')

    <!-- Main Content -->
    <div class="main-content">

        <!-- Top Navbar with Enhanced Design -->
        <header class="top-navbar">
            <div class="navbar-left">
                <h3>Detail Lokasi</h3>
            </div>
            <div class="navbar-right">
                @auth
                <div class="navbar-right">
                    <div class="user-profile" onclick="toggleDropdown(event)">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0054A6&color=fff" alt="{{ Auth::user()->name }}">
                        <span>{{ Auth::user()->name }}</span>
                        <i class="fas fa-chevron-down" style="font-size: 0.8rem;"></i>
                    </div>

                    <div id="profileDropdown">
                        <p style="margin: 0 0 0.5rem 0; font-weight: 600;">{{ Auth::user()->name }}</p>
                        <p style="margin: 0 0 1rem 0; font-size: 0.8rem; color: #6c757d;">Administrator</p>
                        <hr>
                        <form method="POST" action="{{ route('logout') }}" class="w-100">
                            @csrf
                            <button type="submit" class="btn btn-link text-danger p-0 w-100">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
                @endauth
            </div>
        </header>

        <!-- Content Area -->
        <div class="content-wrapper">
            <!-- Location Actions -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="location-actions">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLocationModal">
                            <i class="fas fa-plus me-2"></i>Tambah Lokasi
                        </button>

                        <div class="action-group">
                            <a href="{{ route('admin.lokasi.export') }}" class="btn btn-success">
                                <i class="fas fa-file-export me-2"></i> Export
                            </a>
                            <!-- Tombol Import -->
                            <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#importModal">
                                <i class="fas fa-file-import me-2"></i> Import
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Import -->
            <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="importModalLabel">
                                <i class="fas fa-file-import me-2"></i> Import Data Lokasi
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('admin.lokasi.import') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="fileImport" class="form-label">Pilih File Excel</label>
                                    <input type="file" name="file" id="fileImport" class="form-control" accept=".xls,.xlsx" required>
                                    <small class="text-muted">Hanya mendukung file Excel (.xls, .xlsx)</small>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Import</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @if(session('success'))
            <div class="alert alert-success" id="success-alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger" id="error-alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Locations Table (Dinamis) -->
            <div class="card">
                <div class="card-header">
                    <div>
                        <h5 class="card-title mb-0">Daftar Lokasi</h5>
                        <p class="card-subtitle">Total {{ $places->count() }} lokasi terdaftar</p>
                    </div>
                </div>

                <div class="card-body">
                    {{-- Cari & Hapus Terpilih --}}
                    <div class="search-action-wrapper">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" placeholder="Cari lokasi...">
                        </div>

                        <form action="{{ route('admin.locations.deleteSelected') }}" method="POST"
                            id="deleteSearchResultForm" class="delete-selected-form">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="selected_ids" id="selected_ids">
                            <button type="button" id="btnDeleteSearchResult" class="btn btn-danger" disabled title="Ketik kata kunci pada pencarian untuk mengaktifkan">
                                <i class="fas fa-trash-alt me-2"></i> Hapus Hasil Pencarian
                            </button>
                        </form>
                    </div>

                    <div class="table-responsive">
                        {{-- Tabel lokasi --}}
                        <table id="locationsTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Provider</th>
                                    <th>Alamat</th>
                                    <th>Desa</th>
                                    <th>Kecamatan</th>
                                    <th>Tinggi</th>
                                    <th>Jumlah Penyewa</th>
                                    <th>Jumlah Kaki</th>
                                    <th>Tahun</th>
                                    <th>Pemilik Lahan</th>
                                    <th>Masa Sewa</th>
                                    <th>Tanggal Survei</th>
                                    <th>Lama Sewa Lahan</th>
                                    <th>Penanggung Jawab</th>
                                    <th>Email</th>
                                    <th>No Telepon</th>
                                    <th>Tgl Rekomendasi Surat</th>
                                    <th>No Surat Pengantar</th>
                                    <th>No Surat Rekomendasi</th>
                                    <th>Latitude</th>
                                    <th>Longitude</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($places as $index => $lokasi)
                                <tr data-id="{{ $lokasi->id }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $lokasi->provider }}</td>
                                    <td>{{ $lokasi->alamat }}</td>
                                    <td>{{ $lokasi->desa }}</td>
                                    <td>{{ $lokasi->kecamatan }}</td>
                                    <td>{{ $lokasi->tinggi }}</td>
                                    <td>{{ $lokasi->jumlah_penyewa }}</td>
                                    <td>{{ $lokasi->jumlah_kaki }}</td>
                                    <td>{{ $lokasi->tahun }}</td>
                                    <td>{{ $lokasi->pemilik_lahan }}</td>
                                    <td>{{ $lokasi->masa_sewa }}</td>
                                    <td>{{ $lokasi->tanggal_survei }}</td>
                                    <td>{{ $lokasi->lama_sewa_lahan }}</td>
                                    <td>{{ $lokasi->penanggung_jawab }}</td>
                                    <td>{{ $lokasi->email }}</td>
                                    <td>{{ $lokasi->no_telepon }}</td>
                                    <td>{{ $lokasi->tgl_rekomendasi_surat }}</td>
                                    <td>{{ $lokasi->no_surat_pengantar }}</td>
                                    <td>{{ $lokasi->no_surat_rekomendasi }}</td>
                                    <td>{{ $lokasi->latitude }}</td>
                                    <td>{{ $lokasi->longitude }}</td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('lokasi.show', $lokasi->id) }}"
                                                class="btn btn-sm btn-info" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('lokasi.edit', $lokasi->id) }}"
                                                class="btn btn-sm btn-warning" title="Edit Data">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('lokasi.destroy', $lokasi->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Location Map Preview -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title">Peta Lokasi</h5>
            </div>
            <div class="card-body">
                <div id="locationMap" style="height: 400px; border-radius: 5px;">
                    <div class="map-placeholder">
                        <i class="fas fa-map-marked-alt"></i>
                        <p>Peta akan menampilkan lokasi yang dipilih</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Location Modal -->
    <div class="modal fade" id="addLocationModal" tabindex="-1" aria-labelledby="addLocationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <form id="locationForm" action="{{ route('lokasi.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title font-weight-bold text-primary" id="addLocationModalLabel">
                            <i class="fas fa-plus-circle me-2"></i>Tambah Lokasi Baru
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        
                        <!-- Section 1: Informasi Provider & Kontak -->
                        <div class="form-section-card">
                            <div class="form-section-header">
                                <div class="form-section-icon">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div>
                                    <h6 class="form-section-title">Informasi Provider</h6>
                                    <p class="form-section-subtitle">Detail identitas penyedia menara dan penanggung jawab</p>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-building"></i>Provider <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" name="provider" placeholder="Contoh: PT Mitratel" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-user-tie"></i>Penanggung Jawab
                                    </label>
                                    <input type="text" class="form-control" name="penanggung_jawab" placeholder="Contoh: Ahmad Subagyo">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-envelope"></i>Email
                                    </label>
                                    <input type="text" class="form-control" name="email" placeholder="Contoh: admin@mitratel.co.id (opsional)">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-phone"></i>No Telepon
                                    </label>
                                    <input type="text" class="form-control" name="no_telepon" placeholder="Contoh: 081234567890">
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Lokasi & Koordinat -->
                        <div class="form-section-card">
                            <div class="form-section-header">
                                <div class="form-section-icon">
                                    <i class="fas fa-map-marked-alt"></i>
                                </div>
                                <div>
                                    <h6 class="form-section-title">Lokasi & Koordinat</h6>
                                    <p class="form-section-subtitle">Alamat wilayah, kecamatan, desa, dan penandaan titik koordinat</p>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">
                                        <i class="fas fa-map-marker-alt"></i>Alamat Lengkap
                                    </label>
                                    <textarea class="form-control" name="alamat" id="locationAddress" rows="2" placeholder="Contoh: Jl. Raya Kalidawir No. 45"></textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-map"></i>Kecamatan <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" name="kecamatan" id="add_kecamatan" required>
                                        <option value="">-- Pilih Kecamatan --</option>
                                        @php $kecamatanAddList = array_keys(config('wilayah.kecamatan_desa', [])); sort($kecamatanAddList); @endphp
                                        @foreach ($kecamatanAddList as $kec)
                                            <option value="{{ $kec }}">{{ $kec }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-home"></i>Desa <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" name="desa" id="add_desa" required disabled>
                                        <option value="">-- Pilih Kecamatan dulu --</option>
                                    </select>
                                    <small class="text-muted d-block mt-1" id="add_desa_hint">Pilih kecamatan terlebih dahulu untuk memuat daftar desa.</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-compass"></i>Latitude <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" name="latitude" id="locationLat" placeholder="Contoh: -8.064632" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-compass"></i>Longitude <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" name="longitude" id="locationLng" placeholder="Contoh: 111.900006" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">
                                        <i class="fas fa-map-pin"></i>Pin Lokasi di Peta
                                    </label>
                                    <div id="locationPickerMap" style="height: 250px; border-radius: 8px; overflow: hidden; border: 1px solid #cbd5e1;"></div>
                                    <small class="text-muted d-block mt-1">Klik pada peta untuk menandai atau menggeser posisi lokasi</small>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Spesifikasi Menara -->
                        <div class="form-section-card">
                            <div class="form-section-header">
                                <div class="form-section-icon">
                                    <i class="fas fa-broadcast-tower"></i>
                                </div>
                                <div>
                                    <h6 class="form-section-title">Spesifikasi Menara</h6>
                                    <p class="form-section-subtitle">Dimensi fisik, kapasitas penyewa, dan tahun konstruksi</p>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-ruler-vertical"></i>Tinggi (meter)
                                    </label>
                                    <input type="number" step="0.01" class="form-control" name="tinggi" placeholder="Contoh: 42.50">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-users"></i>Jumlah Penyewa
                                    </label>
                                    <input type="number" class="form-control" name="jumlah_penyewa" placeholder="Contoh: 3">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-cubes"></i>Jumlah Kaki
                                    </label>
                                    <input type="number" class="form-control" name="jumlah_kaki" placeholder="Contoh: 4">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-calendar-alt"></i>Tahun Pembangunan
                                    </label>
                                    <input type="number" class="form-control" name="tahun" min="1900" max="2100" placeholder="Contoh: 2020">
                                </div>
                            </div>
                        </div>

                        <!-- Section 4: Administrasi & Sewa -->
                        <div class="form-section-card mb-0">
                            <div class="form-section-header">
                                <div class="form-section-icon">
                                    <i class="fas fa-file-contract"></i>
                                </div>
                                <div>
                                    <h6 class="form-section-title">Administrasi & Sewa</h6>
                                    <p class="form-section-subtitle">Informasi kepemilikan lahan, survei, dan nomor dokumen perizinan</p>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-user-shield"></i>Pemilik Lahan
                                    </label>
                                    <input type="text" class="form-control" name="pemilik_lahan" placeholder="Contoh: H. Ahmad">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-clock"></i>Masa Sewa
                                    </label>
                                    <input type="text" class="form-control" name="masa_sewa" placeholder="Contoh: 2020 - 2030">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-calendar-alt"></i>Tanggal Mulai Sewa
                                    </label>
                                    <input type="date" class="form-control" name="tanggal_mulai_sewa">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-calendar-check"></i>Tanggal Survei
                                    </label>
                                    <input type="date" class="form-control" name="tanggal_survei">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-hourglass-half"></i>Lama Sewa Lahan (tahun)
                                    </label>
                                    <input type="number" class="form-control" name="lama_sewa_lahan" placeholder="Contoh: 10">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-calendar-day"></i>Tanggal Rekomendasi Surat
                                    </label>
                                    <input type="date" class="form-control" name="tgl_rekomendasi_surat">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-file-alt"></i>No Surat Pengantar
                                    </label>
                                    <input type="text" class="form-control" name="no_surat_pengantar" placeholder="Contoh: 500/123/2023">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">
                                        <i class="fas fa-file-signature"></i>No Surat Rekomendasi
                                    </label>
                                    <input type="text" class="form-control" name="no_surat_rekomendasi" placeholder="Contoh: 050/456/REK/2023">
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary px-4 py-2" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Batal
                        </button>
                        <button type="submit" class="btn btn-submit-primary">
                            <i class="fas fa-save me-1.5"></i>Simpan Lokasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder@2.4.0/dist/Control.Geocoder.js"></script>

    <script>
        // custom icon

        const customIcon = L.icon({
            iconUrl: '/img/antenna.png',
            iconSize: [32, 37],
            iconAnchor: [16, 37],
            popupAnchor: [0, -37]
        });

        // Variabel global untuk peta
        let pickerMap = null;
        let pickerMarker = null;
        let mainMap = null;
        let currentMainMarker = null;
        let streetLayer, satelliteLayer;
        let filterSedangAktif = false;
        window.tempLines = [];

        // Fungsi untuk mendapatkan alamat dari koordinat
        function getAddressFromCoords(lat, lng, callback) {
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                .then(response => response.json())
                .then(data => {
                    if (data.address) {
                        const address = data.display_name ||
                            `${data.address.road || ''}, ${data.address.village || data.address.town || data.address.city || ''}`;
                        callback(address);
                    } else {
                        callback('Nama jalan tidak ditemukan');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    callback('Gagal mendapatkan nama jalan');
                });
        }

        const places = @json($places);

        // Fungsi untuk inisialisasi peta utama
        function initMainMap() {
            if (!mainMap) {
                mainMap = L.map('locationMap', {
                    preferCanvas: true,
                    zoomControl: false
                }).setView([-8.0646325, 111.9000061], 11);

                // Layer Jalan (default)
                streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: false
                }).addTo(mainMap);

                const markersData = [];

                fetch('/geojson/tulungagung.geojson')
                    .then(res => res.json())
                    .then(data => {
                        const defaultStyle = {
                            color: '#198754',
                            weight: 2,
                            fillColor: '#9ad1a7',
                            fillOpacity: 0.1
                        };

                        const highlightStyle = {
                            color: '#0d6efd',
                            weight: 2,
                            fillColor: '#0d6efd',
                            fillOpacity: 0.3
                        };

                        const tulungagungBorder = L.geoJSON(data, {
                            style: defaultStyle,
                            onEachFeature: function(feature, layer) {
                                layer.on({
                                    mouseover: function(e) {
                                        e.target.setStyle(highlightStyle);
                                        e.target.bringToFront();
                                    },
                                    mouseout: function(e) {
                                        e.target.setStyle(defaultStyle);
                                    }
                                });
                            }
                        }).addTo(mainMap);

                        mainMap.fitBounds(tulungagungBorder.getBounds());
                    });

                // Tambahkan marker ke peta
                let allMarkers = [];

                places.forEach(place => {
                    if (place.latitude && place.longitude) {
                        const marker = L.marker([place.latitude, place.longitude], {
                            icon: customIcon
                        }).addTo(mainMap);

                        marker.bindPopup(`<strong>${place.provider}</strong><br>${place.alamat || ''}`);

                        marker.on('click', function() {
                            if (window.tempLines) {
                                window.tempLines.forEach(l => mainMap.removeLayer(l));
                                window.tempLines = [];
                            }
                            updateDetailPanel(place); // klik marker
                        });

                        markersData.push({
                            lat: place.latitude,
                            lng: place.longitude,
                            ...place
                        });

                        allMarkers.push({
                            marker: marker,
                            provider: place.provider,
                            alamat: place.alamat,
                            latitude: place.latitude,
                            longitude: place.longitude
                        });
                    }
                });

                // Sembunyikan placeholder
                document.querySelector('#locationMap .map-placeholder').style.display = 'none';

                // Pastikan ukuran peta benar
                setTimeout(() => {
                    mainMap.invalidateSize();
                }, 100);

                // Tambahkan kontrol pencarian alamat
                let searchMarkers = [];

                function clearSearchMarkers() {
                    searchMarkers.forEach(marker => mainMap.removeLayer(marker));
                    searchMarkers = [];
                }
                // Tambahkan kontrol pencarian alamat
                const searchControl = L.Control.extend({
                    onAdd: function(map) {
                        const container = L.DomUtil.create('div', 'leaflet-bar leaflet-control leaflet-control-custom');
                        container.style.background = '#fff';
                        container.style.padding = '5px';
                        container.style.borderRadius = '4px';

                        const input = L.DomUtil.create('input', '', container);
                        input.type = 'text';
                        input.placeholder = 'Cari provider/alamat...';
                        input.style.width = '150px';
                        input.style.padding = '4px';
                        input.style.border = '1px solid #ccc';
                        input.style.fontSize = '12px';

                        // Cegah klik & scroll tembus ke peta
                        L.DomEvent.disableClickPropagation(container);
                        L.DomEvent.disableScrollPropagation(container);

                        const resultsDiv = L.DomUtil.create('div', '', container);
                        resultsDiv.style.position = 'absolute';
                        resultsDiv.style.background = '#fff';
                        resultsDiv.style.border = '1px solid #ccc';
                        resultsDiv.style.width = '150px';
                        resultsDiv.style.maxHeight = '200px';
                        resultsDiv.style.overflowY = 'auto';
                        resultsDiv.style.display = 'none';
                        resultsDiv.style.zIndex = '1000';

                        // Event search
                        input.addEventListener('input', function() {
                            const query = input.value.trim();
                            if (query.length < 2) {
                                resultsDiv.style.display = 'none';
                                return;
                            }

                            fetch("{{ url('admin/search-locations') }}?q=" + encodeURIComponent(query))
                                .then(res => res.json())
                                .then(data => {
                                    resultsDiv.innerHTML = '';

                                    if (data.length) {
                                        data.forEach(place => {
                                            const item = document.createElement('div');
                                            item.style.padding = '5px';
                                            item.style.cursor = 'pointer';
                                            item.innerHTML = `<strong>${place.provider}</strong><br><small>${place.alamat || ''}</small>`;

                                            item.addEventListener('click', function() {
                                                // Geser peta ke lokasi
                                                mainMap.setView([place.latitude, place.longitude], 16);

                                                // Cari marker yang sudah ada di peta
                                                const tolerance = 0.00001;
                                                const existing = allMarkers.find(m =>
                                                    Math.abs(m.latitude - place.latitude) < tolerance &&
                                                    Math.abs(m.longitude - place.longitude) < tolerance
                                                );

                                                if (existing) {
                                                    existing.marker.openPopup();
                                                } else {
                                                    console.warn("Marker tidak ditemukan di peta.");
                                                }

                                                resultsDiv.style.display = 'none';
                                                input.value = '';
                                            });

                                            resultsDiv.appendChild(item);
                                        });

                                        resultsDiv.style.display = 'block';
                                    } else {
                                        resultsDiv.style.display = 'none';
                                    }
                                });
                        });

                        return container;
                    }
                });

                // Tambahkan ke peta
                mainMap.addControl(new searchControl({
                    position: 'topright'
                }));



            }

            mainMap.on('click', function(e) {
                if (filterSedangAktif) return;

                const currentZoom = mainMap.getZoom();
                const clickLatLng = e.latlng;

                // Hapus garis dan label sebelumnya
                if (window.tempLines) {
                    window.tempLines.forEach(l => mainMap.removeLayer(l));
                }
                window.tempLines = [];

                const sorted = places
                    .map(place => {
                        const distance = mainMap.distance(clickLatLng, L.latLng(place.latitude, place.longitude));
                        return {
                            place,
                            distance
                        };
                    })
                    .sort((a, b) => a.distance - b.distance);

                const koordinatSet = new Set();
                const nearest = [];
                for (const item of sorted) {
                    const key = `${item.place.latitude},${item.place.longitude}`;
                    if (!koordinatSet.has(key)) {
                        koordinatSet.add(key);
                        nearest.push(item);
                    }
                    if (nearest.length === 3) break;
                }

                nearest.forEach((item, index) => {
                    const destLatLng = L.latLng(item.place.latitude, item.place.longitude);
                    const line = L.polyline([clickLatLng, destLatLng], {
                        color: '#007bff',
                        weight: 2,
                        dashArray: '6, 6',
                        opacity: 0.7
                    }).addTo(mainMap);
                    window.tempLines.push(line);

                    const distanceText = `${Math.round(item.distance)} m`;
                    const label = L.divIcon({
                        className: 'distance-label',
                        html: `
        <div style="
                background-color: rgba(255, 255, 255, 0.8);
                border: none;
                padding: 5px 8px;
                border-radius: 3px;
                font-family: 'Segoe UI', Tahoma, sans-serif;
                color: #333;
                min-width: 100px;
                max-width: 140px;
                backdrop-filter: blur(3px);
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            ">
                <div style="
                    font-weight: 600;
                    font-size: 11px;
                    color: #0066cc;
                    margin-bottom: 1px;
                ">
                    ${index + 1}. ${item.place.provider}
                </div>
                <div style="
                    color: #444;
                    font-size: 10px;
                ">
                    <span>Jarak: </span><strong>${distanceText}</strong>
                </div>
            </div>
        `,
                        iconAnchor: [0, 0]
                    });

                    const midLatLng = L.latLng(
                        (clickLatLng.lat + destLatLng.lat) / 2,
                        (clickLatLng.lng + destLatLng.lng) / 2
                    );

                    const labelMarker = L.marker(midLatLng, {
                        icon: label,
                        interactive: false
                    }).addTo(mainMap);
                    window.tempLines.push(labelMarker);
                });
            });

            mainMap.on('zoomend', () => {
                const currentZoom = mainMap.getZoom();

                if (window.tempLines && window.tempLines.length) {
                    window.tempLines.forEach(layer => {
                        if (layer instanceof L.Marker && layer.options.icon?.options.className === 'distance-label') {
                            if (currentZoom < 13) {
                                mainMap.removeLayer(layer);
                            } else {
                                mainMap.addLayer(layer);
                            }
                        }
                    });
                }
            });

            return mainMap;
        }

        // Global GeoJSON cache & Helper Point-in-Polygon Validasi Wilayah Tulungagung
        let tulungagungGeoJsonData = null;

        fetch('/geojson/tulungagung.geojson')
            .then(res => res.json())
            .then(data => {
                tulungagungGeoJsonData = data;
            })
            .catch(err => console.error('Gagal memuat GeoJSON Tulungagung:', err));

        function isPointInTulungagung(lat, lng) {
            if (!tulungagungGeoJsonData) return true;
            const point = [parseFloat(lng), parseFloat(lat)];
            if (isNaN(point[0]) || isNaN(point[1])) return false;

            function pointInRing(pt, ring) {
                let x = pt[0], y = pt[1];
                let inside = false;
                for (let i = 0, j = ring.length - 1; i < ring.length; j = i++) {
                    let xi = ring[i][0], yi = ring[i][1];
                    let xj = ring[j][0], yj = ring[j][1];
                    let intersect = ((yi > y) !== (yj > y)) && (x < (xj - xi) * (y - yi) / (yj - yi) + xi);
                    if (intersect) inside = !inside;
                }
                return inside;
            }

            const features = tulungagungGeoJsonData.features || [tulungagungGeoJsonData];
            for (const feature of features) {
                const geom = feature.geometry;
                if (geom.type === 'Polygon') {
                    if (pointInRing(point, geom.coordinates[0])) return true;
                } else if (geom.type === 'MultiPolygon') {
                    for (const poly of geom.coordinates) {
                        if (pointInRing(point, poly[0])) return true;
                    }
                }
            }
            return false;
        }

        function showBoundaryWarning(message) {
            const msg = message || 'Lokasi harus berada dalam wilayah Kabupaten Tulungagung';
            let toast = document.getElementById('tulungagungBoundaryToast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'tulungagungBoundaryToast';
                toast.style.cssText = 'position: fixed; bottom: 24px; right: 24px; z-index: 99999; background-color: #dc3545; color: white; padding: 12px 20px; border-radius: 8px; font-weight: 500; font-size: 0.9rem; box-shadow: 0 4px 15px rgba(220,53,69,0.3); font-family: Poppins, sans-serif; display: flex; align-items: center; gap: 10px; transition: all 0.3s ease; transform: translateY(0);';
                document.body.appendChild(toast);
            }
            toast.innerHTML = '<i class="fas fa-exclamation-triangle" style="font-size: 1.1rem;"></i> <span>' + msg + '</span>';
            toast.style.opacity = '1';
            toast.style.display = 'flex';
            clearTimeout(window.boundaryToastTimeout);
            window.boundaryToastTimeout = setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => { toast.style.display = 'none'; }, 300);
            }, 3500);
        }

        // Fungsi untuk inisialisasi peta di modal
        function initPickerMap() {
            if (!pickerMap) {
                pickerMap = L.map('locationPickerMap').setView([-8.0656, 111.9025], 11);

                let lastValidLatLng = null;

                // Tampilkan shading biru transparan batas wilayah Kabupaten Tulungagung
                const renderBorder = (geojson) => {
                    const borderLayer = L.geoJSON(geojson, {
                        style: {
                            color: '#0054A6',
                            weight: 2,
                            fillColor: '#0054A6',
                            fillOpacity: 0.18
                        }
                    }).addTo(pickerMap);
                    pickerMap.fitBounds(borderLayer.getBounds());
                };

                if (tulungagungGeoJsonData) {
                    renderBorder(tulungagungGeoJsonData);
                } else {
                    fetch('/geojson/tulungagung.geojson')
                        .then(res => res.json())
                        .then(data => {
                            tulungagungGeoJsonData = data;
                            renderBorder(data);
                        });
                }

                function updatePickerMarker(latlng) {
                    // Validasi point-in-polygon: Tolak jika di luar batas Tulungagung
                    if (!isPointInTulungagung(latlng.lat, latlng.lng)) {
                        showBoundaryWarning('Lokasi harus berada dalam wilayah Kabupaten Tulungagung');
                        return false;
                    }

                    lastValidLatLng = latlng;

                    // Hapus marker lama jika ada
                    if (pickerMarker) {
                        pickerMap.removeLayer(pickerMarker);
                    }

                    // Tambahkan marker baru
                    pickerMarker = L.marker(latlng, {
                        draggable: true,
                        icon: L.divIcon({
                            html: '<i class="fas fa-map-marker-alt" style="color: #0054A6; font-size: 30px;"></i>',
                            className: 'my-div-icon'
                        })
                    }).addTo(pickerMap);

                    // Update input latitude & longitude
                    document.getElementById('locationLat').value = latlng.lat.toFixed(6);
                    document.getElementById('locationLng').value = latlng.lng.toFixed(6);

                    // Ambil alamat dari koordinat dan tampilkan ke form
                    getAddressFromCoords(latlng.lat, latlng.lng, function(address) {
                        document.getElementById('locationAddress').value = address;
                    });

                    // Event saat marker digeser (dragend)
                    pickerMarker.on('dragend', function(e) {
                        const newLatLng = e.target.getLatLng();
                        if (!isPointInTulungagung(newLatLng.lat, newLatLng.lng)) {
                            showBoundaryWarning('Lokasi harus berada dalam wilayah Kabupaten Tulungagung');
                            if (lastValidLatLng) {
                                pickerMarker.setLatLng(lastValidLatLng);
                            }
                            return;
                        }

                        lastValidLatLng = newLatLng;
                        document.getElementById('locationLat').value = newLatLng.lat.toFixed(6);
                        document.getElementById('locationLng').value = newLatLng.lng.toFixed(6);

                        getAddressFromCoords(newLatLng.lat, newLatLng.lng, function(address) {
                            document.getElementById('locationAddress').value = address;
                        });
                    });

                    return true;
                }

                // Layer Jalan (default)
                const pickerStreetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap'
                }).addTo(pickerMap);

                // Layer Satelit (opsional)
                const pickerSatelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    attribution: 'Satelit: Esri'
                });

                // Tambahkan kontrol layer
                const baseLayers = {
                    "Jalan": pickerStreetLayer,
                    "Satelit": pickerSatelliteLayer
                };
                L.control.layers(baseLayers).addTo(pickerMap);

                // Event klik untuk menambah marker
                pickerMap.on('click', function(e) {
                    updatePickerMarker(e.latlng);
                });
            }
            return pickerMap;
        }

        // Fungsi untuk update marker di peta utama
        function updateMainMarker(lat, lng, namaTempat, alamat) {
            const map = initMainMap();
            map.setView([lat, lng], 15);

            // Hapus marker lama jika ada
            if (currentMainMarker) {
                map.removeLayer(currentMainMarker);
            }

            // Tambahkan marker baru
            currentMainMarker = L.marker([lat, lng], {
                icon: customIcon
            }).addTo(map);

            // Dapatkan alamat dan tampilkan popup
            getAddressFromCoords(lat, lng, function(address) {
                currentMainMarker.bindPopup(`
                    <b>${namaTempat}</b><br>
                    ${alamat}<br>
                    <small>${address}</small>
                `).openPopup();
            });
        }

        // Inisialisasi saat dokumen siap
        $(document).ready(function() {
            // Inisialisasi DataTable dengan nomor urut dinamis
            const locationsTable = $('#locationsTable').DataTable({
                paging: true,
                info: true,
                responsive: true,
                searching: true,
                order: [],
                columnDefs: [
                    { orderable: false, searchable: false, targets: 0 }
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json'
                },
                drawCallback: function(settings) {
                    const api = this.api();
                    const info = api.page.info();
                    api.column(0, { search: 'applied', order: 'applied', page: 'current' }).nodes().each(function(cell, i) {
                        cell.innerHTML = info.start + i + 1;
                    });
                }
            });

            // Event klik baris tabel
            $('#locationsTable').on('click', 'tbody tr', function(e) {
                if ($(e.target).closest('.action-buttons, button, a, form').length) {
                    return;
                }
                const coords = $(this).find('td:eq(3)').text().trim().split(',');
                const lat = parseFloat(coords[0]);
                const lng = parseFloat(coords[1]);
                const namaTempat = $(this).find('td:eq(1)').text().trim();
                const alamat = $(this).find('td:eq(2)').text().trim();

                if (!isNaN(lat) && !isNaN(lng)) {
                    updateMainMarker(lat, lng, namaTempat, alamat);
                } else {
                    console.error("Koordinat tidak valid:", coords);
                }
            });

            // Inisialisasi peta picker saat modal dibuka
            $('#addLocationModal').on('shown.bs.modal', function() {
                const map = initPickerMap();
                setTimeout(() => {
                    map.invalidateSize();
                }, 300);
            });

            // Reset form saat modal ditutup
            $('#addLocationModal').on('hidden.bs.modal', function() {
                document.getElementById('locationForm').reset();
                if (pickerMarker) {
                    pickerMap.removeLayer(pickerMarker);
                    pickerMarker = null;
                }
            });

            // Animasi untuk alert success
            if ($('#success-alert').length) {
                setTimeout(function() {
                    $('#success-alert').addClass('fade-out');
                    setTimeout(() => $('#success-alert').remove(), 500);
                }, 3000);
            }

            // Logika Tombol Hapus Hasil Pencarian
            const searchInput = $('#searchInput');
            const btnDeleteSearchResult = $('#btnDeleteSearchResult');
            const deleteSearchResultForm = $('#deleteSearchResultForm');

            function updateDeleteButtonState() {
                const keyword = searchInput.val().trim();
                if (keyword.length > 0) {
                    btnDeleteSearchResult.prop('disabled', false);
                    btnDeleteSearchResult.attr('title', 'Hapus semua data hasil pencarian "' + keyword + '"');
                } else {
                    btnDeleteSearchResult.prop('disabled', true);
                    btnDeleteSearchResult.attr('title', 'Ketik kata kunci pada pencarian untuk mengaktifkan');
                }
            }

            // Input pencarian custom terhubung dengan DataTables
            searchInput.on('input', function() {
                locationsTable.search(this.value).draw();
                updateDeleteButtonState();
            });

            btnDeleteSearchResult.on('click', function(e) {
                e.preventDefault();
                const keyword = searchInput.val().trim();
                if (!keyword) {
                    alert('Kolom pencarian masih kosong! Silakan masukkan kata kunci pencarian terlebih dahulu sebelum menghapus hasil pencarian.');
                    return;
                }

                // Ambil semua node baris yang cocok dengan filter pencarian aktif (lintas seluruh halaman)
                const matchedNodes = locationsTable.rows({ search: 'applied' }).nodes().toArray();
                const ids = matchedNodes.map(tr => $(tr).data('id') || $(tr).attr('data-id')).filter(Boolean);

                if (ids.length === 0) {
                    alert('Tidak ada data lokasi yang ditemukan untuk hasil pencarian "' + keyword + '".');
                    return;
                }

                const confirmMessage = 'PERINGATAN!\n\n' +
                    'Anda akan MENGHAPUS SEMUA (' + ids.length + ') data lokasi hasil pencarian dengan kata kunci: "' + keyword + '".\n\n' +
                    'Tindakan ini bersifat permanen dan tidak dapat dibatalkan.\nApakah Anda yakin ingin melanjutkan?';

                if (confirm(confirmMessage)) {
                    $('#selected_ids').val(ids.join(','));
                    deleteSearchResultForm.submit();
                }
            });

            // Profile dropdown toggle
            window.toggleDropdown = function(e) {
                if (e) e.stopPropagation();
                const dropdown = document.getElementById("profileDropdown");
                if (dropdown) {
                    dropdown.style.display = "";
                    dropdown.classList.toggle("active");
                }
            };

            // Close dropdown when clicking outside
            document.addEventListener('click', function(event) {
                const dropdown = document.getElementById("profileDropdown");
                const profile = document.querySelector(".user-profile");
                if (dropdown && profile) {
                    if (!profile.contains(event.target) && !dropdown.contains(event.target)) {
                        dropdown.style.display = "";
                        dropdown.classList.remove("active");
                    }
                }
            });
        });

        // Inisialisasi peta utama
        const map = initMainMap();

        // pop up succes akan hilang otomatis setelah 2 detik (2000 ms)
        setTimeout(function() {
            var alert = document.getElementById('success-alert');
            if (alert) {
                alert.style.transition = "opacity 0.5s ease";
                alert.style.opacity = "0";
                setTimeout(() => {
                    alert.remove();
                }, 500);
            }
        }, 2000);
    </script>

    <!-- ===== Cascading Dropdown: Kecamatan → Desa (Modal Tambah Lokasi) ===== -->
    <script>
    (function () {
        const addKecSelect  = document.getElementById('add_kecamatan');
        const addDesaSelect = document.getElementById('add_desa');
        const addDesaHint   = document.getElementById('add_desa_hint');
        const locationForm  = document.getElementById('locationForm');

        if (!addKecSelect || !addDesaSelect) return;

        // Pastikan awal dalam keadaan disabled
        addDesaSelect.disabled = true;
        addDesaSelect.required = true;

        async function loadDesaAdd(kecamatan) {
            if (!kecamatan) {
                addDesaSelect.innerHTML = '<option value="">-- Pilih Kecamatan dulu --</option>';
                addDesaSelect.disabled = true;
                addDesaSelect.value = '';
                if (addDesaHint) {
                    addDesaHint.textContent = 'Pilih kecamatan terlebih dahulu untuk memuat daftar desa.';
                    addDesaHint.className = 'text-muted';
                }
                return;
            }

            addDesaSelect.innerHTML = '<option value="">Memuat desa…</option>';
            addDesaSelect.disabled = true;

            try {
                const res  = await fetch(`/api/wilayah/desa/${encodeURIComponent(kecamatan)}`);
                const data = await res.json();

                addDesaSelect.disabled = false;
                addDesaSelect.innerHTML = '<option value="">-- Pilih Desa --</option>';

                data.desa.forEach(function (d) {
                    const opt       = document.createElement('option');
                    opt.value       = d;
                    opt.textContent = d;
                    addDesaSelect.appendChild(opt);
                });

                if (addDesaHint) {
                    addDesaHint.textContent = 'Silakan pilih desa terlebih dahulu.';
                    addDesaHint.className = 'text-muted';
                }
            } catch (err) {
                addDesaSelect.disabled = false;
                addDesaSelect.innerHTML = '<option value="">Gagal memuat desa</option>';
                console.error('loadDesaAdd error:', err);
            }
        }

        addKecSelect.addEventListener('change', function () {
            this.setCustomValidity('');
            addDesaSelect.setCustomValidity('');
            loadDesaAdd(this.value);
        });

        addDesaSelect.addEventListener('change', function () {
            if (this.value) {
                this.setCustomValidity('');
                if (addDesaHint) {
                    addDesaHint.textContent = 'Desa telah dipilih.';
                    addDesaHint.className = 'text-success';
                }
            }
        });

        if (locationForm) {
            locationForm.addEventListener('submit', function (e) {
                if (!addKecSelect.value) {
                    addKecSelect.setCustomValidity('Silakan pilih Kecamatan terlebih dahulu.');
                    addKecSelect.reportValidity();
                    e.preventDefault();
                    return false;
                }
                if (!addDesaSelect.value) {
                    addDesaSelect.setCustomValidity('Silakan pilih Desa terlebih dahulu.');
                    addDesaSelect.reportValidity();
                    if (addDesaHint) {
                        addDesaHint.textContent = 'Silakan pilih Desa terlebih dahulu.';
                        addDesaHint.className = 'text-danger fw-bold';
                    }
                    e.preventDefault();
                    return false;
                }

                // Validasi manual input koordinat Latitude & Longitude
                const latInput = document.getElementById('locationLat');
                const lngInput = document.getElementById('locationLng');
                if (latInput && lngInput) {
                    const latVal = parseFloat(latInput.value);
                    const lngVal = parseFloat(lngInput.value);
                    if (!isNaN(latVal) && !isNaN(lngVal)) {
                        if (typeof isPointInTulungagung === 'function' && !isPointInTulungagung(latVal, lngVal)) {
                            showBoundaryWarning('Koordinat harus berada dalam wilayah Kabupaten Tulungagung');
                            latInput.setCustomValidity('Koordinat harus berada dalam wilayah Kabupaten Tulungagung.');
                            latInput.reportValidity();
                            e.preventDefault();
                            return false;
                        } else {
                            latInput.setCustomValidity('');
                        }
                    }
                }
            });
        }

        // Reset dropdown desa ketika modal ditutup
        const addModal = document.getElementById('addLocationModal');
        if (addModal) {
            addModal.addEventListener('hidden.bs.modal', function () {
                addDesaSelect.innerHTML = '<option value="">-- Pilih Kecamatan dulu --</option>';
                addDesaSelect.disabled = true;
                addKecSelect.value = '';
                addKecSelect.setCustomValidity('');
                addDesaSelect.setCustomValidity('');
                if (addDesaHint) {
                    addDesaHint.textContent = 'Pilih kecamatan terlebih dahulu untuk memuat daftar desa.';
                    addDesaHint.className = 'text-muted';
                }
            });
        }
    })();
    </script>

</body>

</html>