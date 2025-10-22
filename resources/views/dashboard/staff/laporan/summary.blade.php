@extends('dashboard.staff-layout')

@section('title', 'Ringkasan Laporan')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-semibold text-dark">Ringkasan Laporan Transaksi</h4>
                <p class="text-muted mb-0">Analisis dan visualisasi data transaksi mingguan.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('laporan.index', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Kembali
                </a>
                <div class="btn-group">
                    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-download me-2"></i>
                        Export
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="{{ route('laporan.export.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}">
                                <i class="fas fa-file-excel me-2 text-success"></i>
                                Export Excel
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('laporan.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}">
                                <i class="fas fa-file-pdf me-2 text-danger"></i>
                                Export PDF
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('laporan.summary') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-2"></i>
                            Filter Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Weekly Chart -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Grafik Transaksi Harian</h5>
            </div>
            <div class="card-body">
                <canvas id="weeklyChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Category Breakdown -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Transaksi per Kategori</h5>
            </div>
            <div class="card-body">
                @if($categoryData->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th>Total</th>
                                    <th>Masuk</th>
                                    <th>Keluar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categoryData as $category)
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary">{{ $category['category'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $category['count'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">{{ $category['masuk'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger">{{ $category['keluar'] }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info text-center mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Tidak ada data kategori untuk periode ini.
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Pie Chart Kategori</h5>
            </div>
            <div class="card-body">
                <canvas id="categoryChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Daily Breakdown -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Rincian Harian</h5>
            </div>
            <div class="card-body">
                @if(count($weeklyData) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Barang Masuk</th>
                                    <th>Barang Keluar</th>
                                    <th>Total Transaksi</th>
                                    <th>Trend</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($weeklyData as $day)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">{{ $day['date'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">{{ $day['masuk'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger">{{ $day['keluar'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $day['total'] }}</span>
                                    </td>
                                    <td>
                                        @if($day['total'] > 0)
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                     style="width: {{ $day['masuk'] > 0 ? ($day['masuk'] / $day['total']) * 100 : 0 }}%">
                                                    {{ $day['masuk'] }}
                                                </div>
                                                <div class="progress-bar bg-danger" role="progressbar"
                                                     style="width: {{ $day['keluar'] > 0 ? ($day['keluar'] / $day['total']) * 100 : 0 }}%">
                                                    {{ $day['keluar'] }}
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">Tidak ada transaksi</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info text-center mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Tidak ada data untuk periode yang dipilih.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Weekly Chart
    const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
    const weeklyData = @json($weeklyData);

    new Chart(weeklyCtx, {
        type: 'line',
        data: {
            labels: weeklyData.map(item => item.date),
            datasets: [
                {
                    label: 'Barang Masuk',
                    data: weeklyData.map(item => item.masuk),
                    borderColor: 'rgb(40, 167, 69)',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Barang Keluar',
                    data: weeklyData.map(item => item.keluar),
                    borderColor: 'rgb(220, 53, 69)',
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Total Transaksi',
                    data: weeklyData.map(item => item.total),
                    borderColor: 'rgb(13, 110, 253)',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Grafik Transaksi Harian'
                }
            }
        }
    });

    // Category Chart
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    const categoryData = @json($categoryData);

    new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: categoryData.map(item => item.category),
            datasets: [{
                data: categoryData.map(item => item.count),
                backgroundColor: [
                    'rgba(255, 99, 132, 0.8)',
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(255, 205, 86, 0.8)',
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(153, 102, 255, 0.8)',
                    'rgba(255, 159, 64, 0.8)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 205, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                title: {
                    display: true,
                    text: 'Distribusi Transaksi per Kategori'
                }
            }
        }
    });
});
</script>
@endsection
