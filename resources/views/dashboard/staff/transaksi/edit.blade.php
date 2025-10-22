@extends('dashboard.staff-layout')

@section('title', 'Edit Transaksi')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-semibold text-dark">Edit Transaksi</h4>
                <p class="text-muted mb-0">Edit transaksi {{ $transaksi->jenis_transaksi }}</p>
            </div>
            <a href="{{ route('transaksi.riwayat') }}" class="btn btn-outline-secondary">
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
                <h5 class="card-title mb-0 fw-semibold">Form Edit Transaksi</h5>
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

                <form action="{{ route('transaksi.update', $transaksi) }}" method="POST" id="editTransaksiForm">
                    @csrf
                    @method('PUT')

                    @if($transaksi->jenis_transaksi == 'Barang Masuk')
                        <!-- Form Barang Masuk -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_transaksi" class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_transaksi') is-invalid @enderror"
                                       id="tanggal_transaksi" name="tanggal_transaksi"
                                       value="{{ old('tanggal_transaksi', $transaksi->tanggal_transaksi->format('Y-m-d')) }}" required>
                                @error('tanggal_transaksi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="barang_id" class="form-label">Barang <span class="text-danger">*</span></label>
                                <select class="form-select @error('barang_id') is-invalid @enderror"
                                        id="barang_id" name="barang_id" required>
                                    <option value="">Pilih Barang</option>
                                    @foreach($barangs as $barang)
                                        <option value="{{ $barang->id }}" {{ old('barang_id', $transaksi->barang_id) == $barang->id ? 'selected' : '' }}
                                                data-kode="{{ $barang->kode_barang }}"
                                                data-nama="{{ $barang->nama_barang }}"
                                                data-satuan="{{ $barang->satuan }}">
                                            {{ $barang->kode_barang }} - {{ $barang->nama_barang }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('barang_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kode_barang" class="form-label">Kode Barang</label>
                                <input type="text" class="form-control" id="kode_barang" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nama_barang" class="form-label">Nama Barang</label>
                                <input type="text" class="form-control" id="nama_barang" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('jumlah') is-invalid @enderror"
                                       id="jumlah" name="jumlah" value="{{ old('jumlah', $transaksi->jumlah) }}" min="1" required>
                                @error('jumlah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="satuan" class="form-label">Satuan</label>
                                <input type="text" class="form-control" id="satuan" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="supplier_id" class="form-label">Supplier <span class="text-danger">*</span></label>
                                <select class="form-select @error('supplier_id') is-invalid @enderror"
                                        id="supplier_id" name="supplier_id" required>
                                    <option value="">Pilih Supplier</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ old('supplier_id', $transaksi->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->nama_supplier }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('supplier_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="harga_satuan" class="form-label">Harga Satuan</label>
                                <input type="number" class="form-control @error('harga_satuan') is-invalid @enderror"
                                       id="harga_satuan" name="harga_satuan"
                                       value="{{ old('harga_satuan', $transaksi->harga_satuan) }}" min="0" step="0.01">
                                @error('harga_satuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    @else
                        <!-- Form Barang Keluar -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_transaksi" class="form-label">Tanggal Keluar <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_transaksi') is-invalid @enderror"
                                       id="tanggal_transaksi" name="tanggal_transaksi"
                                       value="{{ old('tanggal_transaksi', $transaksi->tanggal_transaksi->format('Y-m-d')) }}" required>
                                @error('tanggal_transaksi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="barang_id" class="form-label">Barang <span class="text-danger">*</span></label>
                                <select class="form-select @error('barang_id') is-invalid @enderror"
                                        id="barang_id" name="barang_id" required>
                                    <option value="">Pilih Barang</option>
                                    @foreach($barangs as $barang)
                                        <option value="{{ $barang->id }}" {{ old('barang_id', $transaksi->barang_id) == $barang->id ? 'selected' : '' }}
                                                data-kode="{{ $barang->kode_barang }}"
                                                data-nama="{{ $barang->nama_barang }}"
                                                data-satuan="{{ $barang->satuan }}"
                                                data-stok="{{ $barang->stok_sekarang }}">
                                            {{ $barang->kode_barang }} - {{ $barang->nama_barang }} (Stok: {{ $barang->stok_sekarang }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('barang_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kode_barang" class="form-label">Kode Barang</label>
                                <input type="text" class="form-control" id="kode_barang" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nama_barang" class="form-label">Nama Barang</label>
                                <input type="text" class="form-control" id="nama_barang" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('jumlah') is-invalid @enderror"
                                       id="jumlah" name="jumlah" value="{{ old('jumlah', $transaksi->jumlah) }}" min="1" required>
                                @error('jumlah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Stok tersedia: <span id="stok_tersedia" class="fw-semibold">-</span></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="satuan" class="form-label">Satuan</label>
                                <input type="text" class="form-control" id="satuan" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tujuan_penggunaan" class="form-label">Tujuan Penggunaan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('tujuan_penggunaan') is-invalid @enderror"
                                       id="tujuan_penggunaan" name="tujuan_penggunaan"
                                       value="{{ old('tujuan_penggunaan', $transaksi->keterangan) }}"
                                       placeholder="Contoh: Rawat Inap, Operasi, dll" required>
                                @error('tujuan_penggunaan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="petugas" class="form-label">Petugas <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('petugas') is-invalid @enderror"
                                       id="petugas" name="petugas" value="{{ old('petugas', $transaksi->user->name) }}" required>
                                @error('petugas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror"
                                  id="keterangan" name="keterangan" rows="3"
                                  placeholder="Masukkan keterangan tambahan...">{{ old('keterangan', $transaksi->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('transaksi.riwayat') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save me-2"></i>
                            Perbarui Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Informasi Transaksi</h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>Kode Transaksi:</strong><br>
                    <span class="badge bg-light text-dark">{{ $transaksi->kode_transaksi }}</span>
                </div>
                <div class="mb-2">
                    <strong>Jenis:</strong><br>
                    @if($transaksi->jenis_transaksi == 'Barang Masuk')
                        <span class="badge bg-success">{{ $transaksi->jenis_transaksi }}</span>
                    @else
                        <span class="badge bg-danger">{{ $transaksi->jenis_transaksi }}</span>
                    @endif
                </div>
                <div class="mb-2">
                    <strong>Status:</strong><br>
                    @if($transaksi->status == 'Approved')
                        <span class="badge bg-success">{{ $transaksi->status }}</span>
                    @elseif($transaksi->status == 'Pending')
                        <span class="badge bg-warning">{{ $transaksi->status }}</span>
                    @else
                        <span class="badge bg-danger">{{ $transaksi->status }}</span>
                    @endif
                </div>
                <div class="mb-2">
                    <strong>Dibuat:</strong><br>
                    <small class="text-muted">{{ $transaksi->created_at->format('d M Y H:i') }}</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editTransaksiForm');
    const submitBtn = document.getElementById('submitBtn');
    const barangSelect = document.getElementById('barang_id');
    const kodeBarang = document.getElementById('kode_barang');
    const namaBarang = document.getElementById('nama_barang');
    const satuan = document.getElementById('satuan');
    const stokTersedia = document.getElementById('stok_tersedia');
    const jumlahInput = document.getElementById('jumlah');

    form.addEventListener('submit', function(e) {
        // Show loading state
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
        submitBtn.disabled = true;
    });

    // Update fields when barang is selected
    barangSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (this.value) {
            kodeBarang.value = selectedOption.dataset.kode;
            namaBarang.value = selectedOption.dataset.nama;
            satuan.value = selectedOption.dataset.satuan;

            if (stokTersedia) {
                stokTersedia.textContent = selectedOption.dataset.stok;
                // Set max value for jumlah input
                jumlahInput.max = selectedOption.dataset.stok;
            }
        } else {
            kodeBarang.value = '';
            namaBarang.value = '';
            satuan.value = '';
            if (stokTersedia) {
                stokTersedia.textContent = '-';
                jumlahInput.max = '';
            }
        }
    });

    // Initialize fields on page load
    if (barangSelect.value) {
        barangSelect.dispatchEvent(new Event('change'));
    }

    // Validate jumlah input for barang keluar
    if (jumlahInput && stokTersedia) {
        jumlahInput.addEventListener('input', function() {
            const maxStok = parseInt(barangSelect.options[barangSelect.selectedIndex].dataset.stok);
            const inputJumlah = parseInt(this.value);

            if (inputJumlah > maxStok) {
                this.setCustomValidity(`Jumlah tidak boleh melebihi stok tersedia (${maxStok})`);
            } else {
                this.setCustomValidity('');
            }
        });
    }
});
</script>
@endsection
