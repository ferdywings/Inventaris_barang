@extends('dashboard.staff-layout')

@section('title', 'Detail Transaksi')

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
                <h4 class="mb-1 fw-semibold text-dark">Detail Transaksi</h4>
                <p class="text-muted mb-0">Informasi lengkap transaksi {{ $transaksi->kode_transaksi }}</p>
            </div>
            <a href="{{ route('transaksi.riwayat') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali ke Riwayat
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Informasi Transaksi</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Kode Transaksi:</div>
                    <div class="col-sm-8">
                        <span class="badge bg-light text-dark fs-6">{{ $transaksi->kode_transaksi }}</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Jenis Transaksi:</div>
                    <div class="col-sm-8">
                        @if($transaksi->jenis_transaksi == 'Barang Masuk')
                            <span class="badge bg-success fs-6">{{ $transaksi->jenis_transaksi }}</span>
                        @else
                            <span class="badge bg-danger fs-6">{{ $transaksi->jenis_transaksi }}</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Tanggal Transaksi:</div>
                    <div class="col-sm-8 fw-semibold">{{ $transaksi->tanggal_transaksi_formatted }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Status:</div>
                    <div class="col-sm-8">
                        @if($transaksi->status == 'Approved')
                            <span class="badge bg-success">{{ $transaksi->status }}</span>
                        @elseif($transaksi->status == 'Pending')
                            <span class="badge bg-warning">{{ $transaksi->status }}</span>
                        @else
                            <span class="badge bg-danger">{{ $transaksi->status }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Informasi Barang</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Kode Barang:</div>
                    <div class="col-sm-8 fw-semibold">{{ $transaksi->barang->kode_barang }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Nama Barang:</div>
                    <div class="col-sm-8 fw-semibold">{{ $transaksi->barang->nama_barang }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Kategori:</div>
                    <div class="col-sm-8">{{ $transaksi->barang->kategori }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Satuan:</div>
                    <div class="col-sm-8">{{ $transaksi->barang->satuan }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Jumlah:</div>
                    <div class="col-sm-8">
                        @if($transaksi->jenis_transaksi == 'Barang Masuk')
                            <span class="badge bg-success fs-6">+{{ $transaksi->jumlah }}</span>
                        @else
                            <span class="badge bg-danger fs-6">-{{ $transaksi->jumlah }}</span>
                        @endif
                    </div>
                </div>
                @if($transaksi->jenis_transaksi == 'Barang Masuk' && $transaksi->harga_satuan > 0)
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Harga Satuan:</div>
                    <div class="col-sm-8 fw-semibold">{{ $transaksi->harga_satuan_formatted }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Total Harga:</div>
                    <div class="col-sm-8 fw-semibold text-success">{{ $transaksi->total_harga_formatted }}</div>
                </div>
                @endif
            </div>
        </div>

        @if($transaksi->permintaanBarang)
        <div class="card mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Informasi Permintaan</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Kode Permintaan:</div>
                    <div class="col-sm-8">
                        <span class="badge bg-info">{{ $transaksi->permintaanBarang->kode_permintaan }}</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Tujuan Penggunaan:</div>
                    <div class="col-sm-8 fw-semibold">{{ $transaksi->permintaanBarang->tujuan_penggunaan }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Prioritas:</div>
                    <div class="col-sm-8">
                        @php
                            $prioritasColors = [
                                'Urgent' => 'danger',
                                'High' => 'warning',
                                'Normal' => 'primary',
                                'Low' => 'secondary'
                            ];
                        @endphp
                        <span class="badge bg-{{ $prioritasColors[$transaksi->permintaanBarang->prioritas] }}">
                            {{ $transaksi->permintaanBarang->prioritas }}
                        </span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Status Permintaan:</div>
                    <div class="col-sm-8">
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
                        <span class="badge bg-{{ $statusColors[$transaksi->permintaanBarang->status] }}">
                            {{ $statusTexts[$transaksi->permintaanBarang->status] }}
                        </span>
                    </div>
                </div>
                @if($transaksi->permintaanBarang->keterangan)
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Keterangan:</div>
                    <div class="col-sm-8">{{ $transaksi->permintaanBarang->keterangan }}</div>
                </div>
                @endif
                @if($transaksi->permintaanBarang->alasan_admin)
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Alasan Admin:</div>
                    <div class="col-sm-8">{{ $transaksi->permintaanBarang->alasan_admin }}</div>
                </div>
                @endif
            </div>
        </div>
        @endif

        @if($transaksi->supplier)
        <div class="card mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Informasi Supplier</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Nama Supplier:</div>
                    <div class="col-sm-8 fw-semibold">{{ $transaksi->supplier->nama_supplier }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Nama Kontak:</div>
                    <div class="col-sm-8">{{ $transaksi->supplier->nama_kontak }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Nomor Telepon:</div>
                    <div class="col-sm-8">{{ $transaksi->supplier->nomor_telepon }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Email:</div>
                    <div class="col-sm-8">{{ $transaksi->supplier->email }}</div>
                </div>
            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Informasi Tambahan</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Petugas:</div>
                    <div class="col-sm-8 fw-semibold">{{ $transaksi->user->name }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Dibuat:</div>
                    <div class="col-sm-8">{{ $transaksi->created_at->format('d M Y H:i') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Diperbarui:</div>
                    <div class="col-sm-8">{{ $transaksi->updated_at->format('d M Y H:i') }}</div>
                </div>
                @if($transaksi->keterangan)
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Keterangan:</div>
                    <div class="col-sm-8">{{ $transaksi->keterangan }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <button type="button" class="btn btn-danger w-100" onclick="confirmDelete({{ $transaksi->id }}, '{{ $transaksi->kode_transaksi }}')">
                    <i class="fas fa-trash-alt me-2"></i>
                    Hapus Transaksi
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Status Stok</h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>Stok Saat Ini:</strong><br>
                    <span class="badge bg-info fs-6">{{ $transaksi->barang->stok_sekarang }}</span>
                </div>
                <div class="mb-2">
                    <strong>Lokasi:</strong><br>
                    <span class="text-muted">{{ $transaksi->barang->lokasi_penyimpanan }}</span>
                </div>
                <div class="mb-2">
                    <strong>Status Kadaluarsa:</strong><br>
                    @if($transaksi->barang->status_kadaluarsa == 'Aman')
                        <span class="badge bg-success">{{ $transaksi->barang->status_kadaluarsa }}</span>
                    @elseif($transaksi->barang->status_kadaluarsa == 'Hampir Kadaluarsa')
                        <span class="badge bg-warning">{{ $transaksi->barang->status_kadaluarsa }}</span>
                    @else
                        <span class="badge bg-danger">{{ $transaksi->barang->status_kadaluarsa }}</span>
                    @endif
                </div>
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
        deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menghapus...';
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

                // Redirect to riwayat after 2 seconds
                setTimeout(() => {
                    window.location.href = '{{ route("transaksi.riwayat") }}';
                }, 2000);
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
