@extends('dashboard.staff-layout')

@section('title', 'Detail Supplier')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-semibold text-dark">Detail Supplier</h4>
                <p class="text-muted mb-0">Informasi lengkap supplier</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('supplier.edit', $supplier) }}" class="btn btn-primary">
                    <i class="fas fa-edit me-2"></i>
                    Edit
                </a>
                <a href="{{ route('supplier.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-semibold">Informasi Supplier</h5>
                    <span class="badge {{ $supplier->status == 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                        {{ $supplier->status }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-2">Nama Supplier</h6>
                        <p class="fw-semibold mb-0">{{ $supplier->nama_supplier }}</p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-2">Nama Kontak</h6>
                        <p class="fw-semibold mb-0">{{ $supplier->nama_kontak }}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-2">Nomor Telepon</h6>
                        <p class="fw-semibold mb-0">
                            <a href="tel:{{ $supplier->nomor_telepon }}" class="text-decoration-none">
                                <i class="fas fa-phone me-2"></i>{{ $supplier->nomor_telepon }}
                            </a>
                        </p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-2">Email</h6>
                        <p class="fw-semibold mb-0">
                            <a href="mailto:{{ $supplier->email }}" class="text-decoration-none">
                                <i class="fas fa-envelope me-2"></i>{{ $supplier->email }}
                            </a>
                        </p>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="text-muted mb-2">Alamat Lengkap</h6>
                    <p class="fw-semibold mb-0">{{ $supplier->alamat_lengkap }}</p>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-2">Jenis Barang</h6>
                        <span class="badge bg-info">{{ $supplier->jenis_barang }}</span>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-2">Tanggal Kerja Sama</h6>
                        <p class="fw-semibold mb-0">{{ $supplier->tanggal_kerja_sama_formatted }}</p>
                    </div>
                </div>

                @if($supplier->keterangan)
                <div class="mb-4">
                    <h6 class="text-muted mb-2">Keterangan</h6>
                    <p class="fw-semibold mb-0">{{ $supplier->keterangan }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Informasi Sistem</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-muted mb-1">ID Supplier</h6>
                    <p class="fw-semibold mb-0">#{{ $supplier->id }}</p>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Dibuat</h6>
                    <p class="fw-semibold mb-0">{{ $supplier->created_at->format('d M Y H:i') }}</p>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Terakhir Diperbarui</h6>
                    <p class="fw-semibold mb-0">{{ $supplier->updated_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('supplier.edit', $supplier) }}" class="btn btn-outline-primary">
                        <i class="fas fa-edit me-2"></i>
                        Edit Supplier
                    </a>
                    <a href="{{ route('supplier.riwayat', $supplier) }}" class="btn btn-outline-warning">
                        <i class="fas fa-history me-2"></i>
                        Riwayat Transaksi
                    </a>
                    <button type="button" class="btn btn-outline-danger"
                            onclick="confirmDelete({{ $supplier->id }}, '{{ $supplier->nama_supplier }}')">
                        <i class="fas fa-trash me-2"></i>
                        Hapus Supplier
                    </button>
                </div>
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
        deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menghapus...';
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

                // Redirect to supplier list after 2 seconds
                setTimeout(() => {
                    window.location.href = '/supplier';
                }, 2000);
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
