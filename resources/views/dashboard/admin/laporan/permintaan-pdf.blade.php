<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Permintaan Barang</title>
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
        .status-pending { color: #6c757d; }
        .status-approved { color: #28a745; }
        .status-rejected { color: #dc3545; }
        .status-partial { color: #17a2b8; }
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
        <h1>Laporan Permintaan Barang</h1>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
        @if($status)
        <p>Status: {{ $status }}</p>
        @endif
        <p>Tanggal Export: {{ $exportDate }}</p>
    </div>

    <div class="stats">
        <div class="stat-item">
            <div class="stat-number">{{ $stats['total'] }}</div>
            <div class="stat-label">Total</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $stats['pending'] }}</div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $stats['approved'] }}</div>
            <div class="stat-label">Disetujui</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $stats['rejected'] }}</div>
            <div class="stat-label">Ditolak</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $stats['partial'] }}</div>
            <div class="stat-label">Disetujui Sebagian</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kode Permintaan</th>
                <th>Nama Barang</th>
                <th>Jumlah Diminta</th>
                <th>Prioritas</th>
                <th>Status</th>
                <th>Staff</th>
                <th>Tujuan Penggunaan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($permintaan as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($p->tanggal_permintaan)->format('d M Y') }}</td>
                <td>{{ $p->kode_permintaan }}</td>
                <td>{{ $p->barang->nama_barang }}</td>
                <td>{{ $p->jumlah_diminta }} {{ $p->barang->satuan }}</td>
                <td>{{ $p->prioritas }}</td>
                <td class="status-{{ strtolower($p->status) }}">{{ $p->status }}</td>
                <td>{{ $p->user->name ?? '-' }}</td>
                <td>{{ $p->tujuan_penggunaan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak oleh: {{ $user->name }} pada {{ $exportDate }}</p>
    </div>
</body>
</html>
