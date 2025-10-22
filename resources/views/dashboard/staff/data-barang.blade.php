@extends('dashboard.staff-layout')

@section('title', 'Data Barang')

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

@if (session('import_errors') && count(session('import_errors')) > 0)
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-warning">
            <h6 class="alert-heading">Import Errors:</h6>
            <ul class="mb-0">
                @foreach(session('import_errors') as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endif

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-semibold text-dark">Data Barang</h4>
                <p class="text-muted mb-0">Kelola inventori barang dan stok</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="fas fa-file-import me-2"></i>
                    Import Excel
                </button>
                <a href="{{ route('data-barang.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    Tambah Barang
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Filter Data</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('data-barang.index') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="kategori_filter" class="form-label">Kategori</label>
                            <select class="form-select" id="kategori_filter" name="kategori">
                                <option value="">Semua Kategori</option>
                                <option value="Alat Medis" {{ request('kategori') == 'Alat Medis' ? 'selected' : '' }}>Alat Medis</option>
                                <option value="Kebersihan" {{ request('kategori') == 'Kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                                <option value="Obat-obatan" {{ request('kategori') == 'Obat-obatan' ? 'selected' : '' }}>Obat-obatan</option>
                                <option value="Perlengkapan" {{ request('kategori') == 'Perlengkapan' ? 'selected' : '' }}>Perlengkapan</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="lokasi_filter" class="form-label">Lokasi</label>
                            <select class="form-select" id="lokasi_filter" name="lokasi">
                                <option value="">Semua Lokasi</option>
                                <option value="Gudang A" {{ request('lokasi') == 'Gudang A' ? 'selected' : '' }}>Gudang A</option>
                                <option value="Gudang B" {{ request('lokasi') == 'Gudang B' ? 'selected' : '' }}>Gudang B</option>
                                <option value="Gudang C" {{ request('lokasi') == 'Gudang C' ? 'selected' : '' }}>Gudang C</option>
                                <option value="Ruang Penyimpanan" {{ request('lokasi') == 'Ruang Penyimpanan' ? 'selected' : '' }}>Ruang Penyimpanan</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="status_stok_filter" class="form-label">Status Stok</label>
                            <select class="form-select" id="status_stok_filter" name="status_stok">
                                <option value="">Semua Status</option>
                                <option value="aman" {{ request('status_stok') == 'aman' ? 'selected' : '' }}>Stok Aman</option>
                                <option value="menipis" {{ request('status_stok') == 'menipis' ? 'selected' : '' }}>Stok Menipis</option>
                                <option value="habis" {{ request('status_stok') == 'habis' ? 'selected' : '' }}>Stok Habis</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="search" class="form-label">Cari</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="search" name="search" placeholder="Nama atau kode barang..." value="{{ request('search') }}">
                                <button class="btn btn-outline-secondary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-filter me-2"></i>
                                Terapkan Filter
                            </button>
                            <a href="{{ route('data-barang.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>
                                Reset Filter
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Tabs Navigation -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <ul class="nav nav-tabs card-header-tabs" id="barangTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="daftar-tab" data-bs-toggle="tab" data-bs-target="#daftar" type="button" role="tab" aria-controls="daftar" aria-selected="true">
                            <i class="fas fa-list me-2"></i>
                            Daftar Barang
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="stok-tab" data-bs-toggle="tab" data-bs-target="#stok" type="button" role="tab" aria-controls="stok" aria-selected="false">
                            <i class="fas fa-boxes me-2"></i>
                            Stok Barang
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="kadaluarsa-tab" data-bs-toggle="tab" data-bs-target="#kadaluarsa" type="button" role="tab" aria-controls="kadaluarsa" aria-selected="false">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Barang Kadaluarsa
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="barangTabsContent">
                    <!-- Daftar Barang Tab -->
                    <div class="tab-pane fade show active" id="daftar" role="tabpanel" aria-labelledby="daftar-tab">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Kode Barang</th>
                                        <th>Nama Barang</th>
                                        <th>Kategori</th>
                                        <th>Satuan</th>
                                        <th>Stok Awal</th>
                                        <th>Stok Sekarang</th>
                                        <th>Lokasi Penyimpanan</th>
                                        <th>Keterangan</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($daftarBarang as $barang)
                                    <tr>
                                        <td>
                                            <span class="fw-semibold text-primary">{{ $barang->kode_barang }}</span>
                                        </td>
                                        <td>{{ $barang->nama_barang }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark">{{ $barang->kategori }}</span>
                                        </td>
                                        <td>{{ $barang->satuan }}</td>
                                        <td>{{ $barang->stok_awal }}</td>
                                        <td>
                                            <span class="fw-semibold {{ $barang->stok_sekarang < 20 ? 'text-danger' : 'text-success' }}">
                                                {{ $barang->stok_sekarang }}
                                            </span>
                                        </td>
                                        <td>{{ $barang->lokasi_penyimpanan }}</td>
                                        <td>{{ $barang->keterangan }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button class="btn btn-outline-primary" title="Edit" data-barang-id="{{ $barang->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-outline-info" title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-outline-danger" title="Hapus" data-barang-id="{{ $barang->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Stok Barang Tab -->
                    <div class="tab-pane fade" id="stok" role="tabpanel" aria-labelledby="stok-tab">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Kode Barang</th>
                                        <th>Nama Barang</th>
                                        <th>Kategori</th>
                                        <th>Stok Awal</th>
                                        <th>Stok Sekarang</th>
                                        <th>Status Stok</th>
                                        <th>Lokasi Penyimpanan</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stokBarang as $barang)
                                    <tr>
                                        <td>
                                            <span class="fw-semibold text-primary">{{ $barang->kode_barang }}</span>
                                        </td>
                                        <td>{{ $barang->nama_barang }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark">{{ $barang->kategori }}</span>
                                        </td>
                                        <td>{{ $barang->stok_awal }}</td>
                                        <td>
                                            <span class="fw-semibold {{ $barang->stok_sekarang < 20 ? 'text-danger' : 'text-success' }}">
                                                {{ $barang->stok_sekarang }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($barang->stok_sekarang < 10)
                                                <span class="badge bg-danger">Stok Habis</span>
                                            @elseif($barang->stok_sekarang < 20)
                                                <span class="badge bg-warning">Stok Menipis</span>
                                            @else
                                                <span class="badge bg-success">Stok Aman</span>
                                            @endif
                                        </td>
                                        <td>{{ $barang->lokasi_penyimpanan }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button class="btn btn-outline-success" title="Tambah Stok" data-barang-id="{{ $barang->id }}">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                                <button class="btn btn-outline-warning" title="Kurangi Stok" data-barang-id="{{ $barang->id }}">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Barang Kadaluarsa Tab -->
                    <div class="tab-pane fade" id="kadaluarsa" role="tabpanel" aria-labelledby="kadaluarsa-tab">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Kode Barang</th>
                                        <th>Nama Barang</th>
                                        <th>Kategori</th>
                                        <th>Stok Sekarang</th>
                                        <th>Tanggal Kadaluarsa</th>
                                        <th>Status</th>
                                        <th>Lokasi Penyimpanan</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($barangKadaluarsa as $barang)
                                    <tr>
                                        <td>
                                            <span class="fw-semibold text-primary">{{ $barang->kode_barang }}</span>
                                        </td>
                                        <td>{{ $barang->nama_barang }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark">{{ $barang->kategori }}</span>
                                        </td>
                                        <td>{{ $barang->stok_sekarang }}</td>
                                        <td>{{ $barang->tanggal_kadaluarsa_formatted }}</td>
                                        <td>
                                            @if($barang->status_kadaluarsa === 'Kadaluarsa')
                                                <span class="badge bg-danger">Kadaluarsa</span>
                                            @elseif($barang->status_kadaluarsa === 'Hampir Kadaluarsa')
                                                <span class="badge bg-warning">Hampir Kadaluarsa</span>
                                            @else
                                                <span class="badge bg-success">Aman</span>
                                            @endif
                                        </td>
                                        <td>{{ $barang->lokasi_penyimpanan }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button class="btn btn-outline-danger" title="Hapus" data-barang-id="{{ $barang->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                <button class="btn btn-outline-warning" title="Pindah">
                                                    <i class="fas fa-exchange-alt"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importModalLabel">
                    <i class="fas fa-file-import me-2"></i>
                    Import Data Barang dari Excel
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Format Excel yang Diperlukan:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Kolom A: Kode Barang</li>
                        <li>Kolom B: Nama Barang</li>
                        <li>Kolom C: Kategori</li>
                        <li>Kolom D: Satuan</li>
                        <li>Kolom E: Stok Awal</li>
                        <li>Kolom F: Lokasi Penyimpanan</li>
                        <li>Kolom G: Tanggal Kadaluarsa (YYYY-MM-DD)</li>
                        <li>Kolom H: Harga Beli (opsional)</li>
                        <li>Kolom I: Keterangan (opsional)</li>
                    </ul>
                </div>

                <form action="{{ route('data-barang.import') }}" method="POST" enctype="multipart/form-data" id="importForm">
                    @csrf
                    <div class="mb-3">
                        <label for="excel_file" class="form-label">Pilih File Excel/CSV</label>
                        <input type="file" class="form-control @error('excel_file') is-invalid @enderror" id="excel_file" name="excel_file" accept=".xlsx,.xls,.csv" required>
                        @error('excel_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Format file: .xlsx, .xls, atau .csv (Maksimal 2MB)</div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="skip_duplicates" name="skip_duplicates" checked>
                            <label class="form-check-label" for="skip_duplicates">
                                Skip data duplikat (berdasarkan kode barang)
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="importForm" class="btn btn-primary">
                    <i class="fas fa-upload me-2"></i>
                    Import Data
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Debug import form
    const importForm = document.getElementById('importForm');
    if (importForm) {
        importForm.addEventListener('submit', function(e) {
            console.log('Import form submitted');
            console.log('Form data:', new FormData(this));

            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Importing...';
            submitBtn.disabled = true;
        });
    }

    // Handle edit buttons
    document.querySelectorAll('.btn-outline-primary[title="Edit"]').forEach(button => {
        button.addEventListener('click', function() {
            const barangId = this.getAttribute('data-barang-id');
            if (barangId) {
                window.location.href = `/data-barang/${barangId}/edit`;
            } else {
                alert('ID barang tidak ditemukan!');
            }
        });
    });

    // Handle detail buttons
    document.querySelectorAll('.btn-outline-info[title="Detail"]').forEach(button => {
        button.addEventListener('click', function() {
            const row = this.closest('tr');
            const kodeBarang = row.querySelector('td:first-child span').textContent;
            const namaBarang = row.querySelector('td:nth-child(2)').textContent;
            const kategori = row.querySelector('td:nth-child(3) span').textContent;
            const stokSekarang = row.querySelector('td:nth-child(6) span').textContent;

            alert('Detail Barang:\n\n' +
                  'Kode: ' + kodeBarang + '\n' +
                  'Nama: ' + namaBarang + '\n' +
                  'Kategori: ' + kategori + '\n' +
                  'Stok: ' + stokSekarang);
        });
    });

    // Handle delete buttons
    document.querySelectorAll('.btn-outline-danger[title="Hapus"]').forEach(button => {
        button.addEventListener('click', function() {
            const row = this.closest('tr');
            const kodeBarang = row.querySelector('td:first-child span').textContent;
            const namaBarang = row.querySelector('td:nth-child(2)').textContent;
            const barangId = this.getAttribute('data-barang-id');

            if (confirm('Apakah Anda yakin ingin menghapus barang:\n\n' +
                       'Kode: ' + kodeBarang + '\n' +
                       'Nama: ' + namaBarang + '\n\n' +
                       'Tindakan ini tidak dapat dibatalkan!')) {

                // Show loading state
                const originalContent = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                this.disabled = true;

                // Get CSRF token
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                // Send DELETE request
                fetch(`/data-barang/${barangId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove row from table
                        row.remove();
                        alert(data.message);
                    } else {
                        alert('Error: ' + data.message);
                        // Restore button
                        this.innerHTML = originalContent;
                        this.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus data!');
                    // Restore button
                    this.innerHTML = originalContent;
                    this.disabled = false;
                });
            }
        });
    });

    // Handle tambah stok buttons
    document.querySelectorAll('.btn-outline-success[title="Tambah Stok"]').forEach(button => {
        button.addEventListener('click', function() {
            const row = this.closest('tr');
            const kodeBarang = row.querySelector('td:first-child span').textContent;
            const namaBarang = row.querySelector('td:nth-child(2)').textContent;
            const barangId = this.getAttribute('data-barang-id');

            const jumlah = prompt('Masukkan jumlah stok yang akan ditambahkan untuk:\n\n' +
                                'Kode: ' + kodeBarang + '\n' +
                                'Nama: ' + namaBarang + '\n\n' +
                                'Jumlah:');

            if (jumlah && !isNaN(jumlah) && parseInt(jumlah) > 0) {
                updateStok(barangId, 'tambah', parseInt(jumlah), row);
            }
        });
    });

    // Handle kurangi stok buttons
    document.querySelectorAll('.btn-outline-warning[title="Kurangi Stok"]').forEach(button => {
        button.addEventListener('click', function() {
            const row = this.closest('tr');
            const kodeBarang = row.querySelector('td:first-child span').textContent;
            const namaBarang = row.querySelector('td:nth-child(2)').textContent;
            const stokSekarang = row.querySelector('td:nth-child(5) span').textContent;
            const barangId = this.getAttribute('data-barang-id');

            const jumlah = prompt('Masukkan jumlah stok yang akan dikurangi untuk:\n\n' +
                                'Kode: ' + kodeBarang + '\n' +
                                'Nama: ' + namaBarang + '\n' +
                                'Stok Sekarang: ' + stokSekarang + '\n\n' +
                                'Jumlah:');

            if (jumlah && !isNaN(jumlah) && parseInt(jumlah) > 0) {
                if (parseInt(jumlah) > parseInt(stokSekarang)) {
                    alert('Jumlah pengurangan tidak boleh melebihi stok yang tersedia!');
                } else {
                    updateStok(barangId, 'kurangi', parseInt(jumlah), row);
                }
            }
        });
    });

    // Function to update stok via AJAX
    function updateStok(barangId, action, jumlah, row) {
        // Show loading state
        const button = row.querySelector(`[data-barang-id="${barangId}"]`);
        const originalContent = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;

        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Send POST request
        fetch(`/data-barang/${barangId}/update-stok`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                action: action,
                jumlah: jumlah
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update stok display in all tabs
                updateStokDisplay(barangId, data.stok_sekarang);
                alert(data.message);
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengupdate stok!');
        })
        .finally(() => {
            // Restore button
            button.innerHTML = originalContent;
            button.disabled = false;
        });
    }

    // Function to update stok display in all tabs
    function updateStokDisplay(barangId, newStok) {
        // Update in all tables
        document.querySelectorAll(`[data-barang-id="${barangId}"]`).forEach(button => {
            const row = button.closest('tr');
            const stokCell = row.querySelector('td:nth-child(5) span, td:nth-child(6) span');
            if (stokCell) {
                stokCell.textContent = newStok;

                // Update color based on stok
                if (newStok < 20) {
                    stokCell.className = 'fw-semibold text-danger';
                } else {
                    stokCell.className = 'fw-semibold text-success';
                }
            }

            // Update status badge if exists
            const statusCell = row.querySelector('td:nth-child(6) span.badge');
            if (statusCell) {
                if (newStok < 10) {
                    statusCell.className = 'badge bg-danger';
                    statusCell.textContent = 'Stok Habis';
                } else if (newStok < 20) {
                    statusCell.className = 'badge bg-warning';
                    statusCell.textContent = 'Stok Menipis';
                } else {
                    statusCell.className = 'badge bg-success';
                    statusCell.textContent = 'Stok Aman';
                }
            }
        });
    }

    // Handle pindah buttons (for kadaluarsa tab)
    document.querySelectorAll('.btn-outline-warning[title="Pindah"]').forEach(button => {
        button.addEventListener('click', function() {
            const row = this.closest('tr');
            const kodeBarang = row.querySelector('td:first-child span').textContent;
            const namaBarang = row.querySelector('td:nth-child(2)').textContent;

            alert('Pindahkan barang kadaluarsa:\n\n' +
                  'Kode: ' + kodeBarang + '\n' +
                  'Nama: ' + namaBarang + '\n\n' +
                  'Fitur pemindahan akan segera tersedia!');
        });
    });

    // Auto-generate kode barang saat mengetik nama barang
    const namaBarangInput = document.getElementById('nama_barang');
    const kodeBarangInput = document.getElementById('kode_barang');

    if (namaBarangInput && kodeBarangInput) {
        namaBarangInput.addEventListener('input', function() {
            if (!kodeBarangInput.value) {
                const nama = this.value.toLowerCase().replace(/\s+/g, '');
                if (nama.length > 0) {
                    kodeBarangInput.value = 'BRG' + nama.substring(0, 3).toUpperCase() +
                                           String(Math.floor(Math.random() * 1000)).padStart(3, '0');
                }
            }
        });
    }
});
</script>
@endsection
