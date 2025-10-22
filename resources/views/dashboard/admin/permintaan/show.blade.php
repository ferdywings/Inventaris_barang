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
                <p class="text-muted mb-0">Verifikasi dan berikan keputusan untuk permintaan barang.</p>
            </div>
            <a href="{{ route('admin.permintaan.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Informasi Permintaan -->
        <div class="card mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Informasi Permintaan</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kode Permintaan</label>
                            <div class="form-control-plaintext">{{ $permintaan->kode_permintaan }}</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status</label>
                            <div>
                                @php
                                    $statusColors = [
                                        'Pending' => 'warning',
                                        'Approved' => 'success',
                                        'Rejected' => 'danger',
                                        'Partially_Approved' => 'info'
                                    ];
                                    $statusTexts = [
                                        'Pending' => 'Menunggu Verifikasi',
                                        'Approved' => 'Disetujui',
                                        'Rejected' => 'Ditolak',
                                        'Partially_Approved' => 'Disetujui Sebagian'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$permintaan->status] }} fs-6">
                                    {{ $statusTexts[$permintaan->status] }}
                                </span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Prioritas</label>
                            <div>
                                @php
                                    $prioritasColors = [
                                        'Urgent' => 'danger',
                                        'High' => 'warning',
                                        'Normal' => 'primary',
                                        'Low' => 'secondary'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $prioritasColors[$permintaan->prioritas] }} fs-6">
                                    {{ $permintaan->prioritas }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Permintaan</label>
                            <div class="form-control-plaintext">{{ $permintaan->tanggal_permintaan_formatted }}</div>
                        </div>
                        @if ($permintaan->tanggal_verifikasi)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Verifikasi</label>
                            <div class="form-control-plaintext">{{ $permintaan->tanggal_verifikasi_formatted }}</div>
                        </div>
                        @endif
                        @if ($permintaan->admin)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Diverifikasi Oleh</label>
                            <div class="form-control-plaintext">{{ $permintaan->admin->name }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Staff -->
        <div class="card mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Informasi Staff</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Staff</label>
                            <div class="form-control-plaintext">{{ $permintaan->user->name }}</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <div class="form-control-plaintext">{{ $permintaan->user->email }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Role</label>
                            <div class="form-control-plaintext">
                                <span class="badge bg-info">{{ ucfirst($permintaan->user->role) }}</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Bergabung</label>
                            <div class="form-control-plaintext">{{ $permintaan->user->created_at->format('d M Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Barang -->
        <div class="card mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Informasi Barang</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Barang</label>
                            <div class="form-control-plaintext">{{ $permintaan->barang->nama_barang }}</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kode Barang</label>
                            <div class="form-control-plaintext">{{ $permintaan->barang->kode_barang }}</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori</label>
                            <div class="form-control-plaintext">{{ $permintaan->barang->kategori }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Stok Tersedia</label>
                            <div class="form-control-plaintext">
                                <span class="badge bg-info">{{ $permintaan->barang->stok_sekarang }} {{ $permintaan->barang->satuan }}</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Lokasi Penyimpanan</label>
                            <div class="form-control-plaintext">{{ $permintaan->barang->lokasi_penyimpanan }}</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status Kadaluarsa</label>
                            <div class="form-control-plaintext">
                                @php
                                    $statusColors = [
                                        'Aman' => 'success',
                                        'Hampir Kadaluarsa' => 'warning',
                                        'Kadaluarsa' => 'danger'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$permintaan->barang->status_kadaluarsa] }}">
                                    {{ $permintaan->barang->status_kadaluarsa }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Permintaan -->
        <div class="card mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Detail Permintaan</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jumlah Diminta</label>
                            <div class="form-control-plaintext">
                                <span class="badge bg-primary fs-6">{{ $permintaan->jumlah_diminta }} {{ $permintaan->barang->satuan }}</span>
                            </div>
                        </div>
                        @if ($permintaan->jumlah_disetujui)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jumlah Disetujui</label>
                            <div class="form-control-plaintext">
                                <span class="badge bg-success fs-6">{{ $permintaan->jumlah_disetujui }} {{ $permintaan->barang->satuan }}</span>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tujuan Penggunaan</label>
                            <div class="form-control-plaintext">{{ $permintaan->tujuan_penggunaan }}</div>
                        </div>
                        @if ($permintaan->keterangan)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Keterangan</label>
                            <div class="form-control-plaintext">{{ $permintaan->keterangan }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if ($permintaan->alasan_admin)
        <!-- Alasan Admin -->
        <div class="card mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Alasan Admin</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-{{ $permintaan->status === 'Rejected' ? 'danger' : 'info' }}">
                    <i class="fas fa-{{ $permintaan->status === 'Rejected' ? 'times-circle' : 'info-circle' }} me-2"></i>
                    {{ $permintaan->alasan_admin }}
                </div>
            </div>
        </div>
        @endif

        @if ($permintaan->status === 'Pending')
        <!-- Form Verifikasi -->
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Verifikasi Permintaan</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.permintaan.verify', $permintaan->id) }}" method="POST" id="verifyForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Keputusan <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="">Pilih Keputusan</option>
                                <option value="Approved">Disetujui</option>
                                <option value="Rejected">Ditolak</option>
                                <option value="Partially_Approved">Disetujui Sebagian</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3" id="jumlah_disetujui_container" style="display: none;">
                            <label for="jumlah_disetujui" class="form-label">Jumlah Disetujui <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('jumlah_disetujui') is-invalid @enderror" id="jumlah_disetujui" name="jumlah_disetujui" min="1" max="{{ $permintaan->jumlah_diminta }}">
                            @error('jumlah_disetujui')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alasan_admin" class="form-label">Alasan Keputusan <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('alasan_admin') is-invalid @enderror" id="alasan_admin" name="alasan_admin" rows="3" placeholder="Berikan alasan untuk keputusan Anda..." required>{{ old('alasan_admin') }}</textarea>
                        @error('alasan_admin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.permintaan.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check me-2"></i>
                            Verifikasi Permintaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        <!-- Aksi Cepat -->
        <div class="card mb-4">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.permintaan.index') }}" class="btn btn-outline-secondary w-100 mb-2">
                    <i class="fas fa-list me-2"></i>
                    Daftar Permintaan
                </a>
                @if ($permintaan->status === 'Pending')
                <button type="button" class="btn btn-success w-100 mb-2" onclick="quickApprove()">
                    <i class="fas fa-check me-2"></i>
                    Setujui Cepat
                </button>
                <button type="button" class="btn btn-danger w-100" onclick="quickReject()">
                    <i class="fas fa-times me-2"></i>
                    Tolak Cepat
                </button>
                @endif
            </div>
        </div>

        <!-- Status Timeline -->
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Timeline Status</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <div class="timeline-title">Permintaan Dibuat</div>
                            <div class="timeline-text">{{ $permintaan->tanggal_permintaan_formatted }}</div>
                            <div class="timeline-text">Oleh: {{ $permintaan->user->name }}</div>
                        </div>
                    </div>

                    @if ($permintaan->status !== 'Pending')
                    <div class="timeline-item">
                        <div class="timeline-marker bg-{{ $permintaan->status === 'Approved' ? 'success' : ($permintaan->status === 'Rejected' ? 'danger' : 'info') }}"></div>
                        <div class="timeline-content">
                            <div class="timeline-title">
                                {{ $statusTexts[$permintaan->status] }}
                            </div>
                            <div class="timeline-text">{{ $permintaan->tanggal_verifikasi_formatted }}</div>
                            @if ($permintaan->admin)
                            <div class="timeline-text">Oleh: {{ $permintaan->admin->name }}</div>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 3px solid #fff;
    box-shadow: 0 0 0 3px #e9ecef;
}

.timeline-content {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 3px solid #007bff;
}

.timeline-title {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 5px;
    color: #495057;
}

.timeline-text {
    font-size: 13px;
    color: #6c757d;
    margin-bottom: 5px;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('status');
    const jumlahContainer = document.getElementById('jumlah_disetujui_container');
    const jumlahInput = document.getElementById('jumlah_disetujui');

    // Show/hide jumlah disetujui based on status
    statusSelect.addEventListener('change', function() {
        if (this.value === 'Partially_Approved') {
            jumlahContainer.style.display = 'block';
            jumlahInput.required = true;
        } else {
            jumlahContainer.style.display = 'none';
            jumlahInput.required = false;
        }
    });

    // Form submission
    const form = document.getElementById('verifyForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memverifikasi...';
            submitBtn.disabled = true;
        });
    }
});

function quickApprove() {
    if (confirm('Apakah Anda yakin ingin menyetujui permintaan ini?')) {
        document.getElementById('status').value = 'Approved';
        document.getElementById('alasan_admin').value = 'Permintaan disetujui berdasarkan kebutuhan operasional.';
        document.getElementById('verifyForm').submit();
    }
}

function quickReject() {
    const alasan = prompt('Masukkan alasan penolakan:');
    if (alasan && alasan.trim() !== '') {
        document.getElementById('status').value = 'Rejected';
        document.getElementById('alasan_admin').value = alasan.trim();
        document.getElementById('verifyForm').submit();
    }
}
</script>
@endsection
