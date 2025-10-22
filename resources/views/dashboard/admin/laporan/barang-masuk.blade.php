@extends('dashboard.admin-layout')

@section('title', 'Laporan Barang Masuk')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-end flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-semibold text-dark">Laporan Barang Masuk</h4>
            <p class="text-muted mb-0">Filter berdasarkan rentang tanggal dan lihat ringkasan serta detail transaksi barang masuk.</p>
        </div>
        <form method="GET" action="{{ route('admin.laporan.barang-masuk') }}" class="d-flex gap-2 align-items-end">
            <div>
                <label class="form-label small mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div>
                <label class="form-label small mb-1">Tanggal Selesai</label>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <div class="mb-1">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter me-2"></i>Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Total Transaksi</div>
                <div class="stat-number">{{ number_format($stats['total_transaksi']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #06b6d4 0%, #0e7490 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Total Jumlah Masuk</div>
                <div class="stat-number">{{ number_format($stats['total_jumlah']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Total Nilai</div>
                <div class="stat-number">Rp {{ number_format($stats['total_nilai'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Jumlah Supplier</div>
                <div class="stat-number">{{ number_format($stats['jumlah_supplier']) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Daftar Transaksi Barang Masuk</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Supplier</th>
                                <th>Petugas</th>
                                <th>Total</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transaksis as $t)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($t->tanggal_transaksi)->format('d M Y') }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $t->barang->nama_barang }}</div>
                                    <div class="small text-muted">{{ $t->barang->kode_barang }}</div>
                                </td>
                                <td><span class="badge bg-primary">{{ $t->jumlah }} {{ $t->barang->satuan }}</span></td>
                                <td>{{ $t->supplier->nama_supplier ?? '-' }}</td>
                                <td>{{ $t->user->name ?? '-' }}</td>
                                <td>Rp {{ number_format($t->total_harga ?? 0, 0, ',', '.') }}</td>
                                <td>{{ $t->keterangan ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Tidak ada transaksi pada rentang tanggal ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Top 10 Barang Masuk</h6>
            </div>
            <div class="card-body">
                @forelse ($topBarang as $item)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-semibold">{{ $item['barang']->nama_barang }}</div>
                            <div class="small text-muted">Kode: {{ $item['barang']->kode_barang }}</div>
                        </div>
                        <div class="text-end">
                            <div class="badge bg-success">{{ $item['total_jumlah'] }} {{ $item['barang']->satuan }}</div>
                            <div class="small text-muted">{{ $item['transaksi'] }} trx</div>
                        </div>
                    </div>
                @empty
                    <div class="text-muted">Belum ada data.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Ekspor</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.laporan.barang-masuk.export.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-2"></i>Export Excel
                    </a>
                    <a href="{{ route('admin.laporan.barang-masuk.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf me-2"></i>Export PDF
                    </a>
                </div>
                <small class="text-muted d-block mt-2">Export berdasarkan filter yang sedang aktif.</small>
            </div>
        </div>
    </div>
</div>
@endsection


