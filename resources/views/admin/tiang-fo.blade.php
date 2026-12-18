<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Tiang FO - Admin Jarak Menara</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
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

        .detail-section-title {
            font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;
            color: var(--primary); background: #e8f0ff; padding: 5px 10px;
            border-radius: 4px; margin: 12px 0 6px;
        }
        .deskripsi-box {
            background: #f8fbfe; border: 1px solid #b8d4f0; border-radius: 6px;
            padding: 10px 14px; font-family: monospace; font-size: 0.85rem; white-space: pre-line; line-height: 1.6;
        }
        .warna-dot {
            display: inline-block; width: 12px; height: 12px; border-radius: 50%;
            margin-right: 6px; vertical-align: middle; border: 1px solid rgba(0,0,0,0.2);
        }
        #detailMiniMap {
            height: 280px;
            width: 100%;
            border-radius: 8px;
            border: 2px solid #d0e4f7;
            z-index: 1;
        }
        .mini-map-coords {
            display: flex; gap: 16px; font-size: 0.82rem; margin-top: 6px;
            background: #eaf3fc; border-radius: 6px; padding: 6px 12px;
        }
        .mini-map-coords span { font-family: monospace; font-weight: 600; color: #0054A6; }
    </style>
</head>
<body>
    @include('layouts.sidebar')

    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-broadcast-tower text-primary fa-lg"></i>
                <h3>Modul Data Tiang FO</h3>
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
                    <i class="fas fa-list-alt me-1"></i> Data Tiang FO
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#modalAdd">
                        <i class="fas fa-plus me-1"></i> Tambah
                    </button>
                    <button class="btn btn-success text-white" data-bs-toggle="modal" data-bs-target="#modalImport">
                        <i class="fas fa-file-excel me-1"></i> Import Excel
                    </button>
                    <a href="{{ route('admin.tiang-fo.download-template') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-download me-1"></i> Template
                    </a>
                    <a href="{{ route('admin.tiang-fo.export-excel') }}" class="btn btn-outline-success">
                        <i class="fas fa-file-export me-1"></i> Export Excel
                    </a>
                    <button class="btn btn-outline-danger" id="btnDeleteSelected" style="display:none;" onclick="deleteSelectedRows()">
                        <i class="fas fa-trash me-1"></i> Hapus (<span id="selectedCount">0</span>)
                    </button>
                    @if($stats['total'] > 0)
                        <form action="{{ route('admin.tiang-fo.delete-all') }}" method="POST" onsubmit="return confirm('APAKAH ANDA YAKIN?\n\nTindakan ini akan MENGHAPUS PERMANEN SELURUH ({{ $stats['total'] }}) DATA Tiang FO yang tersimpan!');" class="d-inline">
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
                <form method="GET" action="{{ route('admin.tiang-fo.index') }}" class="row g-2 mb-3">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control" placeholder="Cari Provider, Jaringan ID, Deskripsi..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="provider" class="form-select" onchange="this.form.submit()">
                            <option value="">-- Semua Provider --</option>
                            @foreach($providersList ?? [] as $prov)
                                <option value="{{ $prov }}" {{ request('provider') == $prov ? 'selected' : '' }}>{{ $prov }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="tipe_jaringan" class="form-select" onchange="this.form.submit()">
                            <option value="">-- Semua Type Jaringan --</option>
                            <option value="Udara" {{ request('tipe_jaringan') == 'Udara' ? 'selected' : '' }}>Udara</option>
                            <option value="Ducting" {{ request('tipe_jaringan') == 'Ducting' ? 'selected' : '' }}>Ducting</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i> Filter</button>
                        @if(request()->hasAny(['search', 'provider', 'tipe_jaringan']))
                            <a href="{{ route('admin.tiang-fo.index') }}" class="btn btn-secondary"><i class="fas fa-undo"></i></a>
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
                    <small class="text-muted" style="white-space:nowrap;">data per halaman — Menampilkan {{ $tiangFos->firstItem() ?? 0 }} – {{ $tiangFos->lastItem() ?? 0 }} dari {{ $tiangFos->total() }} data</small>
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
                    <table class="table table-hover table-custom align-middle" style="min-width: 1400px;">
                        <thead>
                            <tr>
                                <th width="30"><input type="checkbox" id="selectAllCheckboxes" onclick="toggleSelectAll(this)"></th>
                                <th width="40">No</th>
                                <th style="min-width:160px;">Nama Provider</th>
                                <th style="min-width:150px;">Site / Jaringan ID</th>
                                <th style="min-width:110px;">Lat</th>
                                <th style="min-width:110px;">Long</th>
                                <th style="min-width:140px;">Panjang Bentang (m)</th>
                                <th style="min-width:100px;" class="text-center">Jumlah Tiang</th>
                                <th style="min-width:110px;" class="text-center">Type Jaringan</th>
                                <th style="min-width:90px;" class="text-center">Jumlah Core</th>
                                <th style="min-width:140px;" class="text-center">Diameter Kabel (mm)</th>
                                <th style="min-width:150px;">Warna Pengenal Tiang</th>
                                <th style="min-width:140px;">Keterangan</th>
                                <th width="110" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tiangFos as $index => $t)
                                <tr>
                                    <td><input type="checkbox" class="fo-checkbox" value="{{ $t->id }}" onclick="updateSelectionState()"></td>
                                    <td>{{ $tiangFos->firstItem() + $index }}</td>
                                    <td><strong class="text-dark">{{ $t->nama_provider ?? '-' }}</strong></td>
                                    <td class="fw-bold text-primary">{{ $t->jaringan_id }}</td>
                                    <td><small class="d-block text-muted" style="font-family:monospace;">{{ $t->latitude }}</small></td>
                                    <td><small class="d-block text-muted" style="font-family:monospace;">{{ $t->longitude }}</small></td>
                                    <td><strong>{{ $t->panjang_bentang }}</strong> m</td>
                                    <td class="text-center">{{ $t->jumlah_tiang }}</td>
                                    <td class="text-center">
                                        @if(strtolower($t->tipe_jaringan) == 'ducting')
                                            <span class="badge-ducting"><i class="fas fa-layer-group me-1"></i>Ducting</span>
                                        @else
                                            <span class="badge-udara"><i class="fas fa-wind me-1"></i>Udara</span>
                                        @endif
                                    </td>
                                    <td class="text-center"><span class="badge bg-secondary">{{ $t->jumlah_core }}</span></td>
                                    <td class="text-center">{{ $t->diameter_kabel ? ($t->diameter_kabel . ' mm') : '-' }}</td>
                                    <td>
                                        @php
                                            $wBadge = strtolower($t->warna_pengenal_tiang ?? '');
                                            $dotColors = ['merah'=>'#e74c3c','biru'=>'#2980b9','hijau muda'=>'#2ecc71','hijau'=>'#27ae60','kuning'=>'#f1c40f','oranye'=>'#e67e22','ungu'=>'#8e44ad','putih'=>'#bdc3c7','hitam'=>'#2c3e50','abu-abu'=>'#95a5a6','abu'=>'#95a5a6','coklat'=>'#7f5539','pink'=>'#fd79a8'];
                                            $dotColor = '#3498db';
                                            foreach($dotColors as $k=>$v){ if(str_contains($wBadge,$k)){ $dotColor=$v; break; } }
                                        @endphp
                                        <span class="warna-dot" style="background:{{ $dotColor }}"></span>
                                        {{ $t->warna_pengenal_tiang ?? '-' }}
                                    </td>
                                    <td><small class="text-muted">{{ $t->keterangan ?? '-' }}</small></td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-1">
                                            <button class="btn btn-sm btn-info text-white" onclick="showDetail({{ $t->id }})" title="Detail"><i class="fas fa-eye"></i></button>
                                            <button class="btn btn-sm btn-warning text-white" onclick="editTiangFO({{ $t->id }})" title="Edit"><i class="fas fa-edit"></i></button>
                                            <form action="{{ route('admin.tiang-fo.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Hapus data Tiang FO ini?');" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-3x mb-2 d-block"></i>
                                        Belum ada data Tiang FO. Klik <strong>+ Tambah</strong> atau gunakan <strong>Import Excel</strong>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Navigasi Nomor Halaman (Paling Bawah, di bawah tabel) -->
                <div class="custom-pagination mt-3 overflow-auto">
                    {{ $tiangFos->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════
         MODAL TAMBAH
    ═══════════════════════════════════════════════════════════════════ -->
    <div class="modal fade" id="modalAdd" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i> Tambah Data Tiang FO</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.tiang-fo.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <!-- SEKSI 1: Identifikasi Jaringan -->
                        <div class="detail-section-title"><i class="fas fa-broadcast-tower me-1"></i> Data Jaringan Tiang FO</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Provider</label>
                                <input type="text" name="nama_provider" class="form-control" placeholder="Contoh: PT Telkom Indonesia">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Site / Jaringan ID</label>
                                <input type="text" name="jaringan_id" class="form-control" placeholder="Contoh: ABC1 / PMN-1443">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tipe Jaringan</label>
                                <select name="tipe_jaringan" class="form-select">
                                    <option value="Udara">Udara</option>
                                    <option value="Ducting">Ducting</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Keterangan</label>
                                <input type="text" name="keterangan" class="form-control" placeholder="Titik Awal / Catatan tambahan">
                            </div>
                        </div>

                        <!-- SEKSI 2: Koordinat -->
                        <div class="detail-section-title mt-3"><i class="fas fa-map-pin me-1"></i> Titik Koordinat (Decimal Degree)</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Latitude</label>
                                <input type="number" step="any" name="latitude" class="form-control" placeholder="-8.0542125">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Longitude</label>
                                <input type="number" step="any" name="longitude" class="form-control" placeholder="111.9134471">
                            </div>
                        </div>

                        <!-- SEKSI 3: Spesifikasi Fisik -->
                        <div class="detail-section-title mt-3"><i class="fas fa-cog me-1"></i> Spesifikasi Fisik Tiang & Kabel</div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Panjang Bentang (m)</label>
                                <input type="number" step="any" name="panjang_bentang" class="form-control" placeholder="50">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jumlah Tiang</label>
                                <input type="number" name="jumlah_tiang" class="form-control" placeholder="4847">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jumlah Core</label>
                                <input type="number" name="jumlah_core" class="form-control" placeholder="24">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Diameter Kabel (mm)</label>
                                <input type="number" step="any" name="diameter_kabel" class="form-control" placeholder="9.5">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Warna Pengenal Tiang</label>
                                <input type="text" name="warna_pengenal_tiang" class="form-control" placeholder="Hijau Muda">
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
    <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i> Edit Data Tiang FO</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEdit" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <!-- SEKSI 1: Identifikasi Jaringan -->
                        <div class="detail-section-title"><i class="fas fa-broadcast-tower me-1"></i> Data Jaringan Tiang FO</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Provider</label>
                                <input type="text" name="nama_provider" id="e_nama_provider" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Site / Jaringan ID</label>
                                <input type="text" name="jaringan_id" id="e_jaringan_id" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tipe Jaringan</label>
                                <select name="tipe_jaringan" id="e_tipe_jaringan" class="form-select">
                                    <option value="Udara">Udara</option>
                                    <option value="Ducting">Ducting</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Keterangan</label>
                                <input type="text" name="keterangan" id="e_keterangan" class="form-control">
                            </div>
                        </div>

                        <!-- SEKSI 2: Koordinat -->
                        <div class="detail-section-title mt-3"><i class="fas fa-map-pin me-1"></i> Titik Koordinat (Decimal Degree)</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Latitude</label>
                                <input type="number" step="any" name="latitude" id="e_latitude" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Longitude</label>
                                <input type="number" step="any" name="longitude" id="e_longitude" class="form-control">
                            </div>
                        </div>

                        <!-- SEKSI 3: Spesifikasi Fisik -->
                        <div class="detail-section-title mt-3"><i class="fas fa-cog me-1"></i> Spesifikasi Fisik Tiang & Kabel</div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Panjang Bentang (m)</label>
                                <input type="number" step="any" name="panjang_bentang" id="e_panjang_bentang" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jumlah Tiang</label>
                                <input type="number" name="jumlah_tiang" id="e_jumlah_tiang" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jumlah Core</label>
                                <input type="number" name="jumlah_core" id="e_jumlah_core" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Diameter Kabel (mm)</label>
                                <input type="number" step="any" name="diameter_kabel" id="e_diameter_kabel" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Warna Pengenal Tiang</label>
                                <input type="text" name="warna_pengenal_tiang" id="e_warna_pengenal_tiang" class="form-control">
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
    <div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i> Detail Data Tiang FO</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="detail-section-title"><i class="fas fa-broadcast-tower me-1"></i> Informasi Jaringan</div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <span class="text-muted d-block small">Nama Provider</span>
                            <span class="fw-bold text-dark fs-6" id="d_nama_provider">-</span>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted d-block small">Site / Jaringan ID</span>
                            <span class="fw-bold text-primary fs-6" id="d_jaringan_id">-</span>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted d-block small">Tipe Jaringan</span>
                            <span id="d_tipe_jaringan">-</span>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted d-block small">Keterangan</span>
                            <span id="d_keterangan">-</span>
                        </div>
                    </div>

                    <div class="detail-section-title"><i class="fas fa-map-pin me-1"></i> Titik Koordinat</div>
                    <div class="mini-map-coords mb-2">
                        <div><i class="fas fa-map-marker-alt text-danger me-1"></i> Lat: <span id="d_latitude">-</span></div>
                        <div><i class="fas fa-map-marker-alt text-primary me-1"></i> Long: <span id="d_longitude">-</span></div>
                    </div>
                    <div id="detailMiniMap" class="mb-3"></div>

                    <div class="detail-section-title"><i class="fas fa-cog me-1"></i> Spesifikasi Fisik</div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <span class="text-muted d-block small">Panjang Bentang</span>
                            <span class="fw-bold" id="d_panjang_bentang">-</span>
                        </div>
                        <div class="col-md-4">
                            <span class="text-muted d-block small">Jumlah Tiang</span>
                            <span class="fw-bold" id="d_jumlah_tiang">-</span>
                        </div>
                        <div class="col-md-4">
                            <span class="text-muted d-block small">Jumlah Core</span>
                            <span class="fw-bold" id="d_jumlah_core">-</span>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted d-block small">Diameter Kabel</span>
                            <span class="fw-bold" id="d_diameter_kabel">-</span>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted d-block small">Warna Pengenal Tiang</span>
                            <span class="fw-bold" id="d_warna_pengenal_tiang">-</span>
                        </div>
                    </div>

                    <div class="detail-section-title"><i class="fas fa-file-alt me-1"></i> Deskripsi Lengkap</div>
                    <div class="deskripsi-box" id="d_deskripsi">-</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════
         MODAL IMPORT EXCEL
    ═══════════════════════════════════════════════════════════════════ -->
    <div class="modal fade" id="modalImport" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-file-excel me-2"></i> Import Data Tiang FO via Excel</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info py-2 small">
                        <i class="fas fa-info-circle me-1"></i>
                        Format kolom (12 kolom): <strong>No | Nama Provider | Site / Jaringan ID | Latitude | Longitude | Panjang Bentang (m) | Jumlah Tiang | Tipe Jaringan | Jumlah Core | Diameter Kabel (mm) | Warna Pengenal Tiang | Keterangan</strong>
                    </div>
                    <form id="formImportPreview" class="mb-3">
                        @csrf
                        <div class="row g-2 align-items-center">
                            <div class="col-md-7">
                                <label class="form-label fw-bold">Pilih File Excel (.xls / .xlsx)</label>
                                <input type="file" name="file" id="excelFileInput" class="form-control" accept=".xls,.xlsx,.csv" required>
                            </div>
                            <div class="col-md-5 d-flex gap-2 align-self-end">
                                <button type="submit" class="btn btn-success" id="btnPreviewExcel">
                                    <i class="fas fa-search me-1"></i> Preview & Validasi
                                </button>
                                <a href="{{ route('admin.tiang-fo.download-template') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-download me-1"></i> Template
                                </a>
                            </div>
                        </div>
                    </form>

                    <div id="excelPreviewContainer" style="display: none;">
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <span class="badge bg-success fs-6 me-2"><i class="fas fa-check-circle me-1"></i> Valid: <span id="excelValidCount">0</span> baris</span>
                                <span class="badge bg-danger fs-6"><i class="fas fa-times-circle me-1"></i> Gagal: <span id="excelInvalidCount">0</span> baris</span>
                            </div>
                            <button class="btn btn-primary" id="btnConfirmImport" onclick="confirmImport()">
                                <i class="fas fa-save me-1"></i> Simpan Data Valid ke Database
                            </button>
                        </div>
                        <div class="preview-table-container">
                            <table class="table table-sm table-bordered table-striped text-nowrap mb-0" id="excelPreviewTable">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>Status</th><th>Baris</th><th>Nama Provider</th><th>Site/Jaringan ID</th>
                                        <th>Lat</th><th>Long</th><th>Panjang (m)</th>
                                        <th>Jml Tiang</th><th>Tipe</th><th>Core</th>
                                        <th>Diameter</th><th>Warna</th><th>Keterangan</th><th>Catatan</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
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
            if (!confirm('Hapus ' + ids.length + ' data Tiang FO terpilih?')) return;
            $.ajax({
                url: "{{ route('admin.tiang-fo.delete-selected') }}",
                type: "DELETE",
                data: { _token: "{{ csrf_token() }}", ids: ids },
                success: function(r) { alert(r.message); location.reload(); },
                error: function() { alert('Gagal menghapus data.'); }
            });
        }

        // Edit
        function editTiangFO(id) {
            $.get("/admin/tiang-fo/" + id, function(d) {
                $('#formEdit').attr('action', "/admin/tiang-fo/" + id);
                $('#e_nama_provider').val(d.nama_provider);
                $('#e_jaringan_id').val(d.jaringan_id);
                $('#e_tipe_jaringan').val(d.tipe_jaringan);
                $('#e_latitude').val(d.latitude);
                $('#e_longitude').val(d.longitude);
                $('#e_panjang_bentang').val(d.panjang_bentang);
                $('#e_jumlah_tiang').val(d.jumlah_tiang);
                $('#e_jumlah_core').val(d.jumlah_core);
                $('#e_diameter_kabel').val(d.diameter_kabel);
                $('#e_warna_pengenal_tiang').val(d.warna_pengenal_tiang);
                $('#e_keterangan').val(d.keterangan);
                $('#modalEdit').modal('show');
            });
        }

        // Mini Map instance
        let detailMiniMap = null;
        let detailMiniMarker = null;

        function getMarkerColorDetail(warna) {
            if (!warna) return '#3498db';
            const w = warna.toLowerCase();
            const cm = { 'merah':'#e74c3c','biru':'#2980b9','hijau muda':'#2ecc71','hijau':'#27ae60','kuning':'#f1c40f','oranye':'#e67e22','ungu':'#8e44ad','putih':'#bdc3c7','hitam':'#2c3e50','abu-abu':'#95a5a6','abu':'#95a5a6','coklat':'#7f5539','pink':'#fd79a8' };
            for (const [k, v] of Object.entries(cm)) { if (w.includes(k)) return v; }
            return '#3498db';
        }

        // Detail
        function showDetail(id) {
            $.get("/admin/tiang-fo/" + id, function(d) {
                $('#d_nama_provider').text(d.nama_provider || '-');
                $('#d_jaringan_id').text(d.jaringan_id || '-');
                $('#d_tipe_jaringan').html(d.tipe_jaringan === 'Ducting'
                    ? '<span class="badge-ducting"><i class="fas fa-layer-group me-1"></i>Ducting</span>'
                    : '<span class="badge-udara"><i class="fas fa-wind me-1"></i>Udara</span>');

                const lat = parseFloat(d.latitude || 0);
                const lng = parseFloat(d.longitude || 0);
                $('#d_latitude').text(lat.toFixed(7));
                $('#d_longitude').text(lng.toFixed(7));
                $('#d_panjang_bentang').text((d.panjang_bentang || 0) + ' m');
                $('#d_jumlah_tiang').text((d.jumlah_tiang || 0) + ' tiang');
                $('#d_jumlah_core').text((d.jumlah_core || 0) + ' core');
                $('#d_diameter_kabel').text((d.diameter_kabel || 0) + ' mm');
                $('#d_warna_pengenal_tiang').text(d.warna_pengenal_tiang || '-');
                $('#d_keterangan').text(d.keterangan || '-');
                $('#d_deskripsi').text(d.deskripsi || '-');

                $('#modalDetail').modal('show');

                // Init mini map after modal is shown
                $('#modalDetail').one('shown.bs.modal', function() {
                    // Destroy previous instance
                    if (detailMiniMap) {
                        detailMiniMap.remove();
                        detailMiniMap = null;
                        detailMiniMarker = null;
                    }

                    const color = getMarkerColorDetail(d.warna_pengenal_tiang);
                    const center = (lat !== 0 || lng !== 0) ? [lat, lng] : [-8.0646325, 111.9000061];
                    const zoom   = (lat !== 0 || lng !== 0) ? 16 : 11;

                    detailMiniMap = L.map('detailMiniMap', { zoomControl: true, scrollWheelZoom: false })
                                     .setView(center, zoom);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap'
                    }).addTo(detailMiniMap);

                    if (lat !== 0 || lng !== 0) {
                        detailMiniMarker = L.circleMarker([lat, lng], {
                            radius: 10, fillColor: color, color: '#fff',
                            weight: 2.5, opacity: 1, fillOpacity: 0.92
                        }).addTo(detailMiniMap)
                          .bindPopup(`<div style="font-family:'Poppins',sans-serif;font-size:0.82rem;">
                            <strong style="color:#0054A6">${d.jaringan_id || '-'}</strong><br>
                            <b>Provider:</b> ${d.nama_provider || '-'}<br>
                            <b>Lat:</b> ${lat.toFixed(7)}<br>
                            <b>Long:</b> ${lng.toFixed(7)}
                          </div>`)
                          .openPopup();

                        // Pulsing outer ring
                        L.circleMarker([lat, lng], {
                            radius: 18, fillColor: 'transparent',
                            color: color, weight: 2, opacity: 0.45
                        }).addTo(detailMiniMap);
                    }

                    detailMiniMap.invalidateSize();
                });
            });
        }

        // Destroy mini map when modal hides
        $('#modalDetail').on('hidden.bs.modal', function() {
            if (detailMiniMap) {
                detailMiniMap.remove();
                detailMiniMap = null;
                detailMiniMarker = null;
            }
        });

        // Import Preview & Confirm
        let validImportRows = [];
        $('#formImportPreview').on('submit', function(e) {
            e.preventDefault();
            let fd = new FormData(this);
            $('#btnPreviewExcel').html('<i class="fas fa-spinner fa-spin me-1"></i> Memproses...').prop('disabled', true);

            $.ajax({
                url: "{{ route('admin.tiang-fo.import-excel-preview') }}",
                type: "POST", data: fd, contentType: false, processData: false,
                success: function(res) {
                    $('#btnPreviewExcel').html('<i class="fas fa-search me-1"></i> Preview & Validasi').prop('disabled', false);
                    if (res.success) {
                        validImportRows = res.valid_rows;
                        $('#excelValidCount').text(res.valid_count);
                        $('#excelInvalidCount').text(res.invalid_count);
                        let tbody = $('#excelPreviewTable tbody').empty();

                        res.valid_rows.forEach(function(r) {
                            tbody.append(`<tr class="table-success">
                                <td><span class="badge bg-success">Valid</span></td>
                                <td>${r.row_num}</td>
                                <td class="fw-bold">${r.nama_provider || '-'}</td>
                                <td class="fw-bold">${r.jaringan_id}</td>
                                <td>${r.latitude}</td><td>${r.longitude}</td>
                                <td>${r.panjang_bentang}</td><td>${r.jumlah_tiang}</td>
                                <td>${r.tipe_jaringan}</td><td>${r.jumlah_core}</td>
                                <td>${r.diameter_kabel}</td><td>${r.warna_pengenal_tiang}</td>
                                <td>${r.keterangan || '-'}</td>
                                <td><small class="text-success"><i class="fas fa-check"></i> Siap disimpan</small></td>
                            </tr>`);
                        });
                        res.invalid_rows.forEach(function(r) {
                            tbody.append(`<tr class="table-danger">
                                <td><span class="badge bg-danger">Gagal</span></td>
                                <td>${r.row_num}</td>
                                <td>${r.nama_provider || '-'}</td>
                                <td>${r.jaringan_id}</td>
                                <td>${r.latitude}</td><td>${r.longitude}</td>
                                <td>${r.panjang_bentang}</td><td>${r.jumlah_tiang}</td>
                                <td>${r.tipe_jaringan}</td><td>${r.jumlah_core}</td>
                                <td>${r.diameter_kabel}</td><td>${r.warna_pengenal_tiang}</td>
                                <td>${r.keterangan || '-'}</td>
                                <td><small class="text-danger"><i class="fas fa-times me-1"></i>${r.errors}</small></td>
                            </tr>`);
                        });
                        $('#excelPreviewContainer').slideDown();
                    }
                },
                error: function(err) {
                    $('#btnPreviewExcel').html('<i class="fas fa-search me-1"></i> Preview & Validasi').prop('disabled', false);
                    let msg = 'Gagal memproses file.';
                    if (err.responseJSON) msg = err.responseJSON.message || Object.values(err.responseJSON.errors || {}).flat().join('\n');
                    alert(msg);
                }
            });
        });

        function confirmImport() {
            if (!validImportRows.length) { alert('Tidak ada baris valid untuk disimpan.'); return; }
            $('#btnConfirmImport').html('<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...').prop('disabled', true);
            $.ajax({
                url: "{{ route('admin.tiang-fo.import-excel-confirm') }}",
                type: "POST", contentType: "application/json",
                headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
                data: JSON.stringify({ rows: validImportRows }),
                success: function(res) { alert(res.message); location.reload(); },
                error: function(err) {
                    $('#btnConfirmImport').html('<i class="fas fa-save me-1"></i> Simpan Data Valid').prop('disabled', false);
                    alert((err.responseJSON && err.responseJSON.message) ? err.responseJSON.message : 'Gagal menyimpan.');
                }
            });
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
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</body>
</html>
