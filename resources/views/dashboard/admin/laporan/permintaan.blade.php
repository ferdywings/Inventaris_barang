@extends('dashboard.admin-layout')

@section('title', 'Laporan Permintaan Barang')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-end flex-wrap gap-2">
        <div>
            <h4 class="mb-1 fw-semibold text-dark">Laporan Permintaan Barang</h4>
            <p class="text-muted mb-0">Filter berdasarkan rentang tanggal dan status, lihat ringkasan dan detail permintaan.</p>
        </div>
        <form method="GET" action="{{ route('admin.laporan.permintaan') }}" class="d-flex gap-2 align-items-end flex-wrap">
            <div>
                <label class="form-label small mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div>
                <label class="form-label small mb-1">Tanggal Selesai</label>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <div>
                <label class="form-label small mb-1">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="Pending" {{ $status==='Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Approved" {{ $status==='Approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="Rejected" {{ $status==='Rejected' ? 'selected' : '' }}>Ditolak</option>
                    <option value="Partially_Approved" {{ $status==='Partially_Approved' ? 'selected' : '' }}>Disetujui Sebagian</option>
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
                <div class="text-white-50 small">Total Permintaan</div>
                <div class="stat-number">{{ number_format($stats['total']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Pending</div>
                <div class="stat-number">{{ number_format($stats['pending']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Disetujui</div>
                <div class="stat-number">{{ number_format($stats['approved']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);">
            <div class="card-body">
                <div class="text-white-50 small">Ditolak</div>
                <div class="stat-number">{{ number_format($stats['rejected']) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Daftar Permintaan</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Prioritas</th>
                                <th>Status</th>
                                <th>Staff</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($permintaan as $p)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal_permintaan)->format('d M Y') }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $p->barang->nama_barang }}</div>
                                    <div class="small text-muted">{{ $p->barang->kode_barang }}</div>
                                </td>
                                <td><span class="badge bg-primary">{{ $p->jumlah_diminta }} {{ $p->barang->satuan }}</span></td>
                                <td>
                                    @php
                                        $prioritasColors = ['Urgent'=>'danger','High'=>'warning','Normal'=>'primary','Low'=>'secondary'];
                                    @endphp
                                    <span class="badge bg-{{ $prioritasColors[$p->prioritas] ?? 'secondary' }}">{{ $p->prioritas }}</span>
                                </td>
                                <td>
                                    @php
                                        $statusColors = ['Pending'=>'secondary','Approved'=>'success','Rejected'=>'danger','Partially_Approved'=>'info'];
                                        $statusText = ['Pending'=>'Pending','Approved'=>'Disetujui','Rejected'=>'Ditolak','Partially_Approved'=>'Disetujui Sebagian'];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$p->status] ?? 'secondary' }}">{{ $statusText[$p->status] ?? $p->status }}</span>
                                </td>
                                <td>{{ $p->user->name ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Tidak ada permintaan pada rentang tanggal ini.</td>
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
                <h6 class="card-title mb-0 fw-semibold">Top 10 Barang Diminta</h6>
            </div>
            <div class="card-body">
                @forelse ($topBarang as $item)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-semibold">{{ $item['barang']->nama_barang }}</div>
                            <div class="small text-muted">Kode: {{ $item['barang']->kode_barang }}</div>
                        </div>
                        <div class="text-end">
                            <div class="badge bg-success">{{ $item['total_diminta'] }} {{ $item['barang']->satuan }}</div>
                            <div class="small text-muted">{{ $item['count'] }} req</div>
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
                    <a href="{{ route('admin.laporan.permintaan.export.excel', ['start_date' => $startDate, 'end_date' => $endDate, 'status' => $status]) }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-2"></i>Export Excel
                    </a>
                    <a href="{{ route('admin.laporan.permintaan.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate, 'status' => $status]) }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf me-2"></i>Export PDF
                    </a>
                </div>
                <small class="text-muted d-block mt-2">Export berdasarkan filter yang sedang aktif.</small>
            </div>
        </div>
    </div>
</div>
@endsection


