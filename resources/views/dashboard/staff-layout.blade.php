<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Staff Dashboard') - {{ config('app.name') }}</title>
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
            color: #10b981;
            background: #ecfdf5;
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
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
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

        .staff-badge {
            background: #10b981;
            color: white;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .btn-primary {
            background: #10b981;
            border-color: #10b981;
            font-weight: 500;
        }

        .btn-primary:hover {
            background: #059669;
            border-color: #059669;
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
            <!-- Staff Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar d-flex flex-column">
                    <div class="sidebar-header">
                        <h5 class="mb-0 fw-semibold text-dark">
                            Tawa Dentistry
                        </h5>
                        <small class="text-muted">Staff Panel</small>
                    </div>

                    <nav class="flex-grow-1 px-3 py-4">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                    <i class="fas fa-home nav-icon"></i>
                                    Dashboard
                                </a>
                            </li>

                            <!-- Manajemen Section -->
                            <div class="nav-section">
                                <div class="nav-section-title">Manajemen</div>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('data-barang.index') }}">
                                        <i class="fas fa-box nav-icon"></i>
                                        Data Barang
                                    </a>
                                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}" href="{{ route('supplier.index') }}">
                        <i class="fas fa-truck nav-icon"></i>
                        Data Supplier
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('permintaan.*') ? 'active' : '' }}" href="{{ route('permintaan.index') }}">
                        <i class="fas fa-clipboard-list nav-icon"></i>
                        Permintaan Barang
                    </a>
                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="transaksiDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-exchange-alt nav-icon"></i>
                                        Transaksi Barang
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="transaksiDropdown">
                                        <li>
                                            <a class="dropdown-item {{ request()->routeIs('transaksi.barang-masuk*') ? 'active' : '' }}" href="{{ route('transaksi.barang-masuk') }}">
                                                <i class="fas fa-arrow-down me-2"></i>
                                                Barang Masuk
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item {{ request()->routeIs('transaksi.barang-keluar*') ? 'active' : '' }}" href="{{ route('transaksi.barang-keluar') }}">
                                                <i class="fas fa-arrow-up me-2"></i>
                                                Barang Keluar
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item {{ request()->routeIs('transaksi.riwayat*') ? 'active' : '' }}" href="{{ route('transaksi.riwayat') }}">
                                                <i class="fas fa-history me-2"></i>
                                                Riwayat Transaksi
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                                        <i class="fas fa-chart-line nav-icon"></i>
                                        Laporan
                                    </a>
                                </li>
                            </div>

                            <!-- Pengaturan Section -->
                            <div class="nav-section">
                                <div class="nav-section-title">Pengaturan</div>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.index') }}">
                                        <i class="fas fa-user-circle nav-icon"></i>
                                        Profile
                                    </a>
                            </div>
                        </ul>
                    </nav>

                    <div class="sidebar-footer">
                        <div class="d-flex align-items-center mb-3">
                            <div class="user-avatar me-3">
                                <i class="fas fa-user-tie text-success"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold text-dark">{{ auth()->user()->name }}</div>
                                <div class="staff-badge">Staff</div>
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
                            <span class="navbar-brand mb-0">@yield('title', 'Staff Dashboard')</span>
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
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

    @yield('scripts')
</body>
</html>
