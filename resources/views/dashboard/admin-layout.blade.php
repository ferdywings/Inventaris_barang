<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #FEFCF3;
            color: #334155;
        }

        .sidebar {
            min-height: 100vh;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            box-shadow: 0 0 0 1px rgba(0,0,0,0.05);
        }

        .sidebar .nav-link {
            color: #64748b;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 2px 0;
            transition: all 0.2s ease;
            font-weight: 500;
            font-size: 14px;
        }

        .sidebar .nav-link:hover {
            color: #1e293b;
            background: #f1f5f9;
        }

        .sidebar .nav-link.active {
            color: #3b82f6;
            background: #eff6ff;
            font-weight: 600;
        }

        .main-content {
            background-color: #FEFCF3;
            min-height: 100vh;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            background: #ffffff;
        }

        .stat-card {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            border: none;
        }

        .stat-card .card-body {
            padding: 1.5rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
        }

        .navbar-brand {
            font-weight: 600;
            color: #1e293b !important;
            font-size: 1.25rem;
        }

        .admin-badge {
            background: #3b82f6;
            color: white;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .btn-primary {
            background: #3b82f6;
            border-color: #3b82f6;
            font-weight: 500;
        }

        .btn-primary:hover {
            background: #2563eb;
            border-color: #2563eb;
        }

        .nav-section {
            margin-top: 1.5rem;
        }

        .nav-section-title {
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
            padding: 0 0.75rem;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: #374151;
            font-size: 0.875rem;
        }

        .badge {
            font-weight: 500;
            font-size: 0.75rem;
        }

        .sidebar-header {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .sidebar-footer {
            padding: 1.25rem;
            border-top: 1px solid #e2e8f0;
            margin-top: auto;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: #f1f5f9;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            margin-right: 12px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Admin Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar d-flex flex-column">
                    <div class="sidebar-header">
                        <h5 class="mb-0 fw-semibold text-dark">
                            Tawa Dentistry
                        </h5>
                        <small class="text-muted">Admin Panel</small>
                    </div>

                    <!-- Admin Sidebar Navigation -->
                    <nav class="flex-grow-1 px-3 py-4">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                    <i class="fas fa-home nav-icon"></i>
                                    Dashboard
                                </a>
                            </li>

                            <!-- Permintaan Barang -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.permintaan.*') ? 'active' : '' }}" href="{{ route('admin.permintaan.index') }}">
                                    <i class="fas fa-clipboard-check nav-icon"></i>
                                    Permintaan Barang
                                </a>
                            </li>

                            <!-- Laporan & Monitoring -->
                            <div class="nav-section">
                                <div class="nav-section-title">Laporan & Monitoring</div>
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center justify-content-between" data-bs-toggle="collapse" href="#menuLaporanMonitoring" role="button" aria-expanded="false" aria-controls="menuLaporanMonitoring">
                                        <span><i class="fas fa-chart-line nav-icon"></i>Laporan & Monitoring</span>
                                        <i class="fas fa-chevron-down small"></i>
                                    </a>
                                    <div class="collapse ms-4" id="menuLaporanMonitoring">
                                        <ul class="nav flex-column">
                                            <li class="nav-item">
                                                <a class="nav-link {{ request()->routeIs('admin.laporan.barang-masuk') ? 'active' : '' }}" href="{{ route('admin.laporan.barang-masuk') }}">
                                                    <i class="fas fa-arrow-down nav-icon"></i>
                                                    Laporan Barang Masuk
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link {{ request()->routeIs('admin.laporan.barang-keluar') ? 'active' : '' }}" href="{{ route('admin.laporan.barang-keluar') }}">
                                                    <i class="fas fa-arrow-up nav-icon"></i>
                                                    Laporan Barang Keluar
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link {{ request()->routeIs('admin.laporan.permintaan') ? 'active' : '' }}" href="{{ route('admin.laporan.permintaan') }}">
                                                    <i class="fas fa-clipboard-list nav-icon"></i>
                                                    Laporan Permintaan Barang
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link {{ request()->routeIs('admin.laporan.kadaluarsa-stok') ? 'active' : '' }}" href="{{ route('admin.laporan.kadaluarsa-stok') }}">
                                                    <i class="fas fa-exclamation-triangle nav-icon"></i>
                                                    Laporan Kadaluarsa & Stok Menipis
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>

                                <!-- Monitoring Stok -->
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.monitoring.stok') ? 'active' : '' }}" href="{{ route('admin.monitoring.stok') }}">
                                        <i class="fas fa-boxes nav-icon"></i>
                                        Monitoring Stok
                                    </a>
                                </li>
                            </div>

                            <!-- Pengaturan Sistem -->
                            <div class="nav-section">
                                <div class="nav-section-title">Pengaturan Sistem</div>
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center justify-content-between" data-bs-toggle="collapse" href="#menuPengaturan" role="button" aria-expanded="false" aria-controls="menuPengaturan">
                                        <span><i class="fas fa-cog nav-icon"></i>Pengaturan Sistem</span>
                                        <i class="fas fa-chevron-down small"></i>
                                    </a>
                                    <div class="collapse ms-4" id="menuPengaturan">
                                        <ul class="nav flex-column">
                                            <li class="nav-item">
                                                <a class="nav-link {{ request()->routeIs('admin.manajemen.pengguna') ? 'active' : '' }}" href="{{ route('admin.manajemen.pengguna') }}">
                                                    <i class="fas fa-users-cog nav-icon"></i>
                                                    Manajemen Pengguna
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </div>

                            <!-- Profile -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.index') }}">
                                    <i class="fas fa-user-circle nav-icon"></i>
                                    Profile
                                </a>
                            </li>

                        </ul>
                    </nav>

                    <div class="sidebar-footer">
                        <div class="d-flex align-items-center mb-3">
                            <div class="user-avatar me-3">
                                <i class="fas fa-crown text-warning"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold text-dark">{{ auth()->user()->name }}</div>
                                <div class="admin-badge">Admin</div>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary btn-sm w-100" onclick="return confirm('Are you sure you want to logout?')">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content">
                    <!-- Top Navigation -->
                    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
                        <div class="container-fluid px-4">
                            <span class="navbar-brand mb-0">@yield('title', 'Admin Dashboard')</span>
                            <div class="navbar-nav ms-auto">
                                <span class="navbar-text text-muted">
                                    {{ now()->format('M j, Y') }}
                                </span>
                            </div>
                        </div>
                    </nav>

                    <!-- Page Content -->
                    <div class="p-4">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
