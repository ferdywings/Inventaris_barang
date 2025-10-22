@extends('dashboard.admin-layout')

@section('title', 'Permintaan Barang - Verifikasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-1 fw-semibold text-dark">Permintaan Barang</h5>
        <div class="text-muted">Verifikasi permintaan barang dari staff</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.permintaan.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-rotate-right me-2"></i>Refresh
        </a>
    </div>
@if(session('success'))
    <div class="alert alert-success mt-3 mb-0 w-100">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger mt-3 mb-0 w-100">{{ session('error') }}</div>
@endif
</div>

<!-- Filters -->
<form method="GET" class="card mb-3">
    <div class="card-body">
        <div class="row g-2">
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="Pending" {{ request('status')=='Pending'?'selected':'' }}>Pending</option>
                    <option value="Approved" {{ request('status')=='Approved'?'selected':'' }}>Approved</option>
                    <option value="Rejected" {{ request('status')=='Rejected'?'selected':'' }}>Rejected</option>
                    <option value="Partially_Approved" {{ request('status')=='Partially_Approved'?'selected':'' }}>Disetujui Sebagian</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Prioritas</label>
                <select name="prioritas" class="form-select">
                    <option value="">Semua</option>
                    @foreach(['Urgent','High','Normal','Low'] as $prio)
                        <option value="{{ $prio }}" {{ request('prioritas')==$prio?'selected':'' }}>{{ $prio }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small text-muted mb-1">Pencarian</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Kode, nama barang, tujuan, atau nama staff" />
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100" type="submit">
                    <i class="fas fa-search me-2"></i>Filter
                </button>
            </div>
        </div>
    </div>
    @if(request()->hasAny(['status','prioritas','search']))
    <div class="card-footer bg-white d-flex justify-content-between align-items-center py-2">
        <small class="text-muted">Filter aktif</small>
        <a href="{{ route('admin.permintaan.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
    </div>
    @endif
</form>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Prioritas</th>
                        <th>Staff</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($permintaans as $permintaan)
                    <tr>
                        <td class="fw-semibold">{{ $permintaan->kode_permintaan }}</td>
                        <td>
                            <div class="fw-semibold">{{ $permintaan->barang->nama_barang }}</div>
                            <small class="text-muted">{{ $permintaan->barang->kode_barang }}</small>
                        </td>
                        <td>{{ $permintaan->jumlah_diminta }} {{ $permintaan->barang->satuan }}</td>
                        <td>
                            <span class="badge @switch($permintaan->prioritas)
                                @case('Urgent') bg-danger @break
                                @case('High') bg-warning text-dark @break
                                @case('Normal') bg-primary @break
                                @default bg-secondary @endswitch">
                                {{ $permintaan->prioritas }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $permintaan->user->name }}</div>
                            <small class="text-muted">{{ $permintaan->user->email }}</small>
                        </td>
                        <td>
                            <span class="badge @if($permintaan->status=='Pending') bg-secondary @elseif($permintaan->status=='Approved') bg-success @elseif($permintaan->status=='Rejected') bg-danger @else bg-info text-dark @endif">
                                {{ str_replace('_',' ', $permintaan->status) }}
                            </span>
                        </td>
                        <td>
                            <div>{{ optional($permintaan->tanggal_permintaan)->format('d M Y') }}</div>
                            @if($permintaan->tanggal_verifikasi)
                                <small class="text-muted">Verif: {{ $permintaan->tanggal_verifikasi->format('d M Y') }}</small>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.permintaan.show', $permintaan) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($permintaan->status==='Pending')
                            <form action="{{ route('admin.permintaan.verify', $permintaan) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="Approved">
                                <input type="hidden" name="alasan_admin" value="Disetujui">
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Setujui permintaan ini?')">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.permintaan.verify', $permintaan) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="Rejected">
                                <input type="hidden" name="alasan_admin" value="Ditolak">
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tolak permintaan ini?')">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada permintaan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@extends('dashboard.admin-layout')

@section('title', 'Verifikasi Permintaan Barang')

@section('content')
@if (session('success'))
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
</div>
@endif

@if (session('error'))
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
</div>
@endif

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-semibold text-dark">Verifikasi Permintaan Barang</h4>
                <p class="text-muted mb-0">Verifikasi dan kelola semua permintaan barang dari staff.</p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.permintaan.index') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Cari Permintaan</label>
                        <input type="text" class="form-control" id="search" name="search" placeholder="Kode, tujuan, nama barang, staff..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Disetujui</option>
                            <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Ditolak</option>
                            <option value="Partially_Approved" {{ request('status') == 'Partially_Approved' ? 'selected' : '' }}>Disetujui Sebagian</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="prioritas" class="form-label">Prioritas</label>
                        <select class="form-select" id="prioritas" name="prioritas">
                            <option value="">Semua Prioritas</option>
                            <option value="Urgent" {{ request('prioritas') == 'Urgent' ? 'selected' : '' }}>Urgent</option>
                            <option value="High" {{ request('prioritas') == 'High' ? 'selected' : '' }}>High</option>
                            <option value="Normal" {{ request('prioritas') == 'Normal' ? 'selected' : '' }}>Normal</option>
                            <option value="Low" {{ request('prioritas') == 'Low' ? 'selected' : '' }}>Low</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-2"></i>
                            Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                @if ($permintaans->isEmpty())
                    <div class="alert alert-info text-center mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Tidak ada permintaan barang yang ditemukan.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Staff</th>
                                    <th>Barang</th>
                                    <th>Jumlah Diminta</th>
                                    <th>Jumlah Disetujui</th>
                                    <th>Tujuan</th>
                                    <th>Prioritas</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($permintaans as $permintaan)
                                    <tr>
                                        <td>
                                            <span class="fw-semibold">{{ $permintaan->kode_permintaan }}</span>
                                        </td>
                                        <td>
                                            <div>
                                                <div class="fw-semibold">{{ $permintaan->user->name }}</div>
                                                <small class="text-muted">{{ $permintaan->user->email }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <div class="fw-semibold">{{ $permintaan->barang->nama_barang }}</div>
                                                <small class="text-muted">{{ $permintaan->barang->kode_barang }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $permintaan->jumlah_diminta }} {{ $permintaan->barang->satuan }}</span>
                                        </td>
                                        <td>
                                            @if ($permintaan->jumlah_disetujui)
                                                <span class="badge bg-success">{{ $permintaan->jumlah_disetujui }} {{ $permintaan->barang->satuan }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 150px;" title="{{ $permintaan->tujuan_penggunaan }}">
                                                {{ $permintaan->tujuan_penggunaan }}
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $prioritasColors = [
                                                    'Urgent' => 'danger',
                                                    'High' => 'warning',
                                                    'Normal' => 'primary',
                                                    'Low' => 'secondary'
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $prioritasColors[$permintaan->prioritas] }}">
                                                {{ $permintaan->prioritas }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'Pending' => 'warning',
                                                    'Approved' => 'success',
                                                    'Rejected' => 'danger',
                                                    'Partially_Approved' => 'info'
                                                ];
                                                $statusTexts = [
                                                    'Pending' => 'Menunggu',
                                                    'Approved' => 'Disetujui',
                                                    'Rejected' => 'Ditolak',
                                                    'Partially_Approved' => 'Disetujui Sebagian'
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $statusColors[$permintaan->status] }}">
                                                {{ $statusTexts[$permintaan->status] }}
                                            </span>
                                        </td>
                                        <td>
                                            <div>
                                                <div class="fw-semibold">{{ $permintaan->tanggal_permintaan_formatted }}</div>
                                                @if ($permintaan->tanggal_verifikasi)
                                                    <small class="text-muted">Verifikasi: {{ $permintaan->tanggal_verifikasi_formatted }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.permintaan.show', $permintaan->id) }}" class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if ($permintaan->status === 'Pending')
                                                <a href="{{ route('admin.permintaan.show', $permintaan->id) }}" class="btn btn-sm btn-outline-primary" title="Verifikasi">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
