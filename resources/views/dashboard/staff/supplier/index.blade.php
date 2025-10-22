@extends('dashboard.staff-layout')

@section('title', 'Data Supplier')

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
                <h4 class="mb-1 fw-semibold text-dark">Data Supplier</h4>
                <p class="text-muted mb-0">Kelola informasi supplier dan vendor</p>
            </div>
            <a href="{{ route('supplier.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>
                Tambah Supplier
            </a>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('supplier.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <label for="search" class="form-label">Cari Supplier</label>
                        <input type="text" class="form-control" id="search" name="search"
                               value="{{ request('search') }}" placeholder="Nama supplier, kontak, email...">
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Non-Aktif" {{ request('status') == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="jenis_barang" class="form-label">Jenis Barang</label>
                        <select class="form-select" id="jenis_barang" name="jenis_barang">
                            <option value="">Semua Jenis</option>
                            @foreach($jenisBarangOptions as $jenis)
                                <option value="{{ $jenis }}" {{ request('jenis_barang') == $jenis ? 'selected' : '' }}>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-search me-2"></i>Filter
                            </button>
                            <a href="{{ route('supplier.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Supplier Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Daftar Supplier</h5>
            </div>
            <div class="card-body">
                @if($suppliers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Supplier</th>
                                    <th>Kontak</th>
                                    <th>Telepon</th>
                                    <th>Email</th>
                                    <th>Jenis Barang</th>
                                    <th>Status</th>
                                    <th>Kerja Sama</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($suppliers as $supplier)
                                <tr>
                                    <td>
                                        <span class="badge bg-light text-dark">#{{ $supplier->id }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">{{ $supplier->nama_supplier }}</div>
                                            <small class="text-muted">{{ Str::limit($supplier->alamat_lengkap, 30) }}</small>
                                        </div>
                                    </td>
                                    <td>{{ $supplier->nama_kontak }}</td>
                                    <td>
                                        <a href="tel:{{ $supplier->nomor_telepon }}" class="text-decoration-none">
                                            {{ $supplier->nomor_telepon }}
                                        </a>
                                    </td>
                                    <td>
                                        <a href="mailto:{{ $supplier->email }}" class="text-decoration-none">
                                            {{ $supplier->email }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $supplier->jenis_barang }}</span>
                                    </td>
                                    <td>
                                        @if($supplier->status == 'Aktif')
                                            <span class="badge bg-success">{{ $supplier->status }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $supplier->status }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $supplier->tanggal_kerja_sama_formatted }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('supplier.show', $supplier) }}"
                                               class="btn btn-outline-info btn-sm" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('supplier.edit', $supplier) }}"
                                               class="btn btn-outline-primary btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm"
                                                    title="Hapus" data-supplier-id="{{ $supplier->id }}"
                                                    onclick="confirmDelete({{ $supplier->id }}, '{{ $supplier->nama_supplier }}')">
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
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada supplier</h5>
                        <p class="text-muted">Klik tombol "Tambah Supplier" untuk menambahkan supplier pertama</p>
                        <a href="{{ route('supplier.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>
                            Tambah Supplier
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function confirmDelete(supplierId, supplierName) {
    if (confirm(`Apakah Anda yakin ingin menghapus supplier "${supplierName}"?`)) {
        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Show loading state
        const deleteBtn = event.target.closest('button');
        const originalHTML = deleteBtn.innerHTML;
        deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        deleteBtn.disabled = true;

        // Send AJAX request
        fetch(`/supplier/${supplierId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            console.log('Response headers:', response.headers);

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
                showAlert('error', data.message || 'Terjadi kesalahan saat menghapus supplier');
                deleteBtn.innerHTML = originalHTML;
                deleteBtn.disabled = false;
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            console.error('Error details:', error.message);
            showAlert('error', 'Terjadi kesalahan saat menghapus supplier: ' + error.message);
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
