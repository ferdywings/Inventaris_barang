@extends('dashboard.staff-layout')

@section('title', 'Riwayat Transaksi Supplier')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-semibold text-dark">Riwayat Transaksi</h4>
                <p class="text-muted mb-0">Riwayat transaksi dan pengiriman dari {{ $supplier->nama_supplier }}</p>
            </div>
            <a href="{{ route('supplier.show', $supplier) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali ke Detail
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Riwayat Transaksi & Pengiriman</h5>
            </div>
            <div class="card-body">
                @if(count($riwayatTransaksi) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis Transaksi</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($riwayatTransaksi as $transaksi)
                                <tr>
                                    <td>{{ $transaksi['tanggal'] }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $transaksi['jenis'] }}</span>
                                    </td>
                                    <td>{{ $transaksi['barang'] }}</td>
                                    <td>{{ $transaksi['jumlah'] }}</td>
                                    <td>
                                        <span class="badge {{ $transaksi['status'] == 'Selesai' ? 'bg-success' : 'bg-warning' }}">
                                            {{ $transaksi['status'] }}
                                        </span>
                                    </td>
                                    <td>{{ $transaksi['keterangan'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada riwayat transaksi</h5>
                        <p class="text-muted">Riwayat transaksi akan muncul setelah ada transaksi dengan supplier ini</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Informasi Supplier</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Nama Supplier</h6>
                    <p class="fw-semibold mb-0">{{ $supplier->nama_supplier }}</p>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Kontak</h6>
                    <p class="fw-semibold mb-0">{{ $supplier->nama_kontak }}</p>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Jenis Barang</h6>
                    <span class="badge bg-info">{{ $supplier->jenis_barang }}</span>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Status</h6>
                    <span class="badge {{ $supplier->status == 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                        {{ $supplier->status }}
                    </span>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Kerja Sama Sejak</h6>
                    <p class="fw-semibold mb-0">{{ $supplier->tanggal_kerja_sama_formatted }}</p>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Statistik</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-primary mb-1">{{ count($riwayatTransaksi) }}</h4>
                        <small class="text-muted">Total Transaksi</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success mb-1">{{ count(array_filter($riwayatTransaksi, fn($t) => $t['status'] == 'Selesai')) }}</h4>
                        <small class="text-muted">Selesai</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
