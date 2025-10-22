@extends('dashboard.staff-layout')

@section('title', 'Buat Permintaan Barang')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-semibold text-dark">Buat Permintaan Barang</h4>
                <p class="text-muted mb-0">Buat permintaan barang baru untuk kebutuhan operasional.</p>
            </div>
            <a href="{{ route('permintaan.index') }}" class="btn btn-outline-secondary">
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
                <h5 class="card-title mb-0 fw-semibold">Form Permintaan Barang</h5>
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

                <form action="{{ route('permintaan.store') }}" method="POST" id="createPermintaanForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="barang_id" class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                            <select class="form-select @error('barang_id') is-invalid @enderror" id="barang_id" name="barang_id" required>
                                <option value="">Pilih Barang</option>
                                @foreach ($barangs as $barang)
                                    <option value="{{ $barang->id }}"
                                        {{ old('barang_id') == $barang->id ? 'selected' : '' }}
                                        data-stok="{{ $barang->stok_sekarang }}"
                                        data-satuan="{{ $barang->satuan }}">
                                        {{ $barang->nama_barang }} ({{ $barang->kode_barang }}) - Stok: {{ $barang->stok_sekarang }} {{ $barang->satuan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('barang_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_diminta" class="form-label">Jumlah Diminta <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('jumlah_diminta') is-invalid @enderror" id="jumlah_diminta" name="jumlah_diminta" value="{{ old('jumlah_diminta') }}" min="1" required>
                            @error('jumlah_diminta')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text" id="stok-info">Pilih barang terlebih dahulu</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tujuan_penggunaan" class="form-label">Tujuan Penggunaan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('tujuan_penggunaan') is-invalid @enderror" id="tujuan_penggunaan" name="tujuan_penggunaan" value="{{ old('tujuan_penggunaan') }}" placeholder="Contoh: Operasi, Rawat Inap, Emergency" required>
                            @error('tujuan_penggunaan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prioritas" class="form-label">Prioritas <span class="text-danger">*</span></label>
                            <select class="form-select @error('prioritas') is-invalid @enderror" id="prioritas" name="prioritas" required>
                                <option value="">Pilih Prioritas</option>
                                <option value="Urgent" {{ old('prioritas') == 'Urgent' ? 'selected' : '' }}>Urgent - Sangat Mendesak</option>
                                <option value="High" {{ old('prioritas') == 'High' ? 'selected' : '' }}>High - Tinggi</option>
                                <option value="Normal" {{ old('prioritas') == 'Normal' ? 'selected' : '' }}>Normal - Normal</option>
                                <option value="Low" {{ old('prioritas') == 'Low' ? 'selected' : '' }}>Low - Rendah</option>
                            </select>
                            @error('prioritas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan Tambahan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" rows="3" placeholder="Masukkan keterangan tambahan jika diperlukan...">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('permintaan.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-paper-plane me-2"></i>
                            Kirim Permintaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Informasi Penting</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h6 class="alert-heading">Proses Permintaan:</h6>
                    <ol class="mb-0">
                        <li>Permintaan akan dikirim ke admin</li>
                        <li>Admin akan memverifikasi permintaan</li>
                        <li>Status akan diperbarui sesuai keputusan admin</li>
                        <li>Stok akan otomatis dikurangi jika disetujui</li>
                    </ol>
                </div>

                <div class="alert alert-warning">
                    <h6 class="alert-heading">Prioritas:</h6>
                    <ul class="mb-0">
                        <li><strong>Urgent:</strong> Emergency, operasi mendesak</li>
                        <li><strong>High:</strong> Kebutuhan penting</li>
                        <li><strong>Normal:</strong> Kebutuhan rutin</li>
                        <li><strong>Low:</strong> Kebutuhan tidak mendesak</li>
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
    const barangSelect = document.getElementById('barang_id');
    const jumlahInput = document.getElementById('jumlah_diminta');
    const stokInfo = document.getElementById('stok-info');

    // Update stok info when barang is selected
    barangSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const stok = selectedOption.dataset.stok;
            const satuan = selectedOption.dataset.satuan;
            stokInfo.textContent = `Stok tersedia: ${stok} ${satuan}`;
            stokInfo.className = 'form-text text-info';

            // Set max value for jumlah input
            jumlahInput.max = stok;
        } else {
            stokInfo.textContent = 'Pilih barang terlebih dahulu';
            stokInfo.className = 'form-text';
        }
    });

    // Validate jumlah input
    jumlahInput.addEventListener('input', function() {
        const selectedOption = barangSelect.options[barangSelect.selectedIndex];
        if (selectedOption.value) {
            const stok = parseInt(selectedOption.dataset.stok);
            const jumlah = parseInt(this.value);

            if (jumlah > stok) {
                this.setCustomValidity(`Jumlah tidak boleh melebihi stok tersedia (${stok})`);
                stokInfo.textContent = `⚠️ Jumlah melebihi stok tersedia!`;
                stokInfo.className = 'form-text text-danger';
            } else {
                this.setCustomValidity('');
                stokInfo.textContent = `Stok tersedia: ${stok} ${selectedOption.dataset.satuan}`;
                stokInfo.className = 'form-text text-info';
            }
        }
    });

    // Form submission
    const form = document.getElementById('createPermintaanForm');
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengirim...';
        submitBtn.disabled = true;
    });
});
</script>
@endsection
