@extends('dashboard.staff-layout')

@section('title', 'Dashboard Staff')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-semibold text-dark">Dashboard Staff</h4>
                <p class="text-muted mb-0">Selamat datang, {{ $user->name }}! Kelola inventori dengan mudah.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('data-barang.index') }}" class="btn btn-primary">
                    <i class="fas fa-boxes me-2"></i>
                    Kelola Barang
                </a>
                <a href="{{ route('transaksi.barang-masuk') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>
                    Barang Masuk
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Alerts & Notifications -->
@if(count($dashboardData['alerts']) > 0)
<div class="row mb-4">
    <div class="col-12">
        @foreach($dashboardData['alerts'] as $alert)
        <div class="alert alert-{{ $alert['type'] }} alert-dismissible fade show" role="alert">
            <i class="{{ $alert['icon'] }} me-2"></i>
            <strong>{{ $alert['title'] }}:</strong> {{ $alert['message'] }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endforeach
    </div>
</div>
@endif

<!-- Main Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $dashboardData['statistics']['total_barang'] }}</h4>
                        <p class="mb-0">Total Barang</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-boxes fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $dashboardData['staff_stats']['barang_masuk_minggu_ini'] }}</h4>
                        <p class="mb-0">Barang Masuk Minggu Ini</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-arrow-down fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $dashboardData['staff_stats']['barang_keluar_minggu_ini'] }}</h4>
                        <p class="mb-0">Barang Keluar Minggu Ini</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-arrow-up fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $dashboardData['staff_stats']['my_permintaans_pending'] }}</h4>
                        <p class="mb-0">Permintaan Pending</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stock Summary -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Ringkasan Stok</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-primary mb-1">{{ number_format($dashboardData['staff_stats']['total_stok']) }}</h3>
                            <p class="text-muted mb-0">Total Stok</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-success mb-1">{{ $dashboardData['staff_stats']['stok_aman'] }}</h3>
                            <p class="text-muted mb-0">Stok Aman (≥20)</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-warning mb-1">{{ $dashboardData['staff_stats']['stok_menipis'] }}</h3>
                            <p class="text-muted mb-0">Stok Menipis (<20)</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-danger mb-1">{{ $dashboardData['staff_stats']['stok_habis'] }}</h3>
                            <p class="text-muted mb-0">Stok Habis</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stock Alerts Detail -->
@if($dashboardData['staff_stats']['stok_menipis'] > 0 || $dashboardData['staff_stats']['stok_habis'] > 0)
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="card-title mb-0 fw-semibold">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Peringatan Stok
                </h5>
            </div>
            <div class="card-body">
                @if($dashboardData['staff_stats']['stok_habis'] > 0)
                <div class="alert alert-danger mb-3">
                    <h6 class="alert-heading">
                        <i class="fas fa-times-circle me-2"></i>
                        Stok Habis ({{ $dashboardData['staff_stats']['stok_habis'] }} barang)
                    </h6>
                    <p class="mb-0">Segera lakukan restock untuk barang dengan stok habis.</p>
                </div>
                @endif

                @if($dashboardData['staff_stats']['stok_menipis'] > 0)
                <div class="alert alert-warning mb-3">
                    <h6 class="alert-heading">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Stok Menipis ({{ $dashboardData['staff_stats']['stok_menipis'] }} barang)
                    </h6>
                    <p class="mb-0">Perhatikan barang dengan stok kurang dari 20 unit.</p>
                </div>
                @endif

                <div class="d-flex gap-2">
                    <a href="{{ route('data-barang.index') }}?status_stok=menipis" class="btn btn-warning btn-sm">
                        <i class="fas fa-eye me-2"></i>
                        Lihat Stok Menipis
                    </a>
                    <a href="{{ route('data-barang.index') }}?status_stok=habis" class="btn btn-danger btn-sm">
                        <i class="fas fa-eye me-2"></i>
                        Lihat Stok Habis
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Expiry Alerts -->
@if($dashboardData['staff_stats']['kadaluarsa'] > 0 || $dashboardData['staff_stats']['hampir_kadaluarsa'] > 0)
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="card-title mb-0 fw-semibold">
                    <i class="fas fa-calendar-times me-2"></i>
                    Peringatan Kadaluarsa
                </h5>
            </div>
            <div class="card-body">
                @if($dashboardData['staff_stats']['kadaluarsa'] > 0)
                <div class="alert alert-danger mb-3">
                    <h6 class="alert-heading">
                        <i class="fas fa-calendar-times me-2"></i>
                        Barang Kadaluarsa ({{ $dashboardData['staff_stats']['kadaluarsa'] }} barang)
                    </h6>
                    <p class="mb-0">Segera keluarkan barang yang sudah kadaluarsa dari inventori.</p>
                </div>
                @endif

                @if($dashboardData['staff_stats']['hampir_kadaluarsa'] > 0)
                <div class="alert alert-warning mb-3">
                    <h6 class="alert-heading">
                        <i class="fas fa-calendar-check me-2"></i>
                        Barang Hampir Kadaluarsa ({{ $dashboardData['staff_stats']['hampir_kadaluarsa'] }} barang)
                    </h6>
                    <p class="mb-0">Perhatikan barang yang akan kadaluarsa dalam 30 hari ke depan.</p>
                </div>
                @endif

                <div class="d-flex gap-2">
                    <a href="{{ route('data-barang.index') }}?tab=kadaluarsa" class="btn btn-danger btn-sm">
                        <i class="fas fa-eye me-2"></i>
                        Lihat Barang Kadaluarsa
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Main Content Row -->
<div class="row">
    <!-- Recent Transactions -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-semibold">Transaksi Terbaru</h5>
                    <a href="{{ route('transaksi.riwayat') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-eye me-2"></i>
                        Lihat Semua
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($dashboardData['recent_activities']['transaksis']->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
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
                                @foreach($dashboardData['recent_activities']['transaksis'] as $transaksi)
                                <tr>
                                    <td>{{ $transaksi->tanggal_transaksi_formatted }}</td>
                                    <td>
                                        @if($transaksi->jenis_transaksi == 'Barang Masuk')
                                            <span class="badge bg-success">{{ $transaksi->jenis_transaksi }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ $transaksi->jenis_transaksi }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">{{ $transaksi->barang->nama_barang }}</div>
                                            <small class="text-muted">{{ $transaksi->barang->kode_barang }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($transaksi->jenis_transaksi == 'Barang Masuk')
                                            <span class="badge bg-success">+{{ $transaksi->jumlah }}</span>
                                        @else
                                            <span class="badge bg-danger">-{{ $transaksi->jumlah }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($transaksi->status == 'Approved')
                                            <span class="badge bg-success">{{ $transaksi->status }}</span>
                                        @else
                                            <span class="badge bg-warning">{{ $transaksi->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info text-center mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Belum ada aktivitas transaksi.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar Widgets -->
    <div class="col-md-4">
        <!-- My Requests -->
        <div class="card mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-semibold">Permintaan Saya</h5>
                    <a href="{{ route('permintaan.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-plus me-2"></i>
                        Buat Permintaan
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($dashboardData['my_requests']->count() > 0)
                    @foreach($dashboardData['my_requests'] as $permintaan)
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            @if($permintaan->status == 'Approved')
                                <div class="bg-success rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fas fa-check text-white"></i>
                                </div>
                            @elseif($permintaan->status == 'Rejected')
                                <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fas fa-times text-white"></i>
                                </div>
                            @else
                                <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fas fa-clock text-white"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">{{ $permintaan->barang->nama_barang }}</h6>
                            <p class="text-muted mb-0 small">{{ $permintaan->tanggal_permintaan_formatted }}</p>
                            <small class="text-muted">Jumlah: {{ $permintaan->jumlah }} {{ $permintaan->barang->satuan }}</small>
                        </div>
                        <div class="flex-shrink-0">
                            <span class="badge bg-{{ $permintaan->status == 'Approved' ? 'success' : ($permintaan->status == 'Rejected' ? 'danger' : 'warning') }}">
                                {{ $permintaan->status }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="alert alert-info text-center mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Belum ada permintaan barang.
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('transaksi.create-barang-masuk') }}" class="btn btn-success">
                        <i class="fas fa-arrow-down me-2"></i>
                        Barang Masuk
                    </a>
                    <a href="{{ route('transaksi.create-barang-keluar') }}" class="btn btn-danger">
                        <i class="fas fa-arrow-up me-2"></i>
                        Barang Keluar
                    </a>
                    <a href="{{ route('permintaan.create') }}" class="btn btn-primary">
                        <i class="fas fa-clipboard-list me-2"></i>
                        Buat Permintaan
                    </a>
                    <a href="{{ route('laporan.index') }}" class="btn btn-info">
                        <i class="fas fa-chart-line me-2"></i>
                        Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
