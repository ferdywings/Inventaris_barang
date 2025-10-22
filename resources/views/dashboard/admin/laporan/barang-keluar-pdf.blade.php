<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Barang Keluar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .stats {
            display: flex;
            justify-content: space-around;
            margin-bottom: 30px;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        .stat-item {
            text-align: center;
        }
        .stat-number {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }
        .stat-label {
            font-size: 10px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Barang Keluar</h1>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
        <p>Tanggal Export: {{ $exportDate }}</p>
    </div>

    <div class="stats">
        <div class="stat-item">
            <div class="stat-number">{{ $stats['total_transaksi'] }}</div>
            <div class="stat-label">Total Transaksi</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $stats['total_jumlah'] }}</div>
            <div class="stat-label">Total Jumlah Keluar</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">Rp {{ number_format($stats['total_nilai'], 0, ',', '.') }}</div>
            <div class="stat-label">Total Nilai</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $stats['jumlah_permintaan'] }}</div>
            <div class="stat-label">Permintaan Terkait</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah Keluar</th>
                <th>Satuan</th>
                <th>Tujuan</th>
                <th>Petugas</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksis as $index => $t)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($t->tanggal_transaksi)->format('d M Y') }}</td>
                <td>{{ $t->barang->kode_barang }}</td>
                <td>{{ $t->barang->nama_barang }}</td>
                <td>{{ $t->jumlah }}</td>
                <td>{{ $t->barang->satuan }}</td>
                <td>{{ $t->tujuan_penggunaan ?? ($t->permintaanBarang->tujuan_penggunaan ?? '-') }}</td>
                <td>{{ $t->user->name ?? '-' }}</td>
                <td>Rp {{ number_format($t->total_harga ?? 0, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak oleh: {{ $user->name }} pada {{ $exportDate }}</p>
    </div>
</body>
</html>
