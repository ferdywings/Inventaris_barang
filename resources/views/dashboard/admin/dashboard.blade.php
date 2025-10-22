@extends('dashboard.admin-layout')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h4 class="mb-1 fw-semibold text-dark">Dashboard Admin</h4>
        <p class="text-muted mb-0">Selamat datang, {{ auth()->user()->name }}! Kelola sistem inventori dengan mudah.</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-users fa-2x text-white"></i>
                    </div>
                    <div>
                        <div class="text-white-50 small">Total Staff</div>
                        <div class="stat-number">{{ \App\Models\User::where('role', 'staff')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-boxes fa-2x text-white"></i>
                    </div>
                    <div>
                        <div class="text-white-50 small">Total Barang</div>
                        <div class="stat-number">{{ \App\Models\Barang::count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-exchange-alt fa-2x text-white"></i>
                    </div>
                    <div>
                        <div class="text-white-50 small">Total Transaksi</div>
                        <div class="stat-number">{{ \App\Models\TransaksiBarang::count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-clipboard-list fa-2x text-white"></i>
                    </div>
                    <div>
                        <div class="text-white-50 small">Total Permintaan</div>
                        <div class="stat-number">{{ \App\Models\PermintaanBarang::count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alert Cards -->
<div class="row g-3 mb-4">
    <!-- Stok Menipis Alert -->
    @php
        $stokMenipis = \App\Models\Barang::where('stok_sekarang', '<=', 20)->where('stok_sekarang', '>', 0)->count();
        $stokHabis = \App\Models\Barang::where('stok_sekarang', 0)->count();
        $hampirKadaluarsa = \App\Models\Barang::where('status_kadaluarsa', 'Hampir Kadaluarsa')->count();
        $kadaluarsa = \App\Models\Barang::where('status_kadaluarsa', 'Kadaluarsa')->count();
    @endphp

    @if($stokMenipis > 0 || $stokHabis > 0 || $hampirKadaluarsa > 0 || $kadaluarsa > 0)
    <div class="col-12">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="card-title mb-0 fw-semibold">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Peringatan Stok & Kadaluarsa
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @if($stokMenipis > 0)
                    <div class="col-md-3">
                        <div class="alert alert-warning mb-0">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <div>
                                    <div class="fw-semibold">{{ $stokMenipis }} Barang</div>
                                    <div class="small">Stok Menipis</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($stokHabis > 0)
                    <div class="col-md-3">
                        <div class="alert alert-danger mb-0">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-times-circle me-2"></i>
                                <div>
                                    <div class="fw-semibold">{{ $stokHabis }} Barang</div>
                                    <div class="small">Stok Habis</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($hampirKadaluarsa > 0)
                    <div class="col-md-3">
                        <div class="alert alert-warning mb-0">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar-check me-2"></i>
                                <div>
                                    <div class="fw-semibold">{{ $hampirKadaluarsa }} Barang</div>
                                    <div class="small">Hampir Kadaluarsa</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($kadaluarsa > 0)
                    <div class="col-md-3">
                        <div class="alert alert-danger mb-0">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar-times me-2"></i>
                                <div>
                                    <div class="fw-semibold">{{ $kadaluarsa }} Barang</div>
                                    <div class="small">Sudah Kadaluarsa</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="mt-3">
                    <a href="{{ route('admin.monitoring.stok') }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-eye me-2"></i>Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Main Content Row -->
<div class="row g-4">
    <!-- Recent Transactions -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-semibold">Transaksi Terbaru</h5>
                    <a href="{{ route('admin.laporan.barang-masuk') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-eye me-2"></i>Lihat Semua
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $recentTransactions = \App\Models\TransaksiBarang::with('barang')
                                    ->orderBy('created_at', 'desc')
                                    ->take(5)
                                    ->get();
                            @endphp
                            @forelse($recentTransactions as $transaksi)
                            <tr>
                                <td>{{ $transaksi->created_at->format('d M Y') }}</td>
                                <td>
                                    @if($transaksi->jenis_transaksi == 'masuk')
                                        <span class="badge bg-success">Masuk</span>
                                    @else
                                        <span class="badge bg-warning">Keluar</span>
                                    @endif
                                </td>
                                <td>{{ $transaksi->barang->nama_barang }}</td>
                                <td>{{ $transaksi->jumlah }} {{ $transaksi->barang->satuan }}</td>
                                <td>
                                    <span class="badge bg-primary">Selesai</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Tidak ada transaksi terbaru.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Recent Requests -->
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.manajemen.pengguna') }}" class="btn btn-outline-primary">
                        <i class="fas fa-users me-2"></i>Kelola Pengguna
                    </a>
                    <a href="{{ route('admin.monitoring.stok') }}" class="btn btn-outline-warning">
                        <i class="fas fa-chart-line me-2"></i>Monitoring Stok
                    </a>
                    <a href="{{ route('admin.laporan.barang-masuk') }}" class="btn btn-outline-info">
                        <i class="fas fa-file-alt me-2"></i>Laporan Barang Masuk
                    </a>
                    <a href="{{ route('admin.laporan.barang-keluar') }}" class="btn btn-outline-success">
                        <i class="fas fa-file-alt me-2"></i>Laporan Barang Keluar
                    </a>
                    <a href="{{ route('admin.laporan.permintaan') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-clipboard-list me-2"></i>Laporan Permintaan
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Requests -->
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-semibold">Permintaan Terbaru</h5>
                    <a href="{{ route('admin.permintaan.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-eye me-2"></i>Lihat
                    </a>
                </div>
            </div>
            <div class="card-body">
                @php
                    $recentRequests = \App\Models\PermintaanBarang::with('user')
                        ->orderBy('created_at', 'desc')
                        ->take(3)
                        ->get();
                @endphp
                @forelse($recentRequests as $request)
                <div class="d-flex align-items-center mb-3">
                    <div class="me-3">
                        @if($request->status == 'pending')
                            <i class="fas fa-clock text-warning fa-lg"></i>
                        @elseif($request->status == 'approved')
                            <i class="fas fa-check-circle text-success fa-lg"></i>
                        @elseif($request->status == 'rejected')
                            <i class="fas fa-times-circle text-danger fa-lg"></i>
                        @else
                            <i class="fas fa-hourglass-half text-info fa-lg"></i>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $request->user->name }}</div>
                        <div class="small text-muted">{{ $request->created_at->format('d M Y') }}</div>
                    </div>
                    <div>
                        <span class="badge bg-{{ $request->status == 'pending' ? 'warning' : ($request->status == 'approved' ? 'success' : 'danger') }}">
                            {{ ucfirst($request->status) }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted">
                    <i class="fas fa-clipboard-list fa-2x mb-2 d-block"></i>
                    Tidak ada permintaan terbaru.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- System Information -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Informasi Sistem</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <i class="fas fa-server fa-2x text-primary mb-2"></i>
                            <div class="fw-semibold">Laravel {{ app()->version() }}</div>
                            <div class="small text-muted">Framework Version</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <i class="fas fa-code fa-2x text-success mb-2"></i>
                            <div class="fw-semibold">PHP {{ PHP_VERSION }}</div>
                            <div class="small text-muted">PHP Version</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <i class="fas fa-clock fa-2x text-info mb-2"></i>
                            <div class="fw-semibold">{{ now()->format('H:i') }}</div>
                            <div class="small text-muted">Server Time</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <i class="fas fa-shield-alt fa-2x text-warning mb-2"></i>
                            <div class="fw-semibold">{{ ucfirst(app()->environment()) }}</div>
                            <div class="small text-muted">Environment</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
