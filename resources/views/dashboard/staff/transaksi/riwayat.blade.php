@extends('dashboard.staff-layout')

@section('title', 'Riwayat Transaksi')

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
                <h4 class="mb-1 fw-semibold text-dark">Riwayat Transaksi</h4>
                <p class="text-muted mb-0">Semua transaksi barang masuk dan keluar</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('transaksi.create-barang-masuk') }}" class="btn btn-success">
                    <i class="fas fa-arrow-down me-2"></i>
                    Barang Masuk
                </a>
                <a href="{{ route('transaksi.create-barang-keluar') }}" class="btn btn-danger">
                    <i class="fas fa-arrow-up me-2"></i>
                    Barang Keluar
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('transaksi.riwayat') }}" class="row g-3">
                    <div class="col-md-3">
                        <label for="search" class="form-label">Cari Transaksi</label>
                        <input type="text" class="form-control" id="search" name="search"
                               value="{{ request('search') }}" placeholder="Kode, barang, keterangan...">
                    </div>
                    <div class="col-md-2">
                        <label for="jenis_transaksi" class="form-label">Jenis</label>
                        <select class="form-select" id="jenis_transaksi" name="jenis_transaksi">
                            <option value="">Semua Jenis</option>
                            <option value="Barang Masuk" {{ request('jenis_transaksi') == 'Barang Masuk' ? 'selected' : '' }}>Barang Masuk</option>
                            <option value="Barang Keluar" {{ request('jenis_transaksi') == 'Barang Keluar' ? 'selected' : '' }}>Barang Keluar</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                            <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="supplier_id" class="form-label">Supplier</label>
                        <select class="form-select" id="supplier_id" name="supplier_id">
                            <option value="">Semua Supplier</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->nama_supplier }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="start_date" name="start_date"
                               value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-search"></i>
                            </button>
                            <a href="{{ route('transaksi.riwayat') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Transaksi Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Daftar Riwayat Transaksi</h5>
            </div>
            <div class="card-body">
                @if($transaksis->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal Transaksi</th>
                                    <th>Jenis Transaksi</th>
                                    <th>Nama Barang</th>
                                    <th>Supplier</th>
                                    <th>Jumlah</th>
                                    <th>Petugas</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th>Permintaan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaksis as $transaksi)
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
                                        @if($transaksi->supplier)
                                            <a href="{{ route('transaksi.riwayat') }}" class="text-decoration-none">
                                                <span class="text-primary">{{ $transaksi->supplier->nama_supplier }}</span>
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($transaksi->jenis_transaksi == 'Barang Masuk')
                                            <span class="badge bg-success">+{{ $transaksi->jumlah }}</span>
                                        @else
                                            <span class="badge bg-danger">-{{ $transaksi->jumlah }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $transaksi->user->name }}</td>
                                    <td>
                                        @if($transaksi->keterangan)
                                            <span class="text-muted">{{ Str::limit($transaksi->keterangan, 30) }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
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
                                            <div class="d-flex flex-column">
                                                <span class="badge bg-info mb-1">{{ $transaksi->permintaanBarang->kode_permintaan }}</span>
                                                <small class="text-muted">{{ Str::limit($transaksi->permintaanBarang->tujuan_penggunaan, 20) }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">Manual</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('transaksi.show', $transaksi) }}"
                                               class="btn btn-outline-info btn-sm" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm"
                                                    title="Hapus" data-transaksi-id="{{ $transaksi->id }}"
                                                    onclick="confirmDelete({{ $transaksi->id }}, '{{ $transaksi->kode_transaksi }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada riwayat transaksi</h5>
                        <p class="text-muted">Mulai dengan menambahkan transaksi barang masuk atau keluar</p>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="{{ route('transaksi.create-barang-masuk') }}" class="btn btn-success">
                                <i class="fas fa-arrow-down me-2"></i>
                                Barang Masuk
                            </a>
                            <a href="{{ route('transaksi.create-barang-keluar') }}" class="btn btn-danger">
                                <i class="fas fa-arrow-up me-2"></i>
                                Barang Keluar
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function confirmDelete(transaksiId, kodeTransaksi) {
    if (confirm(`Apakah Anda yakin ingin menghapus transaksi "${kodeTransaksi}"?`)) {
        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Show loading state
        const deleteBtn = event.target.closest('button');
        const originalHTML = deleteBtn.innerHTML;
        deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        deleteBtn.disabled = true;

        // Send AJAX request
        fetch(`/transaksi/${transaksiId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => {
            console.log('Response status:', response.status);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);

            if (data.success) {
                // Show success message
                showAlert('success', data.message);

                // Remove row from table
                const row = deleteBtn.closest('tr');
                row.remove();

                // Check if table is empty
                const tbody = document.querySelector('tbody');
                if (tbody && tbody.children.length === 0) {
                    location.reload(); // Reload to show empty state
                }
            } else {
                showAlert('error', data.message || 'Terjadi kesalahan saat menghapus transaksi');
                deleteBtn.innerHTML = originalHTML;
                deleteBtn.disabled = false;
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            showAlert('error', 'Terjadi kesalahan saat menghapus transaksi: ' + error.message);
            deleteBtn.innerHTML = originalHTML;
            deleteBtn.disabled = false;
        });
    }
}

function showAlert(type, message) {
    // Remove existing alerts
    const existingAlerts = document.querySelectorAll('.alert');
    existingAlerts.forEach(alert => alert.remove());

    // Create new alert
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    // Insert at the top of content
    const content = document.querySelector('.row.mb-4');
    if (content) {
        content.parentNode.insertBefore(alertDiv, content);
    }

    // Auto remove after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}
</script>
@endsection
