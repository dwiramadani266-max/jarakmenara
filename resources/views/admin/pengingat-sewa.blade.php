<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengingat Masa Sewa Lahan Menara | Admin</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Bootstrap 5 CSS & JS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0054A6;
            --primary-light: #3A7BB8;
            --primary-dark: #003366;
            --primary-soft: #E6F0FA;
            --success: #28a745;
            --info: #17a2b8;
            --warning: #ffc107;
            --danger: #dc3545;
            --secondary: #6c757d;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: #343a40;
            margin: 0;
            padding: 0;
        }

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s;
        }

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
        }

        .stat-card-sewa {
            background: white;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            padding: 1.25rem 1rem;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stat-card-sewa:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.08);
        }

        .stat-icon-wrapper {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .badge-status-sewa {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.35rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.02em;
            border: 1px solid transparent;
        }

        .badge-aktif {
            background-color: #d1fae5;
            color: #065f46;
            border-color: #a7f3d0;
        }

        .badge-segera {
            background-color: #fef3c7;
            color: #92400e;
            border-color: #fde68a;
        }

        .badge-berakhir {
            background-color: #fee2e2;
            color: #991b1b;
            border-color: #fecaca;
        }

        .badge-incomplete {
            background-color: #f1f5f9;
            color: #475569;
            border-color: #e2e8f0;
        }

        .table-custom {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            border: 1px solid #e2e8f0;
        }

        .table-custom th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.9rem 1rem;
            border-bottom: 2px solid #e2e8f0;
        }

        .table-custom td {
            padding: 0.85rem 1rem;
            vertical-align: middle;
            font-size: 0.875rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .table-custom tbody tr:hover {
            background-color: #f8fafc;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    @include('layouts.sidebar')

    <div class="main-content">
        <!-- Top Navbar -->
        <header class="top-navbar">
            <div class="navbar-left">
                <h3><i class="fas fa-calendar-times me-2"></i> Pengingat Masa Sewa Lahan Menara</h3>
            </div>
            <div class="navbar-right d-flex align-items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </header>

        <div class="container-fluid p-4">
            <!-- Alert Info Batas Waktu -->
            <div class="alert alert-info border-0 shadow-sm d-flex align-items-center gap-3 mb-4 rounded-3">
                <i class="fas fa-info-circle fa-2x text-primary flex-shrink-0"></i>
                <div>
                    <strong>Ketentuan Ambang Batas:</strong>
                    Status <em>"Segera Berakhir"</em> diberikan apabila sisa masa sewa lahan menara tersisa
                    <strong>&le; {{ config('menara.sewa_warning_days', 90) }} hari</strong> dari tanggal berakhir.
                    Perbarui tanggal mulai sewa atau lama sewa melalui tautan form ubah lokasi di bawah ini.
                </div>
            </div>

            <!-- Kartu Ringkasan Status Sewa -->
            <div class="row g-3 mb-4">
                <!-- Aktif -->
                <div class="col-6 col-md-3">
                    <a href="{{ route('admin.pengingat-sewa.index', ['status' => 'aktif', 'q' => $search]) }}" class="text-decoration-none">
                        <div class="stat-card-sewa {{ $statusFilter === 'aktif' ? 'border-success shadow' : '' }}">
                            <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <div class="text-muted small fw-medium text-uppercase">Aktif</div>
                                <h3 class="mb-0 fw-bold text-success">{{ number_format($sewaStats['aktif'] ?? 0, 0, ',', '.') }}</h3>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Segera Berakhir -->
                <div class="col-6 col-md-3">
                    <a href="{{ route('admin.pengingat-sewa.index', ['status' => 'segera_berakhir', 'q' => $search]) }}" class="text-decoration-none">
                        <div class="stat-card-sewa {{ $statusFilter === 'segera_berakhir' ? 'border-warning shadow' : '' }}">
                            <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div>
                                <div class="text-muted small fw-medium text-uppercase">Segera Berakhir</div>
                                <h3 class="mb-0 fw-bold text-warning">{{ number_format($sewaStats['segera_berakhir'] ?? 0, 0, ',', '.') }}</h3>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Berakhir -->
                <div class="col-6 col-md-3">
                    <a href="{{ route('admin.pengingat-sewa.index', ['status' => 'berakhir', 'q' => $search]) }}" class="text-decoration-none">
                        <div class="stat-card-sewa {{ $statusFilter === 'berakhir' ? 'border-danger shadow' : '' }}">
                            <div class="stat-icon-wrapper bg-danger bg-opacity-10 text-danger">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <div>
                                <div class="text-muted small fw-medium text-uppercase">Berakhir</div>
                                <h3 class="mb-0 fw-bold text-danger">{{ number_format($sewaStats['berakhir'] ?? 0, 0, ',', '.') }}</h3>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Data Belum Lengkap -->
                <div class="col-6 col-md-3">
                    <a href="{{ route('admin.pengingat-sewa.index', ['status' => 'belum_lengkap', 'q' => $search]) }}" class="text-decoration-none">
                        <div class="stat-card-sewa {{ $statusFilter === 'belum_lengkap' ? 'border-secondary shadow' : '' }}">
                            <div class="stat-icon-wrapper bg-secondary bg-opacity-10 text-secondary">
                                <i class="fas fa-question-circle"></i>
                            </div>
                            <div>
                                <div class="text-muted small fw-medium text-uppercase">Belum Lengkap</div>
                                <h3 class="mb-0 fw-bold text-secondary">{{ number_format($sewaStats['belum_lengkap'] ?? 0, 0, ',', '.') }}</h3>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Filter & Pencarian Bar -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-3">
                    <form action="{{ route('admin.pengingat-sewa.index') }}" method="GET" class="row g-2 align-items-center">
                        <div class="col-12 col-md-5">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
                                <input type="text" name="q" value="{{ $search }}" class="form-control border-start-0" placeholder="Cari provider, desa, kecamatan, pemilik lahan...">
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <select name="status" class="form-select">
                                <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua Status Sewa</option>
                                <option value="aktif" {{ $statusFilter === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="segera_berakhir" {{ $statusFilter === 'segera_berakhir' ? 'selected' : '' }}>Segera Berakhir (&le; 90 hari)</option>
                                <option value="berakhir" {{ $statusFilter === 'berakhir' ? 'selected' : '' }}>Berakhir (Lewat Tempo)</option>
                                <option value="belum_lengkap" {{ $statusFilter === 'belum_lengkap' ? 'selected' : '' }}>Data Belum Lengkap</option>
                            </select>
                        </div>

                        <div class="col-6 col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="fas fa-filter me-1"></i> Filter
                            </button>
                            @if(!empty($search) || ($statusFilter !== 'all' && !empty($statusFilter)))
                            <a href="{{ route('admin.pengingat-sewa.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                                <i class="fas fa-undo"></i>
                            </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabel Data Lokasi Menara -->
            <div class="table-custom">
                <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom bg-white">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-list me-2 text-primary"></i> Daftar Masa Sewa Lahan Menara
                        <span class="badge bg-light text-dark border ms-2">{{ $places->count() }} Data</span>
                    </h5>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Provider</th>
                                <th>Lokasi / Wilayah</th>
                                <th>Pemilik Lahan</th>
                                <th class="text-center">Lama Sewa</th>
                                <th>Tgl Mulai Sewa</th>
                                <th>Tgl Berakhir</th>
                                <th class="text-center">Sisa Waktu</th>
                                <th class="text-center">Status</th>
                                <th class="text-center" style="width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($places as $index => $place)
                            @php
                                $status = $place->status_sewa;
                                $sisa = $place->sisa_hari_sewa;
                            @endphp
                            <tr>
                                <td class="text-center text-muted fw-semibold">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-primary">{{ $place->provider }}</div>
                                    <small class="text-muted font-monospace">ID: #{{ $place->id }}</small>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 240px;" title="{{ $place->alamat }}">{{ $place->alamat ?: '-' }}</div>
                                    <small class="text-muted">{{ $place->desa }}, Kec. {{ $place->kecamatan }}</small>
                                </td>
                                <td>
                                    <div class="fw-medium text-dark">{{ $place->pemilik_lahan ?: '-' }}</div>
                                    <small class="text-muted">{{ $place->masa_sewa ?: '-' }}</small>
                                </td>
                                <td class="text-center">
                                    @if($place->lama_sewa_lahan > 0)
                                    <span class="badge bg-light text-dark border">{{ $place->lama_sewa_lahan }} Tahun</span>
                                    @else
                                    <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($place->tanggal_mulai_sewa)
                                    <div class="fw-medium">{{ \Carbon\Carbon::parse($place->tanggal_mulai_sewa)->format('d M Y') }}</div>
                                    @else
                                    <span class="text-muted italic small">Belum diisi</span>
                                    @endif
                                </td>
                                <td>
                                    @if($place->tanggal_berakhir_sewa)
                                    <div class="fw-medium">{{ $place->tanggal_berakhir_sewa->format('d M Y') }}</div>
                                    @else
                                    <span class="text-muted italic small">Belum dihitung</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($sisa !== null)
                                        @if($sisa < 0)
                                            <span class="text-danger fw-bold">Lewat {{ abs($sisa) }} hari</span>
                                        @elseif($sisa === 0)
                                            <span class="text-danger fw-bold">Hari ini</span>
                                        @elseif($sisa <= 90)
                                            <span class="text-warning fw-bold">{{ $sisa }} hari lagi</span>
                                        @else
                                            <span class="text-success fw-medium">{{ $sisa }} hari lagi</span>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($status === 'Aktif')
                                        <span class="badge-status-sewa badge-aktif">
                                            <i class="fas fa-check-circle"></i> Aktif
                                        </span>
                                    @elseif($status === 'Segera Berakhir')
                                        <span class="badge-status-sewa badge-segera">
                                            <i class="fas fa-exclamation-triangle"></i> Segera Berakhir
                                        </span>
                                    @elseif($status === 'Berakhir')
                                        <span class="badge-status-sewa badge-berakhir">
                                            <i class="fas fa-times-circle"></i> Berakhir
                                        </span>
                                    @else
                                        <span class="badge-status-sewa badge-incomplete">
                                            <i class="fas fa-question-circle"></i> Belum Lengkap
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.lokasi.edit', $place->id) }}" class="btn btn-sm btn-outline-primary" title="Perbarui Masa Sewa">
                                        <i class="fas fa-edit me-1"></i> Perbarui
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="fas fa-clipboard-list fa-3x mb-3 text-secondary opacity-50"></i>
                                    <p class="mb-0">Tidak ada data lokasi menara yang cocok dengan filter atau pencarian ini.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
