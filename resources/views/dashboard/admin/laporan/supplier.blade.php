@extends('dashboard.admin-layout')

@section('title', 'Laporan Data Supplier')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-end flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-semibold text-dark">Laporan Data Supplier</h4>
            <p class="text-muted mb-0">Rekap transaksi barang masuk per supplier pada rentang tanggal.</p>
        </div>
        <form method="GET" action="{{ route('admin.laporan.supplier') }}" class="d-flex gap-2 align-items-end flex-wrap">
            <div>
                <label class="form-label small mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div>
                <label class="form-label small mb-1">Tanggal Selesai</label>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <div>
                <label class="form-label small mb-1">Staff</label>
                <select name="staff_id" class="form-select">
                    <option value="">Semua Staff</option>
                    @foreach ($staffUsers as $s)
                        <option value="{{ $s->id }}" {{ (string)$selectedStaffId === (string)$s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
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
        <div class="card stat-card" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Jumlah Supplier</div>
                <div class="stat-number">{{ number_format($stats['jumlah_supplier']) }}</div>
            </div>
        </div>
    </div>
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
</div>

<div class="card">
    <div class="card-header bg-transparent border-0 pb-0">
        <h5 class="card-title mb-0 fw-semibold">Rekap per Supplier</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Supplier</th>
                        <th>Transaksi</th>
                        <th>Jumlah Masuk</th>
                        <th>Total Nilai</th>
                        <th>Barang Unik</th>
                        <th>Staff Terlibat</th>
                        <th>Terakhir Transaksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bySupplier as $data)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $data['supplier']->nama_supplier ?? '-' }}</div>
                            <div class="small text-muted">{{ $data['supplier']->kontak ?? '' }}</div>
                        </td>
                        <td>{{ number_format($data['total_transaksi']) }}</td>
                        <td><span class="badge bg-primary">{{ number_format($data['total_jumlah']) }}</span></td>
                        <td>Rp {{ number_format($data['total_nilai'] ?? 0, 0, ',', '.') }}</td>
                        <td>{{ number_format($data['barang_unik']) }}</td>
                        <td>{{ number_format($data['petugas_terlibat']) }}</td>
                        <td>{{ $data['terakhir_transaksi'] ? \Carbon\Carbon::parse($data['terakhir_transaksi'])->format('d M Y') : '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Tidak ada data pada rentang tanggal ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header bg-transparent border-0 pb-0">
        <h5 class="card-title mb-0 fw-semibold">Aktivitas Staff pada Supplier</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Staff</th>
                        <th>Total Transaksi</th>
                        <th>Total Jumlah Masuk</th>
                        <th>Supplier Terlibat</th>
                        <th>Terakhir Transaksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($byStaff as $s)
                    <tr>
                        <td>{{ $s['user']->name ?? '-' }}</td>
                        <td>{{ number_format($s['total_transaksi']) }}</td>
                        <td><span class="badge bg-success">{{ number_format($s['total_jumlah']) }}</span></td>
                        <td>{{ number_format($s['supplier_terlibat']) }}</td>
                        <td>{{ $s['terakhir_transaksi'] ? \Carbon\Carbon::parse($s['terakhir_transaksi'])->format('d M Y') : '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada aktivitas staff.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection


