<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Add these for enhanced map features -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet-easybutton@2.4.0/src/easy-button.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.locatecontrol@0.72.0/dist/L.Control.Locate.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet-fullscreen@1.0.2/dist/leaflet.fullscreen.css">
    <style>
        :root {
            --primary: #0054A6;
            /* Biru Kominfo yang lebih tegas */
            --primary-light: #3A7BB8;
            --primary-dark: #003366;
            --primary-soft: #E6F0FA;
            --success: #28a745;
            --info: #17a2b8;
            --warning: #ffc107;
            --danger: #dc3545;
            --secondary: #6c757d;
            --light: #f8f9fa;
            --dark: #343a40;
            --gray-100: #f8f9fa;
            --gray-200: #e9ecef;
            --gray-300: #dee2e6;
            --gray-400: #ced4da;
            --gray-500: #adb5bd;
            --gray-600: #6c757d;
            --gray-700: #495057;
            --gray-800: #343a40;
            --gray-900: #212529;
            --shadow-sm: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            --shadow: 0 0.15rem 1.75rem 0 rgba(0, 84, 166, 0.15);
            --shadow-lg: 0 1rem 3rem rgba(0, 0, 0, 0.175);
            --border-radius: 0.375rem;
            --border-radius-lg: 0.5rem;
            --border-radius-sm: 0.25rem;
            --transition: all 0.2s ease-in-out;
            --card-border: 1px solid rgba(0, 84, 166, 0.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: var(--gray-800);
            line-height: 1.6;
            height: 100%;
            margin: 0;
        }

        .main-content {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top Navbar - Warna biru Kominfo */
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
            color: var(--dark, #212529);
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

        #profileDropdown button {
            background: none;
            border: none;
            color: var(--danger);
            padding: 0.5rem 0;
            width: 100%;
            text-align: left;
            cursor: pointer;
            font-size: 0.9rem;
            transition: var(--transition);
            border-radius: var(--border-radius-sm);
        }

        #profileDropdown button:hover {
            background-color: rgba(220, 53, 69, 0.1);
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

        /* Content Wrapper */
        .content-wrapper {
            flex: 1;
            padding: 1.5rem 2rem;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-top: 1px;

        }

        .col-md-4,
        .col-md-6,
        .col-md-8,
        .col-12 {
            padding: 0 0.75rem;
            margin-bottom: 1.5rem;
        }

        .col-md-4 {
            flex: 0 0 33.333%;
            max-width: 33.333%;
        }

        .col-md-6 {
            flex: 0 0 50%;
            max-width: 50%;
        }

        .col-md-8 {
            flex: 0 0 66.666%;
            max-width: 66.666%;
        }

        .col-12 {
            flex: 0 0 100%;
            max-width: 100%;
        }

        /* Stat Cards dengan desain lebih modern TOTAL LOKASI*/
        .stat-card {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-sm);
            border-top: 4px solid transparent;
            transition: var(--transition);
            padding: 1.5rem 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .stat-card:hover {
            box-shadow: var(--shadow);
            transform: translateY(-3px);
        }

        /* Warna Border & Icon berdasarkan tipe */
        .stat-card.primary {
            border-top-color: var(--primary);
        }

        .stat-card.success {
            border-top-color: var(--success);
        }

        .stat-card.danger {
            border-top-color: var(--danger);
        }

        /* Icon Lingkaran */
        .stat-icon-container {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 20px;
            /* Jarak icon ke teks */
            transition: var(--transition);
        }

        /* Sesuai warna card */
        .stat-card.primary .stat-icon-container {
            background-color: var(--primary);
        }

        .stat-card.success .stat-icon-container {
            background-color: var(--success);
        }

        .stat-card.danger .stat-icon-container {
            background-color: var(--danger);
        }

        /* Teks Info */
        .stat-info h5 {
            font-size: 1.3rem;
            color: var(--gray-600);
            margin-bottom: 4px;
            font-weight: 500;
            text-transform: uppercase;
        }

        .stat-info h3 {
            font-size: 3rem;
            font-weight: 700;
            color: var(--dark);
            margin: 0;
        }


        /* Enhanced Map Card */
        .map-card {
            background: white;
            border: var(--card-border);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            height: 100%;
            overflow: hidden;
        }

        .map-card:hover {
            box-shadow: var(--shadow);
        }

        .map-card .card-header {
            border-bottom: 1px solid rgba(0, 84, 166, 0.1);
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: white;
        }

        .map-card .card-header h5 {
            margin: 0;
            font-weight: 600;
            color: var(--primary);
            display: flex;
            align-items: center;
            font-size: 1.15rem;
        }

        .map-card .card-header h5 i {
            margin-right: 0.75rem;
            color: var(--primary);
        }

        .map-card .card-body {
            padding: 0;
            height: calc(100% - 60px);
        }

        .map-container {
            width: 100%;
            height: 100%;
            position: relative;
        }

        #map {
            width: 100%;
            height: 100%;
            min-height: 500px;
        }

        .map-placeholder {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            color: var(--gray-400);
            font-size: 1.1rem;
            flex-direction: column;
            background-color: var(--gray-100);
        }

        .map-placeholder i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--gray-300);
        }

        .map-actions {
            display: flex;
            gap: 0.75rem;
        }

        .map-action-btn {
            background: var(--primary);
            border: none;
            border-radius: var(--border-radius-sm);
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
            color: white;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
        }

        .map-action-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .map-action-btn i {
            font-size: 0.9rem;
        }

        /* Table styling for Top Providers */
        .table-container {
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .table-responsive {
            flex: 1;
            overflow-y: auto;
        }

        .table {
            width: 100%;
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table thead th {
            position: sticky;
            top: 0;
            background-color: var(--primary);
            color: white;
            font-weight: 500;
            padding: 0.75rem 1rem;
            border: none;
        }

        .table tbody tr {
            transition: var(--transition);
        }

        .table tbody tr:hover {
            background-color: var(--primary-soft);
        }

        .table tbody td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--gray-200);
            vertical-align: middle;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Enhanced Activity Card */
        .activity-card {
            height: 100%;
            background: white;
            border: var(--card-border);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
        }

        .activity-card:hover {
            box-shadow: var(--shadow);
        }

        .activity-card .card-header {
            border-bottom: 1px solid rgba(0, 84, 166, 0.1);
            padding: 1rem 1.5rem;
            background-color: white;
        }

        .activity-card .card-header h5 {
            margin: 0;
            font-weight: 600;
            color: var(--primary);
            display: flex;
            align-items: center;
            font-size: 1.15rem;
        }

        .activity-card .card-header h5 i {
            margin-right: 0.75rem;
            color: var(--primary);
        }

        .activity-card .card-body {
            padding: 1rem 1.5rem;
            flex: 1;
            overflow-y: auto;
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .activity-item {
            display: flex;
            gap: 1rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .activity-item:hover {
            background-color: var(--primary-soft);
            border-radius: var(--border-radius-sm);
            padding: 0.75rem;
        }

        .activity-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .activity-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1rem;
        }

        .activity-icon.success {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success);
        }

        .activity-icon.danger {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--danger);
        }

        .activity-icon.info {
            background-color: rgba(23, 162, 184, 0.1);
            color: var(--info);
        }

        .activity-icon.warning {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning);
        }

        .activity-content {
            flex: 1;
        }

        .activity-content p {
            margin: 0 0 0.25rem 0;
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .activity-content p strong {
            color: var(--primary-dark);
        }

        .activity-content small {
            color: var(--gray-600);
            font-size: 0.75rem;
            display: flex;
            align-items: center;
        }

        .activity-content small i {
            margin-right: 0.25rem;
            font-size: 0.7rem;
        }

        /* Modal Styling */
        .modal-content {
            border: none;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
        }

        .modal-header {
            background-color: var(--primary);
            color: white;
            border-bottom: none;
            border-radius: var(--border-radius-lg) var(--border-radius-lg) 0 0;
            padding: 1.25rem 1.5rem;
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
            opacity: 0.8;
        }

        .modal-title {
            font-weight: 600;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            border-top: 1px solid var(--gray-200);
            padding: 1rem 1.5rem;
        }

        /* Form Elements */
        .form-label {
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 1px solid var(--gray-300);
            border-radius: var(--border-radius-sm);
            padding: 0.5rem 0.75rem;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 0.25rem rgba(0, 84, 166, 0.15);
        }

        /* Buttons */
        .btn {
            border-radius: var(--border-radius-sm);
            padding: 0.5rem 1rem;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: var(--secondary);
            border-color: var(--secondary);
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #5a6268;
        }

        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .content-wrapper {
                padding: 1.25rem;
            }

            .col-md-4,
            .col-md-6,
            .col-md-8 {
                flex: 0 0 100%;
                max-width: 100%;
            }

            .top-navbar {
                padding: 0.8rem 1.25rem;
            }

            .user-profile span {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .content-wrapper {
                padding: 1rem;
            }
        }

        @media (max-width: 576px) {
            .map-card .card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }

            .map-actions {
                width: 100%;
                justify-content: flex-end;
            }
        }

        /* Equal height columns */
        .equal-height {
            display: flex;
            flex-wrap: wrap;
        }

        .equal-height>div {
            display: flex;
            flex-direction: column;
        }

        .equal-height .card {
            flex: 1;
        }

        /* Leaflet custom styles */
        .leaflet-control-layers {
            margin-top: 60px;
        }

        .leaflet-interactive.dashed-animated {
            stroke-dasharray: 5, 5;
            animation: dashmove 1s linear infinite;
        }

        @keyframes dashmove {
            to {
                stroke-dashoffset: -10;
            }
        }

        .label-provider {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 11px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .jarak-label {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 4px 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 11px;
            white-space: nowrap;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            font-family: 'Poppins', sans-serif;
        }

        /* Ringkasan Masa Sewa Lahan Grid & Card Styles */
        .sewa-summary-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
            margin-bottom: 0.85rem;
            padding: 0 0.25rem;
        }

        .sewa-summary-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 0;
        }

        .sewa-summary-link {
            font-size: 0.825rem;
            font-weight: 600;
            color: var(--primary);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 1rem;
            background: white;
            border: 1px solid rgba(0, 84, 166, 0.25);
            border-radius: 20px;
            box-shadow: 0 1px 3px rgba(0, 84, 166, 0.08);
            transition: all 0.2s ease;
        }

        .sewa-summary-link:hover {
            background: var(--primary-soft);
            border-color: var(--primary);
            color: var(--primary-dark);
            transform: translateX(2px);
            text-decoration: none;
        }

        .sewa-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .sewa-card-item {
            background: white;
            border-radius: var(--border-radius-lg, 12px);
            box-shadow: var(--shadow-sm, 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075));
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-top: 4px solid #ced4da;
            padding: 1.25rem 1.2rem;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
            min-height: 125px;
        }

        .sewa-card-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            text-decoration: none;
        }

        .sewa-card-item.aktif {
            border-top-color: #28a745;
        }
        .sewa-card-item.segera {
            border-top-color: #ffc107;
        }
        .sewa-card-item.berakhir {
            border-top-color: #dc3545;
        }
        .sewa-card-item.incomplete {
            border-top-color: #6c757d;
        }

        .sewa-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .sewa-badge {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0.25rem 0.65rem;
            border-radius: 20px;
            display: inline-block;
            line-height: 1.2;
        }

        .sewa-badge.aktif {
            background-color: #e8f5e9;
            color: #1b5e20;
        }
        .sewa-badge.segera {
            background-color: #fff8e1;
            color: #b78103;
        }
        .sewa-badge.berakhir {
            background-color: #ffebee;
            color: #b71c1c;
        }
        .sewa-badge.incomplete {
            background-color: #f1f3f5;
            color: #495057;
        }

        .sewa-icon-bubble {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .sewa-icon-bubble.aktif {
            background-color: #e8f5e9;
            color: #28a745;
        }
        .sewa-icon-bubble.segera {
            background-color: #fff8e1;
            color: #f59e0b;
        }
        .sewa-icon-bubble.berakhir {
            background-color: #ffebee;
            color: #dc3545;
        }
        .sewa-icon-bubble.incomplete {
            background-color: #f1f3f5;
            color: #6c757d;
        }

        .sewa-card-value {
            font-size: 2.3rem;
            font-weight: 800;
            line-height: 1.1;
            margin: 0.6rem 0 0.25rem;
            color: var(--dark, #212529);
        }

        .sewa-card-item.aktif .sewa-card-value {
            color: #198754;
        }
        .sewa-card-item.segera .sewa-card-value {
            color: #d97706;
        }
        .sewa-card-item.berakhir .sewa-card-value {
            color: #dc3545;
        }
        .sewa-card-item.incomplete .sewa-card-value {
            color: #495057;
        }

        .sewa-card-desc {
            font-size: 0.75rem;
            color: var(--gray-600, #6c757d);
            margin: 0;
            font-weight: 500;
        }

        @media (max-width: 992px) {
            .sewa-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .sewa-grid {
                grid-template-columns: 1fr;
            }
            .sewa-summary-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }

        .card .card-header {
            border-bottom: 1px solid rgba(0, 84, 166, 0.1);
            padding: 0.85rem 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: white;
        }
        .card .card-header h5 {
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 0.35rem 0.65rem;
            font-size: 0.72rem;
            font-weight: 600;
            border-radius: 4px;
            line-height: 1;
        }
        .badge.bg-danger { background-color: #dc3545; color: white; }
        .badge.bg-warning { background-color: #ffc107; color: #212529; }
        .badge.bg-success { background-color: #28a745; color: white; }
        .badge.bg-secondary { background-color: #6c757d; color: white; }
        .badge.bg-info { background-color: #17a2b8; color: white; }

        .btn-outline-primary {
            color: var(--primary);
            border: 1px solid var(--primary);
            background: white;
            padding: 0.3rem 0.75rem;
            font-size: 0.8rem;
            font-weight: 500;
            border-radius: 4px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.2s;
        }
        .btn-outline-primary:hover {
            background: var(--primary);
            color: white;
            text-decoration: none;
        }
    </style>
    @stack('styles')
</head>

<body>
    @include('layouts.sidebar')

    <div class="main-content">
        <header class="top-navbar">
            <div class="navbar-left">
                <h3><i class="fas fa-map-marked-alt"></i> Dashboard Admin</h3>
            </div>

            @auth
            <div class="navbar-right">
                <div class="user-profile" onclick="toggleDropdown()">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0054A6&color=fff" alt="{{ Auth::user()->name }}">
                    <span>{{ Auth::user()->name }}</span>
                    <i class="fas fa-chevron-down" style="font-size: 0.8rem;"></i>
                </div>

                <div id="profileDropdown">
                    <div style="margin-bottom: 1rem;">
                        <p style="margin: 0 0 0.25rem 0; font-weight: 600; color: var(--dark);">{{ Auth::user()->name }}</p>
                        <p style="margin: 0; font-size: 0.8rem; color: var(--gray-600);">Administrator</p>
                    </div>
                    <hr style="margin: 0.75rem 0; border-color: var(--gray-200);">



                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-link text-danger p-0">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
            @endauth

        </header>

        <div class="content-wrapper mt-1">
            <!-- Summary Stat Cards Row -->
            <div class="row equal-height">
                <!-- Total Menara Card -->
                <div class="col-md-6">
                    <div class="card stat-card primary">
                        <div class="card-body text-center">
                            <div class="stat-icon-container">
                                <i class="fas fa-broadcast-tower"></i>
                            </div>
                            <div class="stat-info">
                                <h5>Total Lokasi Menara</h5>
                                <h3>{{ number_format($totalLokasi, 0, ',', '.') }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Tiang FO Card -->
                <div class="col-md-6">
                    <div class="card stat-card success">
                        <div class="card-body text-center">
                            <div class="stat-icon-container">
                                <i class="fas fa-network-wired"></i>
                            </div>
                            <div class="stat-info">
                                <h5>Total Tiang Fiber Optik</h5>
                                <h3>{{ number_format($totalTiangFo ?? 0, 0, ',', '.') }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Status Masa Sewa Lahan -->
            <div class="sewa-summary-header">
                <h4 class="sewa-summary-title">
                    <i class="fas fa-calendar-alt text-primary"></i> Ringkasan Masa Sewa Lahan Menara
                </h4>
                <a href="{{ route('admin.pengingat-sewa.index') }}" class="sewa-summary-link">
                    <span>Lihat Halaman Pengingat Sewa</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="sewa-grid">
                <!-- Card 1: Aktif -->
                <a href="{{ route('admin.pengingat-sewa.index', ['status' => 'aktif']) }}" class="sewa-card-item aktif">
                    <div class="sewa-card-top">
                        <span class="sewa-badge aktif">Aktif</span>
                        <div class="sewa-icon-bubble aktif">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="sewa-card-value">{{ number_format($sewaStats['aktif'] ?? 0, 0, ',', '.') }}</div>
                    <p class="sewa-card-desc">Masa sewa aman (&gt; {{ config('menara.sewa_warning_days', 90) }} hari)</p>
                </a>

                <!-- Card 2: Segera Berakhir -->
                <a href="{{ route('admin.pengingat-sewa.index', ['status' => 'segera_berakhir']) }}" class="sewa-card-item segera">
                    <div class="sewa-card-top">
                        <span class="sewa-badge segera">Segera Berakhir</span>
                        <div class="sewa-icon-bubble segera">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                    <div class="sewa-card-value">{{ number_format($sewaStats['segera_berakhir'] ?? 0, 0, ',', '.') }}</div>
                    <p class="sewa-card-desc">&le; {{ config('menara.sewa_warning_days', 90) }} hari sebelum berakhir</p>
                </a>

                <!-- Card 3: Berakhir -->
                <a href="{{ route('admin.pengingat-sewa.index', ['status' => 'berakhir']) }}" class="sewa-card-item berakhir">
                    <div class="sewa-card-top">
                        <span class="sewa-badge berakhir">Berakhir</span>
                        <div class="sewa-icon-bubble berakhir">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                    <div class="sewa-card-value">{{ number_format($sewaStats['berakhir'] ?? 0, 0, ',', '.') }}</div>
                    <p class="sewa-card-desc">Kontrak sewa telah lewat tempo</p>
                </a>

                <!-- Card 4: Data Belum Lengkap -->
                <a href="{{ route('admin.pengingat-sewa.index', ['status' => 'belum_lengkap']) }}" class="sewa-card-item incomplete">
                    <div class="sewa-card-top">
                        <span class="sewa-badge incomplete">Belum Lengkap</span>
                        <div class="sewa-icon-bubble incomplete">
                            <i class="fas fa-info-circle"></i>
                        </div>
                    </div>
                    <div class="sewa-card-value">{{ number_format($sewaStats['belum_lengkap'] ?? 0, 0, ',', '.') }}</div>
                    <p class="sewa-card-desc">Tanggal mulai / lama sewa belum diisi</p>
                </a>
            </div>

            <!-- Top Providers Tables Row -->
            <div class="row equal-height">
                <!-- Daftar Provider Menara -->
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header py-2">
                            <h5 class="mb-0"><i class="fas fa-signal"></i> Daftar Provider Menara</h5>
                        </div>
                        <div class="card-body p-0">
                            <div style="max-height: 320px; overflow-y: auto;">
                                <table class="table table-hover mb-0 align-middle">
                                    <thead class="table-light sticky-top" style="position: sticky; top: 0; z-index: 1;">
                                        <tr>
                                            <th>Provider</th>
                                            <th class="text-center">Total Menara</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($topProviders as $provider)
                                        <tr>
                                            <td class="fw-semibold">{{ $provider->provider }}</td>
                                            <td class="text-center font-bold text-lg text-[#1e2a78]" style="color: #1e2a78; font-weight: 700; font-size: 1.125rem;">{{ number_format($provider->total, 0, ',', '.') }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="2" class="text-center py-3 text-muted">Belum ada data provider menara</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daftar Provider Tiang FO -->
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header py-2">
                            <h5 class="mb-0"><i class="fas fa-network-wired"></i> Daftar Provider Tiang FO</h5>
                        </div>
                        <div class="card-body p-0">
                            <div style="max-height: 320px; overflow-y: auto;">
                                <table class="table table-hover mb-0 align-middle">
                                    <thead class="table-light sticky-top" style="position: sticky; top: 0; z-index: 1;">
                                        <tr>
                                            <th>Nama Provider</th>
                                            <th>Warna Tiang</th>
                                            <th class="text-center">Total Tiang FO</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($topProvidersFo ?? [] as $providerFo)
                                        <tr>
                                            <td class="fw-semibold">{{ $providerFo->nama_provider }}</td>
                                            <td>
                                                @php
                                                    $colorStr = $providerFo->warna_pengenal ?? '-';
                                                @endphp
                                                @if($colorStr === '-' || empty($colorStr))
                                                    <span class="text-muted" style="font-size: 0.875rem;">-</span>
                                                @else
                                                    @php
                                                        $colorItems = array_values(array_filter(array_unique(array_map('trim', preg_split('/[,;\/]+/', $colorStr)))));
                                                        $formattedColors = array_map(function($c) {
                                                            return ucwords(strtolower($c));
                                                        }, $colorItems);
                                                    @endphp
                                                    <span class="text-gray-700 text-sm font-medium" style="color: #374151; font-size: 0.875rem; font-weight: 500;">
                                                        {{ implode(', ', $formattedColors) }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-center font-bold text-lg text-green-700" style="color: #15803d; font-weight: 700; font-size: 1.125rem;">{{ number_format($providerFo->total, 0, ',', '.') }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-3 text-muted">Belum ada data provider tiang FO</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Perhatian Masa Sewa Menara (Segera Berakhir & Berakhir) -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                            <div>
                                <h5 class="mb-0 fw-bold text-dark">
                                    <i class="fas fa-exclamation-circle text-danger me-2"></i> Perhatian Masa Sewa Lahan (Segera Berakhir &amp; Berakhir)
                                </h5>
                                <small class="text-muted">Daftar lokasi menara yang masa sewanya telah habis atau akan habis dalam &le; {{ config('menara.sewa_warning_days', 90) }} hari</small>
                            </div>
                            <a href="{{ route('admin.pengingat-sewa.index') }}" class="btn btn-sm btn-outline-primary">
                                Buka Semua Tabel Sewa <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                        <div class="card-body p-0">
                            <div style="max-height: 280px; overflow-y: auto;">
                                <table class="table table-hover mb-0 align-middle">
                                    <thead class="table-light sticky-top" style="position: sticky; top: 0; z-index: 1;">
                                        <tr>
                                            <th>Provider</th>
                                            <th>Lokasi (Kecamatan / Desa)</th>
                                            <th>Tgl Berakhir</th>
                                            <th class="text-center">Sisa Hari</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($sewaPerhatian as $item)
                                        @php
                                            $st = $item->status_sewa;
                                            $sisa = $item->sisa_hari_sewa;
                                        @endphp
                                        <tr>
                                            <td class="fw-semibold text-primary">
                                                {{ $item->provider }}
                                                <small class="text-muted d-block" style="font-size: 0.75rem;">ID: #{{ $item->id }}</small>
                                            </td>
                                            <td>
                                                <div class="small fw-medium">{{ $item->desa }}, Kec. {{ $item->kecamatan }}</div>
                                                <small class="text-muted text-truncate d-inline-block" style="max-width: 220px;">{{ $item->alamat ?: '-' }}</small>
                                            </td>
                                            <td>
                                                @if($item->tanggal_berakhir_sewa)
                                                    <span class="small fw-medium">{{ $item->tanggal_berakhir_sewa->format('d/m/Y') }}</span>
                                                @else
                                                    <span class="text-muted small">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($sisa !== null)
                                                    @if($sisa < 0)
                                                        <span class="badge bg-danger">Lewat {{ abs($sisa) }} hari</span>
                                                    @elseif($sisa === 0)
                                                        <span class="badge bg-danger">Hari ini</span>
                                                    @else
                                                        <span class="badge bg-warning text-dark">{{ $sisa }} hari lagi</span>
                                                    @endif
                                                @else
                                                    <span class="text-muted small">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($st === 'Berakhir')
                                                    <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> Berakhir</span>
                                                @elseif($st === 'Segera Berakhir')
                                                    <span class="badge bg-warning text-dark"><i class="fas fa-exclamation-triangle me-1"></i> Segera Berakhir</span>
                                                @elseif($st === 'Aktif')
                                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Aktif</span>
                                                @else
                                                    <span class="badge bg-secondary"><i class="fas fa-question-circle me-1"></i> Belum Lengkap</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('admin.lokasi.edit', $item->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size: 0.75rem;" title="Perbarui Masa Sewa">
                                                    <i class="fas fa-edit me-1"></i> Perbarui
                                                </a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">
                                                <i class="fas fa-check-circle text-success fa-2x mb-2 d-block"></i>
                                                Tidak ada menara yang berstatus "Segera Berakhir" atau "Berakhir". Semua masa sewa lahan dalam status aman.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div class="row">
                <div class="col-12">
                    <div class="card map-card">
                        <div class="card-header">
                            <h5><i class="fas fa-map-marked-alt"></i> Peta Lokasi</h5>
                            <div class="map-actions">
                                <button type="button" class="map-action-btn" data-bs-toggle="modal" data-bs-target="#filterModal">
                                    <i class="fas fa-filter"></i> Filter Lokasi
                                </button>
                            </div>

                            <!-- Modal Filter -->
                            <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form id="filterForm">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="filterModalLabel">Filter Lokasi</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="filterKecamatan" class="form-label">Kecamatan</label>
                                                    <input type="text" class="form-control" id="filterKecamatan" placeholder="Masukkan nama kecamatan">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="filterProvider" class="form-label">Nama Tempat</label>
                                                    <input type="text" class="form-control" id="filterProvider" placeholder="Masukkan nama provider">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" id="resetFilterBtn" class="btn btn-secondary">
                                                    <i class="fas fa-undo"></i> Reset
                                                </button>
                                                <button type="button" id="applyFilterBtn" class="btn btn-primary">
                                                    <i class="fas fa-check"></i> Terapkan Filter
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="map-container">
                                <div id="map">
                                    <div class="map-placeholder">
                                        <i class="fas fa-map-marked-alt"></i>
                                        <p>Memuat peta...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Aktivitas Terkini -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card activity-card">
                        <div class="card-header">
                            <h5><i class="fas fa-history"></i> Aktivitas Terkini</h5>
                        </div>
                        <div class="card-body">
                            <div class="activity-list">
                                @forelse ($latestActivities as $activity)
                                <div class="activity-item">
                                    <div class="activity-icon {{ $activity->icon }}">
                                        @if($activity->icon === 'success')
                                        <i class="fas fa-check"></i>
                                        @elseif($activity->icon === 'danger')
                                        <i class="fas fa-times"></i>
                                        @elseif($activity->icon === 'info')
                                        <i class="fas fa-info-circle"></i>
                                        @elseif($activity->icon === 'warning')
                                        <i class="fas fa-exclamation-triangle"></i>
                                        @else
                                        <i class="fas fa-circle"></i>
                                        @endif
                                    </div>
                                    <div class="activity-content">
                                        <p><strong>{{ $activity->actor }}</strong> {{ $activity->action }}</p>
                                        <small><i class="far fa-clock"></i> {{ $activity->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                @empty
                                <div class="text-center py-3 text-muted">
                                    <i class="fas fa-info-circle"></i> Belum ada aktivitas
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>
    <script src="https://unpkg.com/leaflet-easybutton@2.4.0/src/easy-button.js"></script>
    <script src="https://unpkg.com/leaflet.locatecontrol@0.72.0/dist/L.Control.Locate.min.js"></script>
    <script src="https://unpkg.com/leaflet-fullscreen@1.0.2/dist/Leaflet.fullscreen.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Toggle dropdown menu
        function toggleDropdown() {
            const dropdown = document.getElementById("profileDropdown");
            dropdown.classList.toggle("active");
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById("profileDropdown");
            const profile = document.querySelector('.user-profile');

            if (!profile.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.remove("active");
            }
        });

        let garisTerdekatLayers = [];
        let nearestLines = [];
        let distanceLabels = [];
        let filterSedangAktif = false;

        document.addEventListener('DOMContentLoaded', function() {
            const places = @json($places);
            console.log(places);

            const map = L.map('map', {
                zoomControl: false,
                preferCanvas: true
            }).setView([-8.100377, 111.877092], 12);

            document.querySelector('.map-placeholder').style.display = 'none';

            const baseLayers = {
                "OpenStreetMap": L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: false,
                    maxZoom: 19,
                }),
                "Satellite": L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    attribution: false,
                    maxZoom: 19
                }),
                "Light Gray": L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
                    attribution: false,
                    maxZoom: 16
                })
            };

            baseLayers.OpenStreetMap.addTo(map);

            L.control.layers(baseLayers, null, {
                position: 'bottomright',
                collapsed: false
            }).addTo(map);

            const markers = L.layerGroup().addTo(map);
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
                    }).addTo(map);

                    map.fitBounds(tulungagungBorder.getBounds());
                });

            const allMarkers = [];
            const lokasiShowUrl = "{{ route('lokasi.show', ':id') }}";


            function createCustomIcon() {
                return L.icon({
                    iconUrl: '/img/antenna.png',
                    iconSize: [30, 45],
                    iconAnchor: [15, 45],
                    popupAnchor: [1, -38]
                });
            }

            if (places && places.length > 0) {
                places.forEach(function(place) {
                    const marker = L.marker([place.latitude, place.longitude], {
                        icon: createCustomIcon()
                    });

                    marker.placeData = place;

                    const popupContent = `
                            <div class="card" style="width: 300px; font-family:'Poppins', sans-serif; font-size:0.85rem;">
                                <div class="card-header bg-primary text-white p-2" style="font-size:1rem; font-weight:600;">
                                    Detail Lokasi
                                </div>
                                <div class="card-body" style="max-height:300px; overflow-y:auto; padding:8px;">
                                    <div class="detail-item"><label>Provider:</label> <p>${place.provider || '-'}</p></div>
                                    <div class="detail-item"><label>Alamat:</label> <p>${place.alamat || '-'}</p></div>
                                    <div class="detail-item"><label>Desa:</label> <p>${place.desa || '-'}</p></div>
                                    <div class="detail-item"><label>Kecamatan:</label> <p>${place.kecamatan || '-'}</p></div>
                                    <div class="detail-item"><label>Tinggi Menara:</label> <p>${place.tinggi || '-'} meter</p></div>
                                    <div class="detail-item"><label>Jumlah Penyewa:</label> <p>${place.jumlah_penyewa || '-'}</p></div>
                                    <div class="detail-item"><label>Jumlah Kaki Menara:</label> <p>${place.jumlah_kaki || '-'}</p></div>
                                    <div class="detail-item"><label>Tahun Pembangunan:</label> <p>${place.tahun || '-'}</p></div>
                                    <div class="detail-item"><label>Pemilik Lahan:</label> <p>${place.pemilik_lahan || '-'}</p></div>
                                    <div class="detail-item"><label>Masa Sewa:</label> <p>${place.masa_sewa || '-'}</p></div>
                                    <div class="detail-item"><label>Tanggal Survei:</label> <p>${place.tanggal_survei || '-'}</p></div>
                                    <div class="detail-item"><label>Lama Sewa Lahan:</label> <p>${place.lama_sewa_lahan || '-'}</p></div>
                                    <div class="detail-item"><label>Penanggung Jawab:</label> <p>${place.penanggung_jawab || '-'}</p></div>
                                    <div class="detail-item"><label>Email:</label> <p>${place.email || '-'}</p></div>
                                    <div class="detail-item"><label>No. Telepon:</label> <p>${place.no_telepon || '-'}</p></div>
                                    <div class="detail-item"><label>Tanggal Rekomendasi Surat:</label> <p>${place.tgl_rekomendasi_surat || '-'}</p></div>
                                    <div class="detail-item"><label>No. Surat Pengantar:</label> <p>${place.no_surat_pengantar || '-'}</p></div>
                                    <div class="detail-item"><label>No. Surat Rekomendasi:</label> <p>${place.no_surat_rekomendasi || '-'}</p></div>
                                    <div class="detail-item"><label>Koordinat (Lat, Lng):</label> <p>${place.latitude}, ${place.longitude}</p></div>
                                </div>
                            </div>
                        `;

                    marker.bindPopup(popupContent, {
                        maxWidth: 350
                    });
                    markers.addLayer(marker);
                    allMarkers.push(marker);
                });


                map.addLayer(markers);

                document.getElementById('filterModal').addEventListener('show.bs.modal', function() {
                    document.getElementById('filterKecamatan').value = '';
                    document.getElementById('filterProvider').value = '';
                    filterSedangAktif = false;

                    if (window.tempLines) {
                        window.tempLines.forEach(line => map.removeLayer(line));
                        window.tempLines = [];
                    }

                    markers.clearLayers();
                    allMarkers.forEach(marker => {
                        markers.addLayer(marker);
                    });
                });

                document.getElementById('applyFilterBtn').addEventListener('click', function() {
                    const kecamatanInput = document.getElementById('filterKecamatan').value.trim().toLowerCase();
                    const providerInput = document.getElementById('filterProvider').value.trim().toLowerCase();

                    filterSedangAktif = true;

                    if (window.tempLines) {
                        window.tempLines.forEach(line => map.removeLayer(line));
                        window.tempLines = [];
                    }

                    markers.clearLayers();
                    let adaYangCocok = false;

                    allMarkers.forEach(marker => {
                        const {
                            kecamatan,
                            provider
                        } = marker.placeData;
                        const cocokKecamatan = !kecamatanInput || (kecamatan && kecamatan.toLowerCase().includes(kecamatanInput));
                        const cocokProvider = !providerInput || (provider && provider.toLowerCase().includes(providerInput));
                        if (cocokKecamatan && cocokProvider) {
                            markers.addLayer(marker);
                            adaYangCocok = true;
                        }
                    });

                    if (!adaYangCocok) {
                        alert("Data tidak ditemukan berdasarkan filter yang dimasukkan.");
                    }

                    const modalEl = document.getElementById('filterModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    modal.hide();
                });

                document.getElementById('resetFilterBtn').addEventListener('click', function() {
                    filterSedangAktif = false;
                    markers.clearLayers();
                    allMarkers.forEach(marker => markers.addLayer(marker));
                    document.getElementById('filterForm').reset();
                });

                map.on('click', function(e) {
                    if (filterSedangAktif) return;

                    const currentZoom = map.getZoom();
                    const clickLatLng = e.latlng;

                    if (window.tempLines) {
                        window.tempLines.forEach(l => map.removeLayer(l));
                    }
                    window.tempLines = [];

                    const sorted = places
                        .map(place => {
                            const distance = map.distance(clickLatLng, L.latLng(place.latitude, place.longitude));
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
                        }).addTo(map);
                        window.tempLines.push(line);


                        const distanceText = `${Math.round(item.distance)} m`;
                        const label = L.divIcon({
                            className: 'distance-label',
                            html: `
                            <div style="
                                    background-color: rgba(255, 255, 255, 0.95);
                                    border: 1px solid #ddd;
                                    padding: 5px 8px;
                                    border-radius: 4px;
                                    font-family: 'Poppins', sans-serif;
                                    color: #333;
                                    min-width: 100px;
                                    max-width: 140px;
                                    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                                ">
                                <div style="
                                    font-weight: 600;
                                    font-size: 11px;
                                    color: var(--primary);
                                    margin-bottom: 1px;
                                ">
                                    ${index + 1}. ${item.place.provider}
                                </div>
                                <div style="
                                    color: var(--gray-600);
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
                        }).addTo(map);
                        window.tempLines.push(labelMarker);
                    });
                });

                map.on('zoomend', () => {
                    const currentZoom = map.getZoom();

                    if (window.tempLines && window.tempLines.length) {
                        window.tempLines.forEach(layer => {
                            if (layer instanceof L.Marker && layer.options.icon?.options.className === 'distance-label') {
                                if (currentZoom < 13) {
                                    map.removeLayer(layer);
                                } else {
                                    map.addLayer(layer);
                                }
                            }
                        });
                    }
                });
                map.fitBounds(markers.getBounds(), {
                    padding: [50, 50],
                    maxZoom: 15
                });
            } else {
                document.querySelector('.map-placeholder p').textContent = 'Tidak ada data lokasi';
            }

            L.control.zoom({
                position: 'topright'
            }).addTo(map);
            L.control.scale({
                position: 'bottomleft',
                imperial: false
            }).addTo(map);

            const locateControl = L.control.locate({
                position: 'topright',
                drawCircle: true,
                showPopup: true,
                locateOptions: {
                    maxZoom: 16,
                    enableHighAccuracy: true
                },
                icon: 'fas fa-location-arrow',
                iconLoading: 'fas fa-spinner fa-spin',
                metric: true,
                onLocationError: function(err) {
                    alert("Tidak dapat mendapatkan lokasi Anda: " + err.message);
                },
                strings: {
                    title: "Tunjukkan lokasi saya",
                    popup: "Anda berada dalam radius {distance} {unit} dari titik ini"
                }
            }).addTo(map);

            L.control.fullscreen({
                position: 'topright',
                title: 'Toggle Fullscreen',
                titleCancel: 'Exit Fullscreen',
                forceSeparateButton: true
            }).addTo(map);

            function haversineDistance(lat1, lon1, lat2, lon2) {
                const toRad = deg => deg * Math.PI / 180;
                const R = 6371;
                const dLat = toRad(lat2 - lat1);
                const dLon = toRad(lon2 - lon1);
                const a = Math.sin(dLat / 2) ** 2 +
                    Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
                    Math.sin(dLon / 2) ** 2;
                return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
            }

            function clearDistanceLines() {
                distanceLines.forEach(l => map.removeLayer(l));
                distanceLines = [];
            }
        });
    </script>
    @stack('scripts')
</body>

</html>