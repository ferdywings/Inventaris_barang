@extends('dashboard.staff-layout')

@section('title', 'Tambah Supplier')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-semibold text-dark">Tambah Supplier</h4>
                <p class="text-muted mb-0">Tambah supplier baru ke sistem</p>
            </div>
            <a href="{{ route('supplier.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Form Tambah Supplier</h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <h6 class="alert-heading">Terjadi kesalahan!</h6>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('supplier.store') }}" method="POST" id="tambahSupplierForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama_supplier" class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_supplier') is-invalid @enderror"
                                   id="nama_supplier" name="nama_supplier" value="{{ old('nama_supplier') }}" required>
                            @error('nama_supplier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nama_kontak" class="form-label">Nama Kontak <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_kontak') is-invalid @enderror"
                                   id="nama_kontak" name="nama_kontak" value="{{ old('nama_kontak') }}" required>
                            @error('nama_kontak')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nomor_telepon" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nomor_telepon') is-invalid @enderror"
                                   id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon') }}" required>
                            @error('nomor_telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alamat_lengkap" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('alamat_lengkap') is-invalid @enderror"
                                  id="alamat_lengkap" name="alamat_lengkap" rows="3" required>{{ old('alamat_lengkap') }}</textarea>
                        @error('alamat_lengkap')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="jenis_barang" class="form-label">Jenis Barang <span class="text-danger">*</span></label>
                            <select class="form-select @error('jenis_barang') is-invalid @enderror"
                                    id="jenis_barang" name="jenis_barang" required>
                                <option value="">Pilih Jenis Barang</option>
                                <option value="Alat Medis" {{ old('jenis_barang') == 'Alat Medis' ? 'selected' : '' }}>Alat Medis</option>
                                <option value="Kebersihan" {{ old('jenis_barang') == 'Kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                                <option value="Obat-obatan" {{ old('jenis_barang') == 'Obat-obatan' ? 'selected' : '' }}>Obat-obatan</option>
                                <option value="Perlengkapan" {{ old('jenis_barang') == 'Perlengkapan' ? 'selected' : '' }}>Perlengkapan</option>
                                <option value="Makanan & Minuman" {{ old('jenis_barang') == 'Makanan & Minuman' ? 'selected' : '' }}>Makanan & Minuman</option>
                                <option value="Lainnya" {{ old('jenis_barang') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('jenis_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_kerja_sama" class="form-label">Tanggal Kerja Sama <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal_kerja_sama') is-invalid @enderror"
                                   id="tanggal_kerja_sama" name="tanggal_kerja_sama" value="{{ old('tanggal_kerja_sama') }}" required>
                            @error('tanggal_kerja_sama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror"
                                  id="keterangan" name="keterangan" rows="3"
                                  placeholder="Masukkan keterangan tambahan...">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('supplier.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save me-2"></i>
                            Simpan Supplier
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Informasi Tambahan</h6>
            </div>
            <div class="card-body">
                <p class="text-muted">Pastikan semua informasi supplier sudah benar sebelum menyimpan.</p>
                <p class="text-muted">Supplier yang ditambahkan akan memiliki status "Aktif" secara default.</p>
                <p class="text-muted">Tanggal kerja sama akan digunakan untuk tracking riwayat transaksi.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('tambahSupplierForm');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', function(e) {
        // Show loading state
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
        submitBtn.disabled = true;
    });

    // Set default date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggal_kerja_sama').value = today;
});
</script>
@endsection
