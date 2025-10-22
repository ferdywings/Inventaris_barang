@extends('dashboard.staff-layout')

@section('title', 'Permintaan Barang')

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
                <h4 class="mb-1 fw-semibold text-dark">Permintaan Barang</h4>
                <p class="text-muted mb-0">Kelola permintaan barang yang Anda buat.</p>
            </div>
            <a href="{{ route('permintaan.create') }}" class="btn btn-success">
                <i class="fas fa-plus me-2"></i>
                Buat Permintaan
            </a>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('permintaan.index') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Cari Permintaan</label>
                        <input type="text" class="form-control" id="search" name="search" placeholder="Kode, tujuan, nama barang..." value="{{ request('search') }}">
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
                                            <a href="{{ route('permintaan.show', $permintaan->id) }}" class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if ($permintaan->status === 'Pending')
                                                <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="confirmDelete({{ $permintaan->id }}, '{{ $permintaan->kode_permintaan }}')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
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

@section('scripts')
<script>
function confirmDelete(permintaanId, kodePermintaan) {
    if (confirm(`Apakah Anda yakin ingin menghapus permintaan "${kodePermintaan}"?`)) {
        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Show loading state
        const deleteBtn = event.target.closest('button');
        const originalHTML = deleteBtn.innerHTML;
        deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        deleteBtn.disabled = true;

        // Send AJAX request
        fetch(`/permintaan/${permintaanId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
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
                showAlert('error', data.message || 'Terjadi kesalahan saat menghapus permintaan');
                deleteBtn.innerHTML = originalHTML;
                deleteBtn.disabled = false;
            }
        })
        .catch(error => {
            showAlert('error', 'Terjadi kesalahan saat menghapus permintaan: ' + error.message);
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
