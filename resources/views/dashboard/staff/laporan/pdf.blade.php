<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            color: #666;
        }
        .header p {
            margin: 5px 0;
            font-size: 12px;
            color: #888;
        }
        .stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .stat-item {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            text-align: center;
            min-width: 120px;
            margin: 5px;
        }
        .stat-item h3 {
            margin: 0 0 5px 0;
            font-size: 18px;
            color: #333;
        }
        .stat-item p {
            margin: 0;
            font-size: 11px;
            color: #666;
        }
        .section {
            margin-bottom: 30px;
        }
        .section h3 {
            background: #007bff;
            color: white;
            padding: 10px;
            margin: 0 0 15px 0;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            font-size: 11px;
        }
        td {
            font-size: 10px;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
        .badge-primary {
            background-color: #007bff;
            color: white;
        }
        .badge-warning {
            background-color: #ffc107;
            color: black;
        }
        .badge-info {
            background-color: #17a2b8;
            color: white;
        }
        .badge-secondary {
            background-color: #6c757d;
            color: white;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .page-break {
            page-break-before: always;
        }
        .footer {
            position: fixed;
            bottom: 20px;
            left: 20px;
            right: 20px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN TRANSAKSI BARANG</h1>
        <h2>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</h2>
        <p>Dibuat oleh: {{ $user->name }} | Tanggal Export: {{ $exportDate }}</p>
    </div>

    <!-- Statistics -->
    <div class="stats">
        <div class="stat-item">
            <h3>{{ $stats['total_transaksi'] }}</h3>
            <p>Total Transaksi</p>
        </div>
        <div class="stat-item">
            <h3>{{ $stats['total_masuk'] }}</h3>
            <p>Barang Masuk</p>
        </div>
        <div class="stat-item">
            <h3>{{ $stats['total_keluar'] }}</h3>
            <p>Barang Keluar</p>
        </div>
        <div class="stat-item">
            <h3>Rp {{ number_format($stats['total_nilai_masuk'], 0, ',', '.') }}</h3>
            <p>Nilai Masuk</p>
        </div>
        <div class="stat-item">
            <h3>Rp {{ number_format($stats['total_nilai_keluar'], 0, ',', '.') }}</h3>
            <p>Nilai Keluar</p>
        </div>
    </div>

    <!-- Top Barang -->
    @if($topBarang->count() > 0)
    <div class="section">
        <h3>Top 10 Barang Terbanyak Ditransaksikan</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kode</th>
                    <th>Kategori</th>
                    <th>Jumlah Transaksi</th>
                    <th>Total Jumlah</th>
                    <th>Stok Saat Ini</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topBarang as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item['barang']->nama_barang }}</td>
                    <td>{{ $item['barang']->kode_barang }}</td>
                    <td><span class="badge badge-secondary">{{ $item['barang']->kategori }}</span></td>
                    <td class="text-center"><span class="badge badge-primary">{{ $item['count'] }}</span></td>
                    <td class="text-center"><span class="badge badge-info">{{ $item['total_jumlah'] }} {{ $item['barang']->satuan }}</span></td>
                    <td class="text-center">
                        <span class="badge {{ $item['barang']->stok_sekarang < 20 ? 'badge-warning' : 'badge-success' }}">
                            {{ $item['barang']->stok_sekarang }} {{ $item['barang']->satuan }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="page-break"></div>

    <!-- Transaction Details -->
    <div class="section">
        <h3>Detail Transaksi</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kode</th>
                    <th>Jenis</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Supplier</th>
                    <th>Petugas</th>
                    <th>Status</th>
                    <th>Permintaan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksis as $index => $transaksi)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $transaksi->tanggal_transaksi_formatted }}</td>
                    <td>{{ $transaksi->kode_transaksi }}</td>
                    <td>
                        @if($transaksi->jenis_transaksi == 'Barang Masuk')
                            <span class="badge badge-success">{{ $transaksi->jenis_transaksi }}</span>
                        @else
                            <span class="badge badge-danger">{{ $transaksi->jenis_transaksi }}</span>
                        @endif
                    </td>
                    <td>
                        <div>
                            <strong>{{ $transaksi->barang->nama_barang }}</strong><br>
                            <small>{{ $transaksi->barang->kode_barang }}</small>
                        </div>
                    </td>
                    <td class="text-center">
                        @if($transaksi->jenis_transaksi == 'Barang Masuk')
                            <span class="badge badge-success">+{{ $transaksi->jumlah }}</span>
                        @else
                            <span class="badge badge-danger">-{{ $transaksi->jumlah }}</span>
                        @endif
                    </td>
                    <td>{{ $transaksi->supplier ? $transaksi->supplier->nama_supplier : '-' }}</td>
                    <td>{{ $transaksi->user->name }}</td>
                    <td>
                        @if($transaksi->status == 'Approved')
                            <span class="badge badge-success">{{ $transaksi->status }}</span>
                        @elseif($transaksi->status == 'Pending')
                            <span class="badge badge-warning">{{ $transaksi->status }}</span>
                        @else
                            <span class="badge badge-danger">{{ $transaksi->status }}</span>
                        @endif
                    </td>
                    <td>
                        @if($transaksi->permintaanBarang)
                            <span class="badge badge-info">{{ $transaksi->permintaanBarang->kode_permintaan }}</span>
                        @else
                            Manual
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Summary -->
    <div class="section">
        <h3>Ringkasan</h3>
        <table>
            <tbody>
                <tr>
                    <td><strong>Total Transaksi</strong></td>
                    <td class="text-right"><strong>{{ $stats['total_transaksi'] }}</strong></td>
                </tr>
                <tr>
                    <td>Barang Masuk</td>
                    <td class="text-right">{{ $stats['total_masuk'] }}</td>
                </tr>
                <tr>
                    <td>Barang Keluar</td>
                    <td class="text-right">{{ $stats['total_keluar'] }}</td>
                </tr>
                <tr>
                    <td>Total Nilai Masuk</td>
                    <td class="text-right">Rp {{ number_format($stats['total_nilai_masuk'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Total Nilai Keluar</td>
                    <td class="text-right">Rp {{ number_format($stats['total_nilai_keluar'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td><strong>Selisih Nilai</strong></td>
                    <td class="text-right">
                        <strong>
                            Rp {{ number_format($stats['total_nilai_masuk'] - $stats['total_nilai_keluar'], 0, ',', '.') }}
                        </strong>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="footer">
        Laporan ini dibuat secara otomatis oleh sistem pada {{ $exportDate }}
    </div>
</body>
</html>
