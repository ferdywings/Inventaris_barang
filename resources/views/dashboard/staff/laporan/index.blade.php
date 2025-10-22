@extends('dashboard.staff-layout')

@section('title', 'Laporan Transaksi')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-semibold text-dark">Laporan Transaksi Barang</h4>
                <p class="text-muted mb-0">Laporan mingguan transaksi barang masuk dan keluar.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('laporan.summary', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-outline-info">
                    <i class="fas fa-chart-bar me-2"></i>
                    Ringkasan
                </a>
                <div class="btn-group">
                    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-download me-2"></i>
                        Export
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="{{ route('laporan.export.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}">
                                <i class="fas fa-file-excel me-2 text-success"></i>
                                Export Excel
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('laporan.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}">
                                <i class="fas fa-file-pdf me-2 text-danger"></i>
                                Export PDF
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('laporan.index') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-2"></i>
                            Filter Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $stats['total_transaksi'] }}</h4>
                        <p class="mb-0">Total Transaksi</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-exchange-alt fa-2x"></i>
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
                        <h4 class="mb-0">{{ $stats['total_masuk'] }}</h4>
                        <p class="mb-0">Barang Masuk</p>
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
                        <h4 class="mb-0">{{ $stats['total_keluar'] }}</h4>
                        <p class="mb-0">Barang Keluar</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-arrow-up fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $stats['permintaan_approved'] }}</h4>
                        <p class="mb-0">Permintaan Disetujui</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Value Statistics -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Nilai Transaksi</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="text-center">
                            <h4 class="text-success mb-1">Rp {{ number_format($stats['total_nilai_masuk'], 0, ',', '.') }}</h4>
                            <p class="text-muted mb-0">Total Nilai Masuk</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <h4 class="text-danger mb-1">Rp {{ number_format($stats['total_nilai_keluar'], 0, ',', '.') }}</h4>
                            <p class="text-muted mb-0">Total Nilai Keluar</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Status Permintaan</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="text-center">
                            <h4 class="text-success mb-1">{{ $stats['permintaan_approved'] }}</h4>
                            <p class="text-muted mb-0">Disetujui</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <h4 class="text-danger mb-1">{{ $stats['permintaan_rejected'] }}</h4>
                            <p class="text-muted mb-0">Ditolak</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Top Barang -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Top 10 Barang Terbanyak Ditransaksikan</h5>
            </div>
            <div class="card-body">
                @if($topBarang->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Jumlah Transaksi</th>
                                    <th>Total Jumlah</th>
                                    <th>Stok Saat Ini</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topBarang as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">{{ $item['barang']->nama_barang }}</div>
                                            <small class="text-muted">{{ $item['barang']->kode_barang }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $item['barang']->kategori }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $item['count'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $item['total_jumlah'] }} {{ $item['barang']->satuan }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $item['barang']->stok_sekarang < 20 ? 'warning' : 'success' }}">
                                            {{ $item['barang']->stok_sekarang }} {{ $item['barang']->satuan }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info text-center mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Tidak ada data transaksi untuk periode ini.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Transaction Details -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Detail Transaksi</h5>
            </div>
            <div class="card-body">
                @if($transaksis->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kode</th>
                                    <th>Jenis</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    <th>Supplier</th>
                                    <th>Petugas</th>
                                    <th>Status</th>
                                    <th>Permintaan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaksis as $transaksi)
                                <tr>
                                    <td>{{ $transaksi->tanggal_transaksi_formatted }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark">{{ $transaksi->kode_transaksi }}</span>
                                    </td>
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
                                        @if($transaksi->supplier)
                                            <span class="text-primary">{{ $transaksi->supplier->nama_supplier }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $transaksi->user->name }}</td>
                                    <td>
                                        @if($transaksi->status == 'Approved')
                                            <span class="badge bg-success">{{ $transaksi->status }}</span>
                                        @elseif($transaksi->status == 'Pending')
                                            <span class="badge bg-warning">{{ $transaksi->status }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ $transaksi->status }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($transaksi->permintaanBarang)
                                            <span class="badge bg-info">{{ $transaksi->permintaanBarang->kode_permintaan }}</span>
                                        @else
                                            <span class="text-muted">Manual</span>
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
                        Tidak ada transaksi untuk periode yang dipilih.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set default date range to current week
    const today = new Date();
    const startOfWeek = new Date(today.setDate(today.getDate() - today.getDay()));
    const endOfWeek = new Date(today.setDate(today.getDate() - today.getDay() + 6));

    // Format dates for input
    const formatDate = (date) => {
        return date.toISOString().split('T')[0];
    };

    // Set default values if not already set
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');

    if (!startDateInput.value) {
        startDateInput.value = formatDate(startOfWeek);
    }
    if (!endDateInput.value) {
        endDateInput.value = formatDate(endOfWeek);
    }
});
</script>
@endsection
