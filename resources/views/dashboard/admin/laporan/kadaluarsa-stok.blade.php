@extends('dashboard.admin-layout')

@section('title', 'Laporan Kadaluarsa & Stok Menipis')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-end flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-semibold text-dark">Laporan Kadaluarsa & Stok Menipis</h4>
            <p class="text-muted mb-0">Monitor barang yang hampir/sudah kadaluarsa dan stok yang menipis.</p>
        </div>
        <form method="GET" action="{{ route('admin.laporan.kadaluarsa-stok') }}" class="d-flex gap-2 align-items-end flex-wrap">
            <div>
                <label class="form-label small mb-1">Minimal Stok</label>
                <input type="number" name="minimal_stok" class="form-control" value="{{ $minimalStok }}" min="0">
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
        <div class="card stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Hampir Kadaluarsa</div>
                <div class="stat-number">{{ number_format($stats['hampir_kadaluarsa']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Sudah Kadaluarsa</div>
                <div class="stat-number">{{ number_format($stats['sudah_kadaluarsa']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Stok Menipis</div>
                <div class="stat-number">{{ number_format($stats['stok_menipis']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Total Barang</div>
                <div class="stat-number">{{ number_format($stats['total_barang']) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Hampir Kadaluarsa -->
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold text-warning">
                    <i class="fas fa-clock me-2"></i>Hampir Kadaluarsa (≤30 hari)
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="max-height: 400px;">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($barangHampirKadaluarsa as $b)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $b->nama_barang }}</div>
                                    <div class="small text-muted">{{ $b->kode_barang }}</div>
                                </td>
                                <td><span class="badge bg-warning">{{ $b->stok_sekarang }} {{ $b->satuan }}</span></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">Tidak ada barang hampir kadaluarsa.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Sudah Kadaluarsa -->
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold text-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>Sudah Kadaluarsa
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="max-height: 400px;">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($barangKadaluarsa as $b)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $b->nama_barang }}</div>
                                    <div class="small text-muted">{{ $b->kode_barang }}</div>
                                </td>
                                <td><span class="badge bg-danger">{{ $b->stok_sekarang }} {{ $b->satuan }}</span></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">Tidak ada barang kadaluarsa.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Stok Menipis -->
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold text-danger">
                    <i class="fas fa-boxes me-2"></i>Stok Menipis (≤{{ $minimalStok }})
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="max-height: 400px;">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($barangStokMenipis as $b)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $b->nama_barang }}</div>
                                    <div class="small text-muted">{{ $b->kode_barang }}</div>
                                </td>
                                <td><span class="badge bg-danger">{{ $b->stok_sekarang }} {{ $b->satuan }}</span></td>
                                <td>
                                    <span class="badge bg-{{ $b->stok_sekarang == 0 ? 'danger' : 'warning' }}">
                                        {{ $b->stok_sekarang == 0 ? 'Habis' : 'Menipis' }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Tidak ada barang stok menipis.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Ekspor</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.laporan.kadaluarsa-stok.export.excel', ['minimal_stok' => $minimalStok]) }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-2"></i>Export Excel
                    </a>
                    <a href="{{ route('admin.laporan.kadaluarsa-stok.export.pdf', ['minimal_stok' => $minimalStok]) }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf me-2"></i>Export PDF
                    </a>
                </div>
                <small class="text-muted d-block mt-2">Export berdasarkan filter yang sedang aktif.</small>
            </div>
        </div>
    </div>
</div>
@endsection
