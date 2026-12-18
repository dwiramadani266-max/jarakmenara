<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Provider - Admin Jarak Menara</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <style>
        :root {
            --primary: #0054A6;
            --primary-dark: #003c78;
            --secondary: #6c757d;
            --success: #1cc88a;
            --info: #36b9cc;
            --warning: #f6c23e;
            --danger: #e74a3b;
            --purple: #6f42c1;
            --light: #f8f9fc;
            --dark: #5a5c69;
            --border-radius: 0.5rem;
            --shadow-sm: 0 0.15rem 0.35rem rgba(0,0,0,0.08);
            --shadow-md: 0 0.35rem 0.75rem rgba(0,0,0,0.1);
            --transition: all 0.3s ease;
        }

        /* Fix pagination SVG icon sizing & hide duplicate result text */
        .custom-pagination svg,
        .pagination svg,
        nav[aria-label="Pagination Navigation"] svg {
            width: 1em !important;
            height: 1em !important;
            max-width: 1em !important;
            max-height: 1em !important;
            display: inline-block !important;
            vertical-align: middle !important;
        }

        /* Hapus teks 'Showing X to Y of Z results' duplikat dari komponen pagination */
        .custom-pagination p,
        .custom-pagination nav > div:first-child:not(:only-child),
        .custom-pagination nav > div > div:first-child {
            display: none !important;
        }

        /* Styling pagination Brand Navy (#1e2a78) */
        .custom-pagination .page-item.active .page-link {
            background-color: #1e2a78 !important;
            border-color: #1e2a78 !important;
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(30, 42, 120, 0.25);
        }
        .custom-pagination .page-link {
            color: #1e2a78;
            border-radius: 0.375rem;
            margin: 0 2px;
            font-size: 0.85rem;
            padding: 0.375rem 0.75rem;
            transition: all 0.2s ease;
        }
        .custom-pagination .page-link:hover {
            color: #003c78;
            background-color: #f0f4f9;
        }
        .custom-pagination .page-item.disabled .page-link {
            color: #a0aec0;
            background-color: #f8fafc;
            border-color: #edf2f7;
        }

        /* Remove DataTables sorting arrows & padding from non-sortable columns (checkbox, etc.) */
        table.dataTable thead th.no-sort,
        table.dataTable thead th:first-child {
            background-image: none !important;
            padding-right: 0.5rem !important;
            cursor: default !important;
        }
        table.dataTable thead th.no-sort::before,
        table.dataTable thead th.no-sort::after,
        table.dataTable thead th:first-child::before,
        table.dataTable thead th:first-child::after {
            content: "" !important;
            display: none !important;
        }

        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; color: #333; }
        .main-content { margin-left: 250px; padding: 20px; transition: var(--transition); }

        .top-navbar {
            background: white; box-shadow: var(--shadow-sm); padding: 0.8rem 2rem;
            display: flex; justify-content: space-between; align-items: center;
            border-radius: var(--border-radius); margin-bottom: 20px;
            position: relative;
            z-index: 1030;
        }
        .top-navbar h3 { margin: 0; font-weight: 700; color: var(--primary); font-size: 1.25rem; }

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

        .stat-card {
            background: white; border-radius: var(--border-radius); padding: 20px;
            box-shadow: var(--shadow-sm); border-left: 4px solid var(--primary); transition: var(--transition);
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
        .stat-card.udara { border-left-color: #36b9cc; }
        .stat-card.ducting { border-left-color: #6f42c1; }
        .stat-card.bentang { border-left-color: #1cc88a; }
        .stat-card.tiang { border-left-color: #fd7e14; }
        .stat-card.perusahaan { border-left-color: #e83e8c; }
        .stat-card .stat-title { font-size: 0.8rem; font-weight: 600; text-transform: uppercase; color: #858796; margin-bottom: 5px; }
        .stat-card .stat-value { font-size: 1.5rem; font-weight: 700; color: #5a5c69; }
        .stat-card .stat-icon { font-size: 2rem; opacity: 0.3; }

        .card-custom {
            background: white; border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm); border: none; margin-bottom: 20px;
        }
        .card-custom .card-header {
            background: white; border-bottom: 1px solid #e3e6f0; padding: 15px 20px;
            font-weight: 700; color: var(--primary);
            display: flex; justify-content: space-between; align-items: center;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        #foMap { height: 400px; width: 100%; border-radius: 0 0 var(--border-radius) var(--border-radius); z-index: 1; }

        .table-custom { width: 100%; margin-bottom: 0; }
        .table-custom th {
            background-color: #f8f9fc; color: #4e73df; font-weight: 600;
            font-size: 0.82rem; text-transform: uppercase; border-bottom: 2px solid #e3e6f0; padding: 10px 12px;
        }
        .table-custom td { padding: 10px 12px; font-size: 0.88rem; vertical-align: middle; }

        .badge-udara { background-color: #e0f7fa; color: #00838f; padding: 4px 9px; border-radius: 12px; font-weight: 600; font-size: 0.78rem; }
        .badge-ducting { background-color: #f3e5f5; color: #6a1b9a; padding: 4px 9px; border-radius: 12px; font-weight: 600; font-size: 0.78rem; }

        .btn-primary-custom { background-color: var(--primary); color: white; border: none; padding: 8px 16px; border-radius: var(--border-radius); font-weight: 500; transition: var(--transition); }
        .btn-primary-custom:hover { background-color: var(--primary-dark); color: white; }

        .preview-table-container { max-height: 350px; overflow-y: auto; border: 1px solid #e3e6f0; border-radius: 5px; }
        .editable-cell { background-color: #fffde7; cursor: pointer; }
        .editable-cell:focus { background-color: #fff9c4; outline: 2px solid #f6c23e; }

        .detail-section-title {
            font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;
            color: var(--primary); background: #e8f0ff; padding: 5px 10px;
            border-radius: 4px; margin: 12px 0 6px;
        }
        .coord-box {
            background: #f0f8ff; border: 1px solid #b8d4f0; border-radius: 6px;
            padding: 8px 12px; font-family: monospace; font-size: 0.85rem;
        }

        /* Styling Nama, Titik & Garis Batas Kecamatan */
        .kecamatan-map-container {
            text-align: center;
            pointer-events: auto;
            cursor: pointer;
            transform: translate(-50%, -50%);
        }
        .kecamatan-pin-badge {
            background: #2e285c;
            color: #ffffff;
            border: 2px solid #ffffff;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.35);
            margin-bottom: 2px;
            transition: transform 0.2s ease, background-color 0.2s ease;
        }
        .kecamatan-map-container:hover .kecamatan-pin-badge {
            transform: scale(1.2);
            background: #e74c3c;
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
    </style>
</head>
<body>
    @include('layouts.sidebar')

    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-network-wired text-primary fa-lg"></i>
                <h3>Modul Data Provider</h3>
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

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-triangle me-2"></i> <strong>Upload / Data Gagal Disimpan:</strong>
                <ul class="mb-0 ps-3 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif





        <!-- Table Card -->
        <div class="card-custom">
            <div class="card-header flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-list-alt me-1"></i> Data Jaringan Provider
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#modalAddFO">
                        <i class="fas fa-plus me-1"></i> Tambah
                    </button>
                    <a href="{{ route('admin.fiber-optic.download-template') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-download me-1"></i> Template
                    </a>
                    <a href="{{ route('admin.fiber-optic.export') }}" class="btn btn-outline-success">
                        <i class="fas fa-file-export me-1"></i> Export
                    </a>
                    <button class="btn btn-outline-danger" id="btnDeleteSelected" style="display:none;" onclick="deleteSelectedRows()">
                        <i class="fas fa-trash me-1"></i> Hapus (<span id="selectedCount">0</span>)
                    </button>
                    @if($stats['total'] > 0)
                        <form action="{{ route('admin.fiber-optic.delete-all') }}" method="POST" onsubmit="return confirm('APAKAH ANDA YAKIN?\n\nTindakan ini akan MENGHAPUS PERMANEN SELURUH ({{ $stats['total'] }}) DATA Provider yang tersimpan!');" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger text-white">
                                <i class="fas fa-trash-alt me-1"></i> Hapus Semua
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="card-body">
                <!-- Search & Filter -->
                <form method="GET" action="{{ route('admin.fiber-optic.index') }}" class="row g-2 mb-3">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control" placeholder="Cari Site ID, Badan Usaha, Jalur..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select name="tipe_jaringan" class="form-select" onchange="this.form.submit()">
                            <option value="">-- Semua Tipe Jaringan --</option>
                            <option value="Udara" {{ request('tipe_jaringan') == 'Udara' ? 'selected' : '' }}>Udara</option>
                            <option value="Ducting" {{ request('tipe_jaringan') == 'Ducting' ? 'selected' : '' }}>Ducting</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i> Filter</button>
                        @if(request()->hasAny(['search', 'tipe_jaringan']))
                            <a href="{{ route('admin.fiber-optic.index') }}" class="btn btn-secondary"><i class="fas fa-undo"></i></a>
                        @endif
                    </div>
                </form>

                <!-- Per-Page & Result Info (Top) -->
                <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
                    <label for="perPageSelect" class="text-muted mb-0" style="font-size:0.82rem;white-space:nowrap;">Tampilkan</label>
                    <select id="perPageSelect" class="form-select form-select-sm" style="width:auto;min-width:75px;font-size:0.82rem;" onchange="changePerPage(this.value)">
                        @foreach([15, 50, 100, 500, 1000] as $opt)
                            <option value="{{ $opt }}" {{ $perPage == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted" style="white-space:nowrap;">data per halaman — Menampilkan {{ $fiberOptics->firstItem() ?? 0 }} – {{ $fiberOptics->lastItem() ?? 0 }} dari {{ $fiberOptics->total() }} data</small>
                </div>
                <script>
                    function changePerPage(value) {
                        const url = new URL(window.location.href);
                        url.searchParams.set('per_page', value);
                        url.searchParams.delete('page'); // Reset ke halaman 1
                        window.location.href = url.toString();
                    }
                </script>

                <!-- Data Table -->
                <div class="table-responsive" style="font-size:0.82rem;">
                    <table id="fiberOpticTable" class="table table-hover table-custom align-middle" style="min-width:2200px;">
                        <thead>
                            <tr>
                                <th width="40" class="no-sort text-center"><input type="checkbox" id="selectAllCheckboxes" onclick="toggleSelectAll(this)" style="cursor: pointer;"></th>
                                <th width="40">No</th>
                                <th style="min-width:130px;">Badan Usaha</th>
                                <th style="min-width:160px;">Alamat Perusahaan</th>
                                <th style="min-width:130px;">Penanggung Jawab</th>
                                <th style="min-width:120px;">No. Telepon</th>
                                <th style="min-width:150px;">Email</th>
                                <th style="min-width:120px;">Site/Jaringan ID</th>
                                <th style="min-width:120px;">Koordinat Awal</th>
                                <th style="min-width:120px;">Koordinat Akhir</th>
                                <th style="min-width:120px;">Panjang (m)</th>
                                <th style="min-width:180px;">Alamat / Lokasi Jalur</th>
                                <th style="min-width:70px;">Tiang</th>
                                <th style="min-width:80px;">Tipe</th>
                                <th style="min-width:70px;">Core</th>
                                <th style="min-width:100px;">Diameter Kabel</th>
                                <th style="min-width:120px;">Warna Pengenal Tiang</th>
                                <th style="min-width:110px;" class="text-center">Surat Permohonan (PDF)</th>
                                <th style="min-width:110px;" class="text-center">Titik Koordinat (Excel)</th>
                                <th width="100" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($fiberOptics as $index => $fo)
                                <tr>
                                    <td><input type="checkbox" class="fo-checkbox" value="{{ $fo->id }}" onclick="updateSelectionState()"></td>
                                    <td>{{ $fiberOptics->firstItem() + $index }}</td>
                                    <td><small>{{ Str::limit($fo->badan_usaha ?? '-', 30) }}</small></td>
                                    <td><small class="text-muted">{{ Str::limit($fo->alamat_perusahaan ?? '-', 35) }}</small></td>
                                    <td><small>{{ $fo->penanggung_jawab ?? '-' }}</small></td>
                                    <td><small>{{ $fo->no_telepon ?? '-' }}</small></td>
                                    <td><small>{{ $fo->email ?? '-' }}</small></td>
                                    <td class="fw-bold text-primary">{{ $fo->site_id }}</td>
                                    <td>
                                        <small class="d-block text-muted" style="font-family:monospace;">{{ number_format($fo->latitude_awal ?? 0, 6) }}</small>
                                        <small class="d-block text-muted" style="font-family:monospace;">{{ number_format($fo->longitude_awal ?? 0, 6) }}</small>
                                    </td>
                                    <td>
                                        <small class="d-block text-muted" style="font-family:monospace;">{{ number_format($fo->latitude_akhir ?? 0, 6) }}</small>
                                        <small class="d-block text-muted" style="font-family:monospace;">{{ number_format($fo->longitude_akhir ?? 0, 6) }}</small>
                                    </td>
                                    <td><strong>{{ number_format($fo->panjang_bentang ?? 0, 0) }}</strong> m</td>
                                    <td><small class="text-muted">{{ Str::limit($fo->alamat_jalur ?? '-', 40) }}</small></td>
                                    <td class="text-center">{{ $fo->jumlah_tiang }}</td>
                                    <td>
                                        @if($fo->tipe_jaringan == 'Ducting')
                                            <span class="badge-ducting"><i class="fas fa-layer-group me-1"></i>Ducting</span>
                                        @else
                                            <span class="badge-udara"><i class="fas fa-wind me-1"></i>Udara</span>
                                        @endif
                                    </td>
                                    <td class="text-center"><span class="badge bg-secondary">{{ $fo->jumlah_core }}</span></td>
                                    <td class="text-center">{{ $fo->diameter_kabel ?? '-' }} mm</td>
                                    <td>{{ $fo->warna_pengenal_tiang ?? '-' }}</td>
                                    <td class="text-center">
                                        @if($fo->pdf_surat_permohonan)
                                            <a href="{{ asset($fo->pdf_surat_permohonan) }}" target="_blank" class="btn btn-sm btn-outline-danger" title="Lihat PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($fo->excel_koordinat)
                                            <a href="{{ asset($fo->excel_koordinat) }}" class="btn btn-sm btn-outline-success" title="Download Excel" download>
                                                <i class="fas fa-file-excel"></i>
                                            </a>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-1">
                                            <button class="btn btn-sm btn-info text-white" onclick="showDetailFO({{ $fo->id }})" title="Detail"><i class="fas fa-eye"></i></button>
                                            <button class="btn btn-sm btn-warning text-white" onclick="editFO({{ $fo->id }})" title="Edit"><i class="fas fa-edit"></i></button>
                                            <form action="{{ route('admin.fiber-optic.destroy', $fo->id) }}" method="POST" onsubmit="return confirm('Hapus data Provider ini?');" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="18" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-3x mb-2 d-block"></i>
                                        Belum ada data Provider. Klik <strong>+ Tambah</strong> atau gunakan <strong>Import Excel/PDF</strong>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Navigasi Nomor Halaman (Paling Bawah, di bawah tabel) -->
                <div class="custom-pagination mt-3 overflow-auto">
                    {{ $fiberOptics->withQueryString()->links('pagination::bootstrap-5') }}
                </div>

                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════
         MODAL TAMBAH
    ═══════════════════════════════════════════════════════════════════ -->
    <div class="modal fade" id="modalAddFO" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i> Tambah Data Provider</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.fiber-optic.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">

                        <!-- SEKSI 1: Data Perusahaan -->
                        <div class="detail-section-title"><i class="fas fa-building me-1"></i> Data Perusahaan / Badan Usaha</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Badan Usaha</label>
                                <input type="text" name="badan_usaha" class="form-control" placeholder="PT. Nama Perusahaan">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Penanggung Jawab</label>
                                <input type="text" name="penanggung_jawab" class="form-control" placeholder="Nama Penanggung Jawab">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Alamat Perusahaan</label>
                                <textarea name="alamat_perusahaan" class="form-control" rows="2" placeholder="Alamat lengkap perusahaan..."></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nomor Telepon (Kantor/HP)</label>
                                <input type="text" name="no_telepon" class="form-control" placeholder="08xxxx / 031-xxxx">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email</label>
                                <input type="text" name="email" class="form-control" placeholder="email@perusahaan.com (opsional)">
                            </div>
                        </div>

                        <!-- SEKSI 2: Data Jaringan -->
                        <div class="detail-section-title mt-3"><i class="fas fa-network-wired me-1"></i> Data Jaringan Provider</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Site / Jaringan ID</label>
                                <input type="text" name="site_id" class="form-control" placeholder="Contoh: FO-TLG-001">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tipe Jaringan</label>
                                <select name="tipe_jaringan" class="form-select">
                                    <option value="">-- Pilih Tipe --</option>
                                    <option value="Udara">Udara</option>
                                    <option value="Ducting">Ducting</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Alamat / Lokasi Jalur Provider</label>
                                <textarea name="alamat_jalur" class="form-control" rows="2" placeholder="Jl. Raya ..., Desa ..., Kecamatan ..."></textarea>
                            </div>
                        </div>

                        <!-- SEKSI 3: Koordinat -->
                        <div class="detail-section-title mt-3"><i class="fas fa-map-pin me-1"></i> Titik Koordinat (Decimal Degree)</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Latitude Awal</label>
                                <input type="number" step="any" name="latitude_awal" class="form-control" placeholder="-8.066500">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Longitude Awal</label>
                                <input type="number" step="any" name="longitude_awal" class="form-control" placeholder="111.902100">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Latitude Akhir</label>
                                <input type="number" step="any" name="latitude_akhir" class="form-control" placeholder="-8.072100">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Longitude Akhir</label>
                                <input type="number" step="any" name="longitude_akhir" class="form-control" placeholder="111.915200">
                            </div>
                        </div>

                        <!-- SEKSI 4: Spesifikasi Fisik -->
                        <div class="detail-section-title mt-3"><i class="fas fa-cog me-1"></i> Spesifikasi Fisik Kabel</div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Panjang Bentang (m)</label>
                                <input type="number" step="any" name="panjang_bentang" class="form-control" placeholder="1500">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jumlah Tiang</label>
                                <input type="number" name="jumlah_tiang" class="form-control" placeholder="30">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jumlah Core</label>
                                <input type="number" name="jumlah_core" class="form-control" placeholder="48">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Diameter Kabel (mm)</label>
                                <input type="number" step="any" name="diameter_kabel" class="form-control" placeholder="14.5">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Warna Pengenal Tiang</label>
                                <input type="text" name="warna_pengenal_tiang" class="form-control" placeholder="Merah, Kuning, Biru, dst.">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Keterangan</label>
                                <input type="text" name="keterangan" class="form-control" placeholder="Catatan tambahan...">
                            </div>
                        </div>

                        <!-- Dokumen Pendukung -->
                        <div class="detail-section-title mt-3"><i class="fas fa-paperclip me-1"></i> Dokumen Pendukung</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold"><i class="fas fa-file-pdf text-danger me-1"></i> Surat Permohonan Pembangunan Jaringan Utilitas FO (PDF)</label>
                                <input type="file" name="pdf_surat_permohonan" class="form-control" accept=".pdf">
                                <small class="text-muted">Format: PDF, maks. 2 MB</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold"><i class="fas fa-file-excel text-success me-1"></i> Titik Koordinat (Excel)</label>
                                <input type="file" name="excel_koordinat" class="form-control" accept=".xls,.xlsx,.csv">
                                <small class="text-muted">Format: XLS / XLSX / CSV, maks. 2 MB</small>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary-custom"><i class="fas fa-save me-1"></i> Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════
         MODAL EDIT
    ═══════════════════════════════════════════════════════════════════ -->
    <div class="modal fade" id="modalEditFO" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i> Edit Data Provider</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEditFO" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="modal-body">
                        <div class="detail-section-title"><i class="fas fa-building me-1"></i> Data Perusahaan / Badan Usaha</div>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label fw-bold">Badan Usaha</label><input type="text" id="e_badan_usaha" name="badan_usaha" class="form-control"></div>
                            <div class="col-md-6"><label class="form-label fw-bold">Penanggung Jawab</label><input type="text" id="e_penanggung_jawab" name="penanggung_jawab" class="form-control"></div>
                            <div class="col-md-12"><label class="form-label fw-bold">Alamat Perusahaan</label><textarea id="e_alamat_perusahaan" name="alamat_perusahaan" class="form-control" rows="2"></textarea></div>
                            <div class="col-md-6"><label class="form-label fw-bold">Nomor Telepon</label><input type="text" id="e_no_telepon" name="no_telepon" class="form-control"></div>
                            <div class="col-md-6"><label class="form-label fw-bold">Email</label><input type="text" id="e_email" name="email" class="form-control" placeholder="email@perusahaan.com (opsional)"></div>
                        </div>

                        <div class="detail-section-title mt-3"><i class="fas fa-network-wired me-1"></i> Data Jaringan Provider</div>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label fw-bold">Site / Jaringan ID <span class="text-danger">*</span></label><input type="text" id="e_site_id" name="site_id" class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label fw-bold">Tipe Jaringan <span class="text-danger">*</span></label>
                                <select id="e_tipe_jaringan" name="tipe_jaringan" class="form-select" required>
                                    <option value="Udara">Udara</option>
                                    <option value="Ducting">Ducting</option>
                                </select>
                            </div>
                            <div class="col-md-12"><label class="form-label fw-bold">Alamat / Lokasi Jalur</label><textarea id="e_alamat_jalur" name="alamat_jalur" class="form-control" rows="2"></textarea></div>
                        </div>

                        <div class="detail-section-title mt-3"><i class="fas fa-map-pin me-1"></i> Titik Koordinat (Decimal Degree)</div>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label fw-bold">Latitude Awal <span class="text-danger">*</span></label><input type="number" step="any" id="e_latitude_awal" name="latitude_awal" class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label fw-bold">Longitude Awal <span class="text-danger">*</span></label><input type="number" step="any" id="e_longitude_awal" name="longitude_awal" class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label fw-bold">Latitude Akhir</label><input type="number" step="any" id="e_latitude_akhir" name="latitude_akhir" class="form-control"></div>
                            <div class="col-md-6"><label class="form-label fw-bold">Longitude Akhir</label><input type="number" step="any" id="e_longitude_akhir" name="longitude_akhir" class="form-control"></div>
                        </div>

                        <div class="detail-section-title mt-3"><i class="fas fa-cog me-1"></i> Spesifikasi Fisik Kabel</div>
                        <div class="row g-3">
                            <div class="col-md-4"><label class="form-label">Panjang Bentang (m)</label><input type="number" step="any" id="e_panjang_bentang" name="panjang_bentang" class="form-control"></div>
                            <div class="col-md-4"><label class="form-label">Jumlah Tiang</label><input type="number" id="e_jumlah_tiang" name="jumlah_tiang" class="form-control"></div>
                            <div class="col-md-4"><label class="form-label">Jumlah Core</label><input type="number" id="e_jumlah_core" name="jumlah_core" class="form-control"></div>
                            <div class="col-md-4"><label class="form-label">Diameter Kabel (mm)</label><input type="number" step="any" id="e_diameter_kabel" name="diameter_kabel" class="form-control"></div>
                            <div class="col-md-4"><label class="form-label">Warna Pengenal Tiang</label><input type="text" id="e_warna_pengenal_tiang" name="warna_pengenal_tiang" class="form-control"></div>
                            <div class="col-md-4"><label class="form-label">Keterangan</label><input type="text" id="e_keterangan" name="keterangan" class="form-control"></div>
                        </div>

                        <!-- Dokumen Pendukung -->
                        <div class="detail-section-title mt-3"><i class="fas fa-paperclip me-1"></i> Dokumen Pendukung</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                                    <span><i class="fas fa-file-pdf text-danger me-1"></i> Surat Permohonan (PDF)</span>
                                    <span class="badge bg-secondary font-monospace" style="font-size:0.75rem;">max 2MB</span>
                                </label>
                                <input type="file" id="e_pdf_input" name="pdf_surat_permohonan" class="form-control" accept=".pdf">
                                <small class="text-muted d-block mt-1">Format: PDF (maks. 2 MB)</small>
                                <div id="e_pdf_current" class="mt-2"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                                    <span><i class="fas fa-file-excel text-success me-1"></i> Titik Koordinat (Excel)</span>
                                    <span class="badge bg-secondary font-monospace" style="font-size:0.75rem;">max 2MB</span>
                                </label>
                                <input type="file" id="e_excel_input" name="excel_koordinat" class="form-control" accept=".xls,.xlsx,.csv">
                                <small class="text-muted d-block mt-1">Format: XLS / XLSX / CSV (maks. 2 MB)</small>
                                <div id="e_excel_current" class="mt-2"></div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning text-white"><i class="fas fa-save me-1"></i> Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════
         MODAL DETAIL
    ═══════════════════════════════════════════════════════════════════ -->
    <div class="modal fade" id="modalDetailFO" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i> Detail Data Provider</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="detail-section-title"><i class="fas fa-building me-1"></i> Data Perusahaan</div>
                    <table class="table table-bordered align-middle table-sm mb-0">
                        <tr><th width="35%">Badan Usaha</th><td id="d_badan_usaha" class="fw-bold text-primary"></td></tr>
                        <tr><th>Alamat Perusahaan</th><td id="d_alamat_perusahaan"></td></tr>
                        <tr><th>Penanggung Jawab</th><td id="d_penanggung_jawab"></td></tr>
                        <tr><th>No. Telepon</th><td id="d_no_telepon"></td></tr>
                        <tr><th>Email</th><td id="d_email"></td></tr>
                    </table>

                    <div class="detail-section-title mt-3"><i class="fas fa-network-wired me-1"></i> Data Jaringan</div>
                    <table class="table table-bordered align-middle table-sm mb-0">
                        <tr><th width="35%">Site / Jaringan ID</th><td id="d_site_id" class="fw-bold text-primary"></td></tr>
                        <tr><th>Tipe Jaringan</th><td id="d_tipe_jaringan"></td></tr>
                        <tr><th>Alamat / Lokasi Jalur</th><td id="d_alamat_jalur"></td></tr>
                    </table>

                    <div class="detail-section-title mt-3"><i class="fas fa-map-pin me-1"></i> Koordinat</div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <div class="coord-box">
                                <div class="fw-bold text-success mb-1"><i class="fas fa-circle-dot me-1"></i> Titik Awal</div>
                                <div>Lat: <span id="d_latitude_awal" class="fw-bold"></span></div>
                                <div>Lng: <span id="d_longitude_awal" class="fw-bold"></span></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="coord-box">
                                <div class="fw-bold text-danger mb-1"><i class="fas fa-map-marker-alt me-1"></i> Titik Akhir</div>
                                <div>Lat: <span id="d_latitude_akhir" class="fw-bold"></span></div>
                                <div>Lng: <span id="d_longitude_akhir" class="fw-bold"></span></div>
                            </div>
                        </div>
                    </div>



                    <div class="detail-section-title mt-3"><i class="fas fa-cog me-1"></i> Spesifikasi Fisik</div>
                    <table class="table table-bordered align-middle table-sm mb-0">
                        <tr><th width="35%">Panjang Bentang</th><td id="d_panjang_bentang"></td></tr>
                        <tr><th>Jumlah Tiang</th><td id="d_jumlah_tiang"></td></tr>
                        <tr><th>Jumlah Core</th><td id="d_jumlah_core"></td></tr>
                        <tr><th>Diameter Kabel</th><td id="d_diameter_kabel"></td></tr>
                        <tr><th>Warna Pengenal Tiang</th><td id="d_warna_pengenal_tiang"></td></tr>
                        <tr><th>Keterangan</th><td id="d_keterangan"></td></tr>
                    </table>

                    <div class="detail-section-title mt-3"><i class="fas fa-paperclip me-1"></i> Dokumen Pendukung</div>
                    <table class="table table-bordered align-middle table-sm mb-0">
                        <tr>
                            <th width="35%"><i class="fas fa-file-pdf text-danger me-1"></i> Surat Permohonan (PDF)</th>
                            <td id="d_pdf_surat_permohonan">—</td>
                        </tr>
                        <tr>
                            <th><i class="fas fa-file-excel text-success me-1"></i> Titik Koordinat (Excel)</th>
                            <td id="d_excel_koordinat">—</td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            if ($.fn.DataTable) {
                $('#fiberOpticTable').DataTable({
                    paging: false,
                    info: false,
                    searching: false,
                    ordering: true,
                    autoWidth: false,
                    columnDefs: [
                        { orderable: false, targets: [0, -1, -2, -3], className: 'no-sort' }
                    ],
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json'
                    }
                });
            }
        });

        let map;
        let markersGroup;
        let detailMap = null;
        let detailMarkersGroup = null;
        let currentDetailItem = null;
        let mapLegendControl = null;
        let kecamatanDataGeoJSON = null;
        let kecamatanBoundariesGroup = null;
        let kecamatanLabelsGroup = null;

        const KECAMATAN_MAP_COLORS = {
            'sendang': '#a394c4',
            'pagerwojo': '#a394c4',
            'karangrejo': '#b4c5e4',
            'ngantru': '#b4c5e4',
            'kauman': '#d9e682',
            'gondang': '#d9e682',
            'kedungwaru': '#d9e682',
            'tulungagung': '#c0392b',
            'sumbergempol': '#d9e682',
            'boyolangu': '#d9e682',
            'ngunut': '#d9e682',
            'pakel': '#a394c4',
            'bandung': '#a394c4',
            'campurdarat': '#a394c4',
            'kalidawir': '#d9e682',
            'rejotangan': '#d9e682',
            'tanggunggunung': '#a394c4',
            'pucanglaban': '#a394c4',
            'besuki': '#d9e682'
        };

        $(document).ready(function() {
            initMap();
            loadKecamatanGeoJSON();

            // Client-side file size validation (max 2MB)
            $(document).on('change', 'input[type="file"]', function() {
                if (this.files && this.files[0]) {
                    let maxSizeBytes = 2 * 1024 * 1024; // 2MB
                    if (this.files[0].size > maxSizeBytes) {
                        alert('Ukuran file lebih dari 2MB! Mohon pilih file yang berukuran 2 MB atau kurang.');
                        $(this).val('');
                    }
                }
            });

            $('#modalDetailFO').on('shown.bs.modal', function() {
                if (detailMap) {
                    detailMap.invalidateSize();
                }
                if (currentDetailItem) {
                    renderDetailMap(currentDetailItem);
                }
            });
        });

        function loadKecamatanGeoJSON() {
            fetch('/geojson/kecamatan_tulungagung.geojson')
                .then(r => r.json())
                .then(data => {
                    kecamatanDataGeoJSON = data;
                })
                .catch(e => console.warn('Gagal memuat GeoJSON kecamatan:', e))
                .finally(() => {
                    loadMapData();
                });
        }

        function initMap() {
            map = L.map('foMap').setView([-8.066, 111.902], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);
            markersGroup = L.layerGroup().addTo(map);
        }

        function getColorByWarnaTiang(rawWarna) {
            if (!rawWarna || rawWarna.toString().trim() === '' || rawWarna === '-') {
                return { fill: '#6c757d', stroke: '#ffffff', label: 'Tidak Ada (-)', key: 'default' };
            }
            let t = rawWarna.toString().trim().toLowerCase();
            if (t.includes('merah muda') || t.includes('pink'))   return { fill: '#e83e8c', stroke: '#fff', label: 'Pink/Merah Muda', key: 'pink' };
            if (t.includes('merah') || t.includes('red'))          return { fill: '#dc3545', stroke: '#fff', label: 'Merah', key: 'merah' };
            if (t.includes('kuning') || t.includes('yellow'))      return { fill: '#ffc107', stroke: '#212529', label: 'Kuning', key: 'kuning' };
            if (t.includes('biru muda') || t.includes('cyan'))     return { fill: '#0dcaf0', stroke: '#212529', label: 'Biru Muda', key: 'birumuda' };
            if (t.includes('biru') || t.includes('blue'))          return { fill: '#0d6efd', stroke: '#fff', label: 'Biru', key: 'biru' };
            if (t.includes('hijau') || t.includes('green'))        return { fill: '#198754', stroke: '#fff', label: 'Hijau', key: 'hijau' };
            if (t.includes('hitam') || t.includes('black'))        return { fill: '#212529', stroke: '#fff', label: 'Hitam', key: 'hitam' };
            if (t.includes('putih') || t.includes('white'))        return { fill: '#ffffff', stroke: '#212529', label: 'Putih', key: 'putih' };
            if (t.includes('orange') || t.includes('oranye'))      return { fill: '#fd7e14', stroke: '#fff', label: 'Oranye', key: 'oranye' };
            if (t.includes('ungu') || t.includes('purple'))        return { fill: '#6f42c1', stroke: '#fff', label: 'Ungu', key: 'ungu' };
            if (t.includes('cokelat') || t.includes('coklat'))     return { fill: '#795548', stroke: '#fff', label: 'Cokelat', key: 'cokelat' };
            if (t.includes('abu') || t.includes('grey') || t.includes('gray')) return { fill: '#6c757d', stroke: '#fff', label: 'Abu-Abu', key: 'abu' };
            if (/^#[0-9a-f]{3,6}$/i.test(t)) return { fill: t, stroke: '#fff', label: rawWarna, key: t };
            let palette = ['#e63946','#0d6efd','#198754','#ffc107','#fd7e14','#6f42c1','#20c997','#d63384','#795548'];
            let hash = 0;
            for (let i = 0; i < t.length; i++) hash = t.charCodeAt(i) + ((hash << 5) - hash);
            let c = palette[Math.abs(hash) % palette.length];
            return { fill: c, stroke: '#fff', label: rawWarna.charAt(0).toUpperCase() + rawWarna.slice(1), key: t };
        }

        function pointInRing(x, y, ring) {
            let inside = false;
            for (let i = 0, j = ring.length - 1; i < ring.length; j = i++) {
                const xi = ring[i][0], yi = ring[i][1];
                const xj = ring[j][0], yj = ring[j][1];
                if (((yi > y) !== (yj > y)) && (x < (xj - xi) * (y - yi) / (yj - yi) + xi)) inside = !inside;
            }
            return inside;
        }

        function isPointInFeature(lat, lng, feature) {
            if (!feature || !feature.geometry) return false;
            const { type, coordinates } = feature.geometry;
            if (type === 'Polygon') return pointInRing(lng, lat, coordinates[0]);
            if (type === 'MultiPolygon') return coordinates.some(poly => pointInRing(lng, lat, poly[0]));
            return false;
        }

        function renderKecamatanLabels() {
            if (!map || !kecamatanDataGeoJSON || !kecamatanDataGeoJSON.features) return;

            if (kecamatanLabelsGroup) map.removeLayer(kecamatanLabelsGroup);
            kecamatanLabelsGroup = L.layerGroup().addTo(map);

            kecamatanDataGeoJSON.features.forEach(feature => {
                const kecId = (feature.properties.id || '').toLowerCase();
                let nameStr = feature.properties.name || feature.properties.kecamatan || kecId;
                if (nameStr.toLowerCase().includes('tulungagung')) {
                    nameStr = 'Tulungagung';
                }
                const nameUpper = nameStr.toUpperCase();

                const polygonLayer = L.geoJSON(feature);
                const center = polygonLayer.getBounds().getCenter();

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
        }

        function loadMapData() {
            markersGroup.clearLayers();
            $.get("{{ route('admin.fiber-optic.data') }}", function(data) {
                renderKecamatanBoundariesAndLabels(data);
                if (!data || data.length === 0) { renderMapLegend({}); return; }

                let bounds = [];
                let usedColors = {};
                let segments = [];
                let currentSegment = null;

                data.forEach(function(item) {
                    let latA = parseFloat(item.latitude_awal);
                    let lngA = parseFloat(item.longitude_awal);
                    let latB = parseFloat(item.latitude_akhir || item.latitude_awal);
                    let lngB = parseFloat(item.longitude_akhir || item.longitude_awal);

                    if (!latA || !lngA || isNaN(latA) || isNaN(lngA)) return;

                    let colorObj = getColorByWarnaTiang(item.warna_pengenal_tiang);
                    if (!usedColors[colorObj.key]) {
                        usedColors[colorObj.key] = { fill: colorObj.fill, stroke: colorObj.stroke, label: colorObj.label, count: 0 };
                    }
                    usedColors[colorObj.key].count++;

                    bounds.push([latA, lngA]);
                    let hasB = latB && lngB && !isNaN(latB) && !isNaN(lngB) && (latB !== latA || lngB !== lngA);
                    if (hasB) bounds.push([latB, lngB]);

                    let popupHtml = `
                        <div style="font-family:Poppins,sans-serif;font-size:12px;min-width:220px;">
                            <div style="font-weight:700;color:#0054A6;font-size:13px;margin-bottom:4px;">${item.site_id}</div>
                            <div><strong>Badan Usaha:</strong> ${item.badan_usaha || '-'}</div>
                            <div><strong>PJ:</strong> ${item.penanggung_jawab || '-'} | ${item.no_telepon || '-'}</div>
                            <div><strong>Tipe:</strong> <span class="${item.tipe_jaringan==='Ducting'?'text-purple':'text-info'} fw-bold">${item.tipe_jaringan}</span></div>
                            <div><strong>Koordinat Awal:</strong> ${latA.toFixed(6)}, ${lngA.toFixed(6)}</div>
                            <div><strong>Koordinat Akhir:</strong> ${latB.toFixed(6)}, ${lngB.toFixed(6)}</div>
                            <div><strong>Panjang:</strong> ${item.panjang_bentang} m | <strong>Tiang:</strong> ${item.jumlah_tiang}</div>
                            <div><strong>Core:</strong> ${item.jumlah_core} | <strong>Ø:</strong> ${item.diameter_kabel} mm</div>
                            <div style="margin-top:4px;"><strong>Warna Tiang:</strong>
                                <span style="display:inline-block;width:11px;height:11px;border-radius:50%;background:${colorObj.fill};border:1px solid ${colorObj.stroke};vertical-align:middle;"></span>
                                <strong>${item.warna_pengenal_tiang || '-'}</strong>
                            </div>
                            <div style="font-size:11px;color:#666;margin-top:3px;">${item.keterangan || ''}</div>
                        </div>`;

                    // Points for this item
                    let itemPoints = [[latA, lngA]];
                    if (hasB) itemPoints.push([latB, lngB]);

                    // Accumulate connected polylines: line connects points if same color and distance < 3000m
                    for (let pt of itemPoints) {
                        if (!currentSegment) {
                            currentSegment = {
                                colorKey: colorObj.key,
                                colorObj: colorObj,
                                points: [pt]
                            };
                        } else {
                            let lastPt = currentSegment.points[currentSegment.points.length - 1];
                            let dist = L.latLng(lastPt).distanceTo(L.latLng(pt));

                            // Connection rule: same color AND reasonable distance (< 3000m)
                            if (currentSegment.colorKey === colorObj.key && dist < 3000) {
                                currentSegment.points.push(pt);
                            } else {
                                // Color differs or distance too far -> line is disconnected (terputus)
                                if (currentSegment.points.length > 1) {
                                    segments.push(currentSegment);
                                }
                                currentSegment = {
                                    colorKey: colorObj.key,
                                    colorObj: colorObj,
                                    points: [pt]
                                };
                            }
                        }
                    }

                    // Draw markers for start & end points
                    let startMarker = L.circleMarker([latA, lngA], {
                        radius: 7, fillColor: colorObj.fill, color: colorObj.stroke, weight: 2, opacity: 1, fillOpacity: 0.95
                    }).bindPopup(popupHtml);
                    markersGroup.addLayer(startMarker);

                    if (hasB) {
                        let endMarker = L.circleMarker([latB, lngB], {
                            radius: 5, fillColor: '#ffffff', color: colorObj.fill, weight: 2.5, opacity: 1, fillOpacity: 1
                        }).bindPopup(popupHtml);
                        markersGroup.addLayer(endMarker);
                    }
                });

                if (currentSegment && currentSegment.points.length > 1) {
                    segments.push(currentSegment);
                }

                // Render polyline paths
                segments.forEach(seg => {
                    let poly = L.polyline(seg.points, {
                        color: seg.colorObj.fill,
                        weight: 4,
                        opacity: 0.85,
                    });
                    markersGroup.addLayer(poly);
                });

                if (bounds.length > 0) map.fitBounds(bounds, { padding: [30, 30] });
                renderMapLegend(usedColors);
            });
        }

        function renderMapLegend(usedColors) {
            if (mapLegendControl) map.removeControl(mapLegendControl);
            mapLegendControl = L.control({ position: 'bottomright' });
            mapLegendControl.onAdd = function() {
                let div = L.DomUtil.create('div');
                div.style.cssText = 'background:rgba(255,255,255,0.95);padding:10px 14px;border-radius:8px;box-shadow:0 4px 15px rgba(0,0,0,0.15);font-size:12px;font-family:Poppins,sans-serif;max-height:230px;overflow-y:auto;min-width:180px;';
                let html = '<div style="font-weight:700;font-size:13px;color:#0054A6;border-bottom:2px solid #0054A6;padding-bottom:4px;margin-bottom:8px;"><i class="fas fa-palette"></i> Legenda Warna Tiang</div>';
                let keys = Object.keys(usedColors);
                if (!keys.length) { html += '<div style="color:#888;font-style:italic;">Tidak ada data</div>'; }
                else {
                    keys.forEach(k => {
                        let info = usedColors[k];
                        html += `<div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:4px;">
                            <div style="display:flex;align-items:center;gap:6px;">
                                <span style="display:inline-block;width:13px;height:13px;border-radius:50%;background:${info.fill};border:1.5px solid ${info.stroke};box-shadow:0 1px 3px rgba(0,0,0,0.3);"></span>
                                <span style="font-weight:500;color:#333;">${info.label}</span>
                            </div>
                            <span style="background:#6c757d;color:#fff;border-radius:9px;padding:1px 7px;font-size:10px;">${info.count}</span>
                        </div>`;
                    });
                }
                div.innerHTML = html;
                return div;
            };
            mapLegendControl.addTo(map);
        }

        // Selection & Batch Delete
        function toggleSelectAll(master) {
            $('.fo-checkbox').prop('checked', master.checked);
            updateSelectionState();
        }
        function updateSelectionState() {
            let n = $('.fo-checkbox:checked').length;
            $('#selectedCount').text(n);
            n > 0 ? $('#btnDeleteSelected').show() : $('#btnDeleteSelected').hide();
        }
        function deleteSelectedRows() {
            let ids = [];
            $('.fo-checkbox:checked').each(function() { ids.push($(this).val()); });
            if (!ids.length) return;
            if (!confirm('Hapus ' + ids.length + ' data Provider terpilih?')) return;
            $.ajax({
                url: "{{ route('admin.fiber-optic.delete-selected') }}",
                type: "DELETE",
                data: { _token: "{{ csrf_token() }}", ids: ids },
                success: function(r) { alert(r.message); location.reload(); },
                error: function() { alert('Gagal menghapus data.'); }
            });
        }

        // Edit / Detail
        function editFO(id) {
            $.get("/admin/fiber-optic/" + id, function(d) {
                $('#formEditFO').attr('action', "/admin/fiber-optic/" + id);
                $('#e_badan_usaha').val(d.badan_usaha);
                $('#e_alamat_perusahaan').val(d.alamat_perusahaan);
                $('#e_penanggung_jawab').val(d.penanggung_jawab);
                $('#e_no_telepon').val(d.no_telepon);
                $('#e_email').val(d.email);
                $('#e_site_id').val(d.site_id);
                $('#e_tipe_jaringan').val(d.tipe_jaringan);
                $('#e_alamat_jalur').val(d.alamat_jalur);
                $('#e_latitude_awal').val(d.latitude_awal);
                $('#e_longitude_awal').val(d.longitude_awal);
                $('#e_latitude_akhir').val(d.latitude_akhir);
                $('#e_longitude_akhir').val(d.longitude_akhir);
                $('#e_panjang_bentang').val(d.panjang_bentang);
                $('#e_jumlah_tiang').val(d.jumlah_tiang);
                $('#e_jumlah_core').val(d.jumlah_core);
                $('#e_diameter_kabel').val(d.diameter_kabel);
                $('#e_warna_pengenal_tiang').val(d.warna_pengenal_tiang);
                $('#e_keterangan').val(d.keterangan);
                
                // Clear input file selections
                $('#e_pdf_input').val('');
                $('#e_excel_input').val('');

                // Render current PDF file & Delete option
                if (d.pdf_surat_permohonan) {
                    $('#e_pdf_current').html(`
                        <div class="p-2 bg-light rounded border d-flex align-items-center justify-content-between">
                            <div>
                                <i class="fas fa-file-pdf text-danger me-1"></i>
                                <a href="/${d.pdf_surat_permohonan}" target="_blank" class="fw-bold text-decoration-none">Lihat PDF Saat Ini</a>
                            </div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="delete_pdf" value="1" id="delete_pdf_check">
                                <label class="form-check-label text-danger fw-bold small" for="delete_pdf_check">
                                    <i class="fas fa-trash me-1"></i> Hapus File
                                </label>
                            </div>
                        </div>
                    `);
                } else {
                    $('#e_pdf_current').html('<small class="text-muted"><i class="fas fa-info-circle me-1"></i> Belum ada file PDF tersimpan.</small>');
                }

                // Render current Excel file & Delete option
                if (d.excel_koordinat) {
                    $('#e_excel_current').html(`
                        <div class="p-2 bg-light rounded border d-flex align-items-center justify-content-between">
                            <div>
                                <i class="fas fa-file-excel text-success me-1"></i>
                                <a href="/${d.excel_koordinat}" download class="fw-bold text-decoration-none">Download Excel Saat Ini</a>
                            </div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="delete_excel" value="1" id="delete_excel_check">
                                <label class="form-check-label text-danger fw-bold small" for="delete_excel_check">
                                    <i class="fas fa-trash me-1"></i> Hapus File
                                </label>
                            </div>
                        </div>
                    `);
                } else {
                    $('#e_excel_current').html('<small class="text-muted"><i class="fas fa-info-circle me-1"></i> Belum ada file Excel tersimpan.</small>');
                }

                $('#modalEditFO').modal('show');
            });
        }

        function showDetailFO(id) {
            $.get("/admin/fiber-optic/" + id, function(d) {
                currentDetailItem = d;
                $('#d_badan_usaha').text(d.badan_usaha || '-');
                $('#d_alamat_perusahaan').text(d.alamat_perusahaan || '-');
                $('#d_penanggung_jawab').text(d.penanggung_jawab || '-');
                $('#d_no_telepon').text(d.no_telepon || '-');
                $('#d_email').text(d.email || '-');
                $('#d_site_id').text(d.site_id);
                $('#d_tipe_jaringan').html(d.tipe_jaringan === 'Ducting'
                    ? '<span class="badge-ducting"><i class="fas fa-layer-group me-1"></i>Ducting</span>'
                    : '<span class="badge-udara"><i class="fas fa-wind me-1"></i>Udara</span>');
                $('#d_alamat_jalur').text(d.alamat_jalur || '-');
                $('#d_latitude_awal').text(parseFloat(d.latitude_awal).toFixed(6));
                $('#d_longitude_awal').text(parseFloat(d.longitude_awal).toFixed(6));
                $('#d_latitude_akhir').text(parseFloat(d.latitude_akhir).toFixed(6));
                $('#d_longitude_akhir').text(parseFloat(d.longitude_akhir).toFixed(6));
                $('#d_panjang_bentang').text(d.panjang_bentang + ' meter');
                $('#d_jumlah_tiang').text(d.jumlah_tiang + ' tiang');
                $('#d_jumlah_core').text(d.jumlah_core + ' core');
                $('#d_diameter_kabel').text(d.diameter_kabel + ' mm');
                let co = getColorByWarnaTiang(d.warna_pengenal_tiang);
                $('#d_warna_pengenal_tiang').html(`<span style="display:inline-block;width:13px;height:13px;border-radius:50%;background:${co.fill};border:1.5px solid ${co.stroke};vertical-align:middle;margin-right:4px;"></span>${d.warna_pengenal_tiang || '-'}`);
                $('#d_keterangan').text(d.keterangan || '-');
                // Documents
                $('#d_pdf_surat_permohonan').html(d.pdf_surat_permohonan
                    ? '<a href="/' + d.pdf_surat_permohonan + '" target="_blank" class="btn btn-sm btn-outline-danger"><i class="fas fa-file-pdf me-1"></i> Lihat PDF</a>'
                    : '<span class="text-muted">—</span>');
                $('#d_excel_koordinat').html(d.excel_koordinat
                    ? '<a href="/' + d.excel_koordinat + '" download class="btn btn-sm btn-outline-success"><i class="fas fa-file-excel me-1"></i> Download Excel</a>'
                    : '<span class="text-muted">—</span>');
                $('#modalDetailFO').modal('show');
                renderDetailMap(d);
            });
        }

        function renderDetailMap(d) {
            if (!d) return;
            let latA = parseFloat(d.latitude_awal);
            let lngA = parseFloat(d.longitude_awal);
            let latB = parseFloat(d.latitude_akhir || d.latitude_awal);
            let lngB = parseFloat(d.longitude_akhir || d.longitude_awal);

            if (!latA || !lngA || isNaN(latA) || isNaN(lngA)) return;

            setTimeout(function() {
                if (!detailMap) {
                    detailMap = L.map('detailMap').setView([latA, lngA], 16);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '© OpenStreetMap contributors'
                    }).addTo(detailMap);
                    detailMarkersGroup = L.layerGroup().addTo(detailMap);
                }
                detailMap.invalidateSize();
                detailMarkersGroup.clearLayers();

                let co = getColorByWarnaTiang(d.warna_pengenal_tiang);
                let hasB = latB && lngB && !isNaN(latB) && !isNaN(lngB) && (latB !== latA || lngB !== lngA);

                let popupContent = `
                    <div style="font-size:12px;font-family:Poppins,sans-serif;">
                        <strong style="color:#0054A6;">${d.site_id}</strong><br>
                        ${d.alamat_jalur || '-'}<br>
                        <strong>Warna:</strong> ${d.warna_pengenal_tiang || '-'}
                    </div>`;

                let startMarker = L.circleMarker([latA, lngA], {
                    radius: 9, fillColor: co.fill, color: co.stroke, weight: 2.5, opacity: 1, fillOpacity: 0.95
                }).bindPopup(popupContent);
                detailMarkersGroup.addLayer(startMarker);

                if (hasB) {
                    let endMarker = L.circleMarker([latB, lngB], {
                        radius: 7, fillColor: '#ffffff', color: co.fill, weight: 3, opacity: 1, fillOpacity: 1
                    }).bindPopup(popupContent);
                    detailMarkersGroup.addLayer(endMarker);

                    let poly = L.polyline([[latA, lngA], [latB, lngB]], {
                        color: co.fill, weight: 4, opacity: 0.85
                    });
                    detailMarkersGroup.addLayer(poly);
                    detailMap.fitBounds([[latA, lngA], [latB, lngB]], { padding: [35, 35] });
                } else {
                    detailMap.setView([latA, lngA], 16);
                }
            }, 250);
        }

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
