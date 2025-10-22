@extends('dashboard.admin-layout')

@section('title', 'Monitoring Stok')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-end flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-semibold text-dark">Monitoring Stok</h4>
            <p class="text-muted mb-0">Pantau kondisi stok barang secara real-time dengan filter dan pencarian.</p>
        </div>
        <form method="GET" action="{{ route('admin.monitoring.stok') }}" class="d-flex gap-2 align-items-end flex-wrap">
            <div>
                <label class="form-label small mb-1">Kategori</label>
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                    <option value="{{ $kat }}" {{ $kategori == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label small mb-1">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="stok_aman" {{ $status == 'stok_aman' ? 'selected' : '' }}>Stok Aman</option>
                    <option value="stok_menipis" {{ $status == 'stok_menipis' ? 'selected' : '' }}>Stok Menipis</option>
                    <option value="stok_habis" {{ $status == 'stok_habis' ? 'selected' : '' }}>Stok Habis</option>
                    <option value="hampir_kadaluarsa" {{ $status == 'hampir_kadaluarsa' ? 'selected' : '' }}>Hampir Kadaluarsa</option>
                    <option value="kadaluarsa" {{ $status == 'kadaluarsa' ? 'selected' : '' }}>Kadaluarsa</option>
                </select>
            </div>
            <div>
                <label class="form-label small mb-1">Pencarian</label>
                <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Nama/Kode barang">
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
    <div class="col-md-2">
        <div class="card stat-card" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Total Barang</div>
                <div class="stat-number">{{ number_format($stats['total_barang']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Stok Aman</div>
                <div class="stat-number">{{ number_format($stats['stok_aman']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Stok Menipis</div>
                <div class="stat-number">{{ number_format($stats['stok_menipis']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card stat-card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Stok Habis</div>
                <div class="stat-number">{{ number_format($stats['stok_habis']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Hampir Kadaluarsa</div>
                <div class="stat-number">{{ number_format($stats['hampir_kadaluarsa']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card stat-card" style="background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Kadaluarsa</div>
                <div class="stat-number">{{ number_format($stats['kadaluarsa']) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-transparent border-0 pb-0">
        <h6 class="card-title mb-0 fw-semibold">Data Stok Barang</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok Sekarang</th>
                        <th>Satuan</th>
                        <th>Status Stok</th>
                        <th>Status Kadaluarsa</th>
                        <th>Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barang as $index => $b)
                    <tr>
                        <td>{{ $barang->firstItem() + $index }}</td>
                        <td><span class="fw-semibold">{{ $b->kode_barang }}</span></td>
                        <td>
                            <div class="fw-semibold">{{ $b->nama_barang }}</div>
                            @if($b->keterangan)
                            <div class="small text-muted">{{ Str::limit($b->keterangan, 50) }}</div>
                            @endif
                        </td>
                        <td><span class="badge bg-secondary">{{ $b->kategori }}</span></td>
                        <td>
                            <span class="fw-semibold">{{ $b->stok_sekarang }}</span>
                            <div class="small text-muted">Awal: {{ $b->stok_awal }}</div>
                        </td>
                        <td>{{ $b->satuan }}</td>
                        <td>
                            @if($b->stok_sekarang == 0)
                                <span class="badge bg-danger">Habis</span>
                            @elseif($b->stok_sekarang <= 20)
                                <span class="badge bg-warning">Menipis</span>
                            @else
                                <span class="badge bg-success">Aman</span>
                            @endif
                        </td>
                        <td>
                            @if($b->status_kadaluarsa == 'Kadaluarsa')
                                <span class="badge bg-danger">Kadaluarsa</span>
                            @elseif($b->status_kadaluarsa == 'Hampir Kadaluarsa')
                                <span class="badge bg-warning">Hampir Kadaluarsa</span>
                            @else
                                <span class="badge bg-success">Aman</span>
                            @endif
                        </td>
                        <td>
                            <div class="small">{{ $b->lokasi_penyimpanan }}</div>
                            @if($b->tanggal_kadaluarsa)
                            <div class="small text-muted">Exp: {{ \Carbon\Carbon::parse($b->tanggal_kadaluarsa)->format('d M Y') }}</div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                            Tidak ada data barang yang sesuai dengan filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($barang->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted small">
                Menampilkan {{ $barang->firstItem() }} - {{ $barang->lastItem() }} dari {{ $barang->total() }} data
            </div>
            <div>
                {{ $barang->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
