<style>
    /* Sidebar */
    .sidebar {
        width: 250px;
        background: #1a3e72;
        color: white;
        height: 100vh;
        position: fixed;
        transition: all 0.3s;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        /* biar logout turun ke bawah */
    }

    .sidebar.collapsed {
        margin-left: -250px;
    }

    /* Header */
    .sidebar-header {
        background: linear-gradient(135deg, #1d3557, #457b9d);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px 15px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        font-family: 'Poppins', sans-serif;
        font-size: 18px;
        font-weight: 600;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
    }

    .sidebar-header i {
        font-size: 22px;
        margin-right: 10px;
    }

    /* Menu */
    .sidebar-menu {
        padding: 0;
        margin: 0;
        list-style: none;
        flex-grow: 1;
        /* isi ruang agar logout tetap di bawah */
    }

    .sidebar-menu li {
        position: relative;
    }

    .sidebar-menu li a {
        color: #b7c9e8;
        padding: 15px 20px;
        display: flex;
        align-items: center;
        text-decoration: none;
        font-size: 15px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .sidebar-menu li a:hover,
    .sidebar-menu li a.active {
        color: white;
        background: #2a4b7c;
        padding-left: 25px;
        /* animasi geser */
    }

    .sidebar-menu li a i {
        margin-right: 10px;
        width: 20px;
        text-align: center;
    }

    /* Logout */
    .sidebar-logout {
        border-top: 1px solid rgba(255, 255, 255, 0.2);
        padding: 15px 20px;
    }

    .sidebar-logout form button {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        background: transparent;
        border: none;
        color: #ff6b6b;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        text-align: left;
        padding: 10px 0;
        transition: all 0.3s;
    }

    .sidebar-logout form button:hover {
        background: #ff6b6b;
        color: white;
        border-radius: 5px;
        padding-left: 10px;
    }

    .main-content {
        margin-left: 250px;
        transition: all 0.3s;
    }

    .main-content.expanded {
        margin-left: 0;
    }

    @media (max-width: 768px) {
        .sidebar {
            margin-left: -250px;
        }

        .sidebar.collapsed {
            margin-left: 0;
        }

        .main-content {
            margin-left: 0;
        }

        .main-content.expanded {
            margin-left: 250px;
        }
    }
</style>

<!-- Sidebar -->
<div class="sidebar">
    <div>
        <div class="sidebar-header">
            <i class="fas fa-user-tie"></i>
            <h3>Admin</h3>
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.locations') }}" class="{{ request()->routeIs('admin.locations') ? 'active' : '' }}">
                    <i class="fas fa-map-marker-alt"></i> Kelola Lokasi
                </a>
            </li>
            <li>
                <a href="{{ route('admin.pengingat-sewa.index') }}" class="{{ request()->routeIs('admin.pengingat-sewa.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-times"></i> Pengingat Masa Sewa
                </a>
            </li>
            <li>
                <a href="{{ route('admin.fiber-optic.index') }}" class="{{ request()->routeIs('admin.fiber-optic.*') ? 'active' : '' }}">
                    <i class="fas fa-network-wired"></i> Data Provider
                </a>
            </li>
            <li>
                <a href="{{ route('admin.tiang-fo.index') }}" class="{{ request()->routeIs('admin.tiang-fo.index') ? 'active' : '' }}">
                    <i class="fas fa-broadcast-tower"></i> Data Tiang FO
                </a>
            </li>
            <li>
                <a href="{{ route('admin.tiang-fo.map') }}" class="{{ request()->routeIs('admin.tiang-fo.map') ? 'active' : '' }}">
                    <i class="fas fa-map-marked-alt"></i> Map Fiber Optik (FO)
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.index') }}" class="{{ request()->routeIs('admin.index') || request()->routeIs('admin.create') || request()->routeIs('admin.edit') ? 'active' : '' }}">
                    <i class="fas fa-user-cog"></i>
                    <span>Manajemen Akun</span>
                </a>
            </li>

        </ul>
    </div>

    <!-- Logout -->
    <div class="sidebar-logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>
</div>
