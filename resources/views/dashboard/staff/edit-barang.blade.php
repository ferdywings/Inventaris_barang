@extends('dashboard.staff-layout')

@section('title', 'Edit Barang')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-semibold text-dark">Edit Barang</h4>
                <p class="text-muted mb-0">Edit data barang: {{ $barang->nama_barang }}</p>
            </div>
            <div>
                <a href="{{ route('data-barang.index') }}" class="btn btn-outline-secondary">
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
                <h5 class="card-title mb-0 fw-semibold">Form Edit Barang</h5>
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

                @if (session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('data-barang.update', $barang) }}" method="POST" id="editBarangForm">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kode_barang" class="form-label">Kode Barang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('kode_barang') is-invalid @enderror" id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" required>
                            @error('kode_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_barang') is-invalid @enderror" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                            @error('nama_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                                <option value="">Pilih Kategori</option>
                                <option value="Alat Medis" {{ old('kategori', $barang->kategori) == 'Alat Medis' ? 'selected' : '' }}>Alat Medis</option>
                                <option value="Kebersihan" {{ old('kategori', $barang->kategori) == 'Kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                                <option value="Obat-obatan" {{ old('kategori', $barang->kategori) == 'Obat-obatan' ? 'selected' : '' }}>Obat-obatan</option>
                                <option value="Perlengkapan" {{ old('kategori', $barang->kategori) == 'Perlengkapan' ? 'selected' : '' }}>Perlengkapan</option>
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                            <select class="form-select @error('satuan') is-invalid @enderror" id="satuan" name="satuan" required>
                                <option value="">Pilih Satuan</option>
                                <option value="Box" {{ old('satuan', $barang->satuan) == 'Box' ? 'selected' : '' }}>Box</option>
                                <option value="Botol" {{ old('satuan', $barang->satuan) == 'Botol' ? 'selected' : '' }}>Botol</option>
                                <option value="Liter" {{ old('satuan', $barang->satuan) == 'Liter' ? 'selected' : '' }}>Liter</option>
                                <option value="Pak" {{ old('satuan', $barang->satuan) == 'Pak' ? 'selected' : '' }}>Pak</option>
                                <option value="Pcs" {{ old('satuan', $barang->satuan) == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                                <option value="Kg" {{ old('satuan', $barang->satuan) == 'Kg' ? 'selected' : '' }}>Kg</option>
                            </select>
                            @error('satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="stok_awal" class="form-label">Stok Awal <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('stok_awal') is-invalid @enderror" id="stok_awal" name="stok_awal" value="{{ old('stok_awal', $barang->stok_awal) }}" min="0" required>
                            @error('stok_awal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="lokasi_penyimpanan" class="form-label">Lokasi Penyimpanan <span class="text-danger">*</span></label>
                            <select class="form-select @error('lokasi_penyimpanan') is-invalid @enderror" id="lokasi_penyimpanan" name="lokasi_penyimpanan" required>
                                <option value="">Pilih Lokasi</option>
                                <option value="Gudang A" {{ old('lokasi_penyimpanan', $barang->lokasi_penyimpanan) == 'Gudang A' ? 'selected' : '' }}>Gudang A</option>
                                <option value="Gudang B" {{ old('lokasi_penyimpanan', $barang->lokasi_penyimpanan) == 'Gudang B' ? 'selected' : '' }}>Gudang B</option>
                                <option value="Gudang C" {{ old('lokasi_penyimpanan', $barang->lokasi_penyimpanan) == 'Gudang C' ? 'selected' : '' }}>Gudang C</option>
                                <option value="Ruang Penyimpanan" {{ old('lokasi_penyimpanan', $barang->lokasi_penyimpanan) == 'Ruang Penyimpanan' ? 'selected' : '' }}>Ruang Penyimpanan</option>
                            </select>
                            @error('lokasi_penyimpanan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_kadaluarsa" class="form-label">Tanggal Kadaluarsa <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal_kadaluarsa') is-invalid @enderror" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa', $barang->tanggal_kadaluarsa->format('Y-m-d')) }}" required>
                            @error('tanggal_kadaluarsa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="harga_beli" class="form-label">Harga Beli</label>
                            <input type="number" class="form-control @error('harga_beli') is-invalid @enderror" id="harga_beli" name="harga_beli" value="{{ old('harga_beli', $barang->harga_beli) }}" min="0">
                            @error('harga_beli')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" rows="3" placeholder="Masukkan keterangan tambahan...">{{ old('keterangan', $barang->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('data-barang.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Update Barang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Informasi Barang</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted">Stok Sekarang</small>
                        <div class="h5 mb-0 text-primary">{{ $barang->stok_sekarang }}</div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Status Kadaluarsa</small>
                        <div>
                            @if($barang->status_kadaluarsa === 'Kadaluarsa')
                                <span class="badge bg-danger">Kadaluarsa</span>
                            @elseif($barang->status_kadaluarsa === 'Hampir Kadaluarsa')
                                <span class="badge bg-warning">Hampir Kadaluarsa</span>
                            @else
                                <span class="badge bg-success">Aman</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Tips:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Pastikan kode barang unik</li>
                        <li>Isi semua field yang wajib (*)</li>
                        <li>Periksa tanggal kadaluarsa</li>
                        <li>Stok awal tidak mempengaruhi stok sekarang</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form validation
    const form = document.getElementById('editBarangForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Basic validation
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            // Check tanggal kadaluarsa
            const tanggalKadaluarsa = document.getElementById('tanggal_kadaluarsa');
            if (tanggalKadaluarsa.value) {
                const today = new Date();
                const kadaluarsa = new Date(tanggalKadaluarsa.value);

                if (kadaluarsa <= today) {
                    tanggalKadaluarsa.classList.add('is-invalid');
                    isValid = false;
                    alert('Tanggal kadaluarsa tidak boleh sama atau sebelum hari ini!');
                }
            }

            if (isValid) {
                // Show loading state
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
                submitBtn.disabled = true;

                // Submit form
                setTimeout(() => {
                    form.submit();
                }, 1000);
            } else {
                alert('Mohon lengkapi semua field yang wajib diisi!');
            }
        });
    }

    // Real-time validation
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.hasAttribute('required') && !this.value.trim()) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });

        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid') && this.value.trim()) {
                this.classList.remove('is-invalid');
            }
        });
    });
});
</script>
@endsection
