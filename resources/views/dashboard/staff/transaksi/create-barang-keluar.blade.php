@extends('dashboard.staff-layout')

@section('title', 'Tambah Barang Keluar')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-semibold text-dark">Tambah Barang Keluar</h4>
                <p class="text-muted mb-0">Form transaksi barang keluar</p>
            </div>
            <a href="{{ route('transaksi.barang-keluar') }}" class="btn btn-outline-secondary">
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
                <h5 class="card-title mb-0 fw-semibold">Form Barang Keluar</h5>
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

                <form action="{{ route('transaksi.store-barang-keluar') }}" method="POST" id="barangKeluarForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_keluar" class="form-label">Tanggal Keluar <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal_keluar') is-invalid @enderror"
                                   id="tanggal_keluar" name="tanggal_keluar" value="{{ old('tanggal_keluar', date('Y-m-d')) }}" required>
                            @error('tanggal_keluar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="barang_id" class="form-label">Barang <span class="text-danger">*</span></label>
                            <select class="form-select @error('barang_id') is-invalid @enderror"
                                    id="barang_id" name="barang_id" required>
                                <option value="">Pilih Barang</option>
                                @foreach($barangs as $barang)
                                    <option value="{{ $barang->id }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}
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
                                   id="jumlah" name="jumlah" value="{{ old('jumlah') }}" min="1" required>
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
                                   id="tujuan_penggunaan" name="tujuan_penggunaan" value="{{ old('tujuan_penggunaan') }}"
                                   placeholder="Contoh: Rawat Inap, Operasi, dll" required>
                            @error('tujuan_penggunaan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="petugas" class="form-label">Petugas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('petugas') is-invalid @enderror"
                                   id="petugas" name="petugas" value="{{ old('petugas', auth()->user()->name) }}" required>
                            @error('petugas')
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
                        <a href="{{ route('transaksi.barang-keluar') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-danger" id="submitBtn">
                            <i class="fas fa-save me-2"></i>
                            Simpan Barang Keluar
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
                <p class="text-muted">Pastikan semua informasi sudah benar sebelum menyimpan.</p>
                <p class="text-muted">Stok barang akan otomatis berkurang setelah transaksi disimpan.</p>
                <p class="text-muted">Pastikan stok mencukupi sebelum melakukan transaksi keluar.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('barangKeluarForm');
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
            stokTersedia.textContent = selectedOption.dataset.stok;

            // Set max value for jumlah input
            jumlahInput.max = selectedOption.dataset.stok;
        } else {
            kodeBarang.value = '';
            namaBarang.value = '';
            satuan.value = '';
            stokTersedia.textContent = '-';
            jumlahInput.max = '';
        }
    });

    // Validate jumlah input
    jumlahInput.addEventListener('input', function() {
        const maxStok = parseInt(barangSelect.options[barangSelect.selectedIndex].dataset.stok);
        const inputJumlah = parseInt(this.value);

        if (inputJumlah > maxStok) {
            this.setCustomValidity(`Jumlah tidak boleh melebihi stok tersedia (${maxStok})`);
        } else {
            this.setCustomValidity('');
        }
    });
});
</script>
@endsection
