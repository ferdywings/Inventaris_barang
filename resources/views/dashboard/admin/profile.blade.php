@extends('dashboard.admin-layout')

@section('title', 'Profile Admin')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h4 class="mb-1 fw-semibold text-dark">Profile Admin</h4>
        <p class="text-muted mb-0">Kelola informasi akun dan preferensi admin.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Profile Information -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Informasi Akun</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Nama Lengkap:</div>
                    <div class="col-sm-8 fw-semibold">{{ $user->name }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Email:</div>
                    <div class="col-sm-8">
                        <a href="mailto:{{ $user->email }}" class="text-decoration-none">
                            {{ $user->email }}
                        </a>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Role:</div>
                    <div class="col-sm-8">
                        <span class="badge bg-danger fs-6">Admin</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Bergabung:</div>
                    <div class="col-sm-8">{{ $user->created_at->format('d M Y H:i') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Terakhir Login:</div>
                    <div class="col-sm-8">{{ $user->updated_at->format('d M Y H:i') }}</div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i>Edit Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Statistics -->
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Statistik Admin</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 border rounded">
                            <div class="me-3">
                                <i class="fas fa-users fa-2x text-primary"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ \App\Models\User::where('role', 'staff')->count() }} Staff</div>
                                <div class="text-muted small">Total pengguna staff</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 border rounded">
                            <div class="me-3">
                                <i class="fas fa-boxes fa-2x text-success"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ \App\Models\Barang::count() }} Barang</div>
                                <div class="text-muted small">Total barang dalam sistem</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 border rounded">
                            <div class="me-3">
                                <i class="fas fa-exchange-alt fa-2x text-info"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ \App\Models\TransaksiBarang::count() }} Transaksi</div>
                                <div class="text-muted small">Total transaksi barang</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 border rounded">
                            <div class="me-3">
                                <i class="fas fa-clipboard-list fa-2x text-warning"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ \App\Models\PermintaanBarang::count() }} Permintaan</div>
                                <div class="text-muted small">Total permintaan barang</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & System Info -->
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
                </div>
            </div>
        </div>

        <!-- System Information -->
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Informasi Sistem</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="text-muted small">Versi Laravel:</div>
                    <div class="fw-semibold">{{ app()->version() }}</div>
                </div>
                <div class="mb-3">
                    <div class="text-muted small">PHP Version:</div>
                    <div class="fw-semibold">{{ PHP_VERSION }}</div>
                </div>
                <div class="mb-3">
                    <div class="text-muted small">Server Time:</div>
                    <div class="fw-semibold">{{ now()->format('d M Y H:i:s') }}</div>
                </div>
                <div class="mb-3">
                    <div class="text-muted small">Environment:</div>
                    <div class="fw-semibold">
                        <span class="badge bg-{{ app()->environment('production') ? 'success' : 'warning' }}">
                            {{ app()->environment() }}
                        </span>
                    </div>
                </div>
                <div>
                    <div class="text-muted small">Database:</div>
                    <div class="fw-semibold">Connected</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Aktivitas Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Login ke sistem</h6>
                            <p class="timeline-text">Anda berhasil login sebagai admin</p>
                            <span class="timeline-time">{{ now()->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Akses dashboard</h6>
                            <p class="timeline-text">Mengakses halaman dashboard admin</p>
                            <span class="timeline-time">{{ now()->subMinutes(5)->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-info"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Mengakses profile</h6>
                            <p class="timeline-text">Melihat halaman profile admin</p>
                            <span class="timeline-time">{{ now()->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -30px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 3px solid #fff;
    box-shadow: 0 0 0 3px #e5e7eb;
}

.timeline-content {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 3px solid #3b82f6;
}

.timeline-title {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 5px;
    color: #1f2937;
}

.timeline-text {
    font-size: 13px;
    color: #6b7280;
    margin-bottom: 5px;
}

.timeline-time {
    font-size: 12px;
    color: #9ca3af;
}
</style>
@endsection
