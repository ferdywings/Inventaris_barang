@extends('dashboard.admin-layout')

@section('title', 'Laporan Barang Keluar')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-end flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-semibold text-dark">Laporan Barang Keluar</h4>
            <p class="text-muted mb-0">Filter berdasarkan rentang tanggal dan lihat ringkasan serta detail transaksi barang keluar.</p>
        </div>
        <form method="GET" action="{{ route('admin.laporan.barang-keluar') }}" class="d-flex gap-2 align-items-end">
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
    <div class="col-md-4">
        <div class="card stat-card" style="background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Total Transaksi</div>
                <div class="stat-number">{{ number_format($stats['total_transaksi']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card" style="background: linear-gradient(135deg, #06b6d4 0%, #0e7490 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Total Jumlah Keluar</div>
                <div class="stat-number">{{ number_format($stats['total_jumlah']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Permintaan Terkait</div>
                <div class="stat-number">{{ number_format($stats['jumlah_permintaan']) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Daftar Transaksi Barang Keluar</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Tujuan</th>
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
                                <td><span class="badge bg-danger">{{ $t->jumlah }} {{ $t->barang->satuan }}</span></td>
                                <td>{{ $t->tujuan_penggunaan ?? ($t->permintaanBarang->tujuan_penggunaan ?? '-') }}</td>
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
                <h6 class="card-title mb-0 fw-semibold">Top 10 Barang Keluar</h6>
            </div>
            <div class="card-body">
                @forelse ($topBarang as $item)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-semibold">{{ $item['barang']->nama_barang }}</div>
                            <div class="small text-muted">Kode: {{ $item['barang']->kode_barang }}</div>
                        </div>
                        <div class="text-end">
                            <div class="badge bg-danger">{{ $item['total_jumlah'] }} {{ $item['barang']->satuan }}</div>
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
                    <a href="{{ route('admin.laporan.barang-keluar.export.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-2"></i>Export Excel
                    </a>
                    <a href="{{ route('admin.laporan.barang-keluar.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf me-2"></i>Export PDF
                    </a>
                </div>
                <small class="text-muted d-block mt-2">Export berdasarkan filter yang sedang aktif.</small>
            </div>
        </div>
    </div>
</div>
@endsection


