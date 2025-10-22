<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kadaluarsa & Stok Menipis</title>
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
        .section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
            padding: 8px;
            background: #f8f9fa;
            border-left: 4px solid #dc3545;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            font-size: 10px;
        }
        td {
            font-size: 10px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .alert {
            padding: 8px;
            margin-bottom: 10px;
            border-radius: 4px;
            font-size: 10px;
        }
        .alert-warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
        }
        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Kadaluarsa & Stok Menipis</h1>
        <p>Tanggal Export: {{ $exportDate }}</p>
        <p>Filter: Hampir Kadaluarsa (≤30 hari), Minimal Stok: {{ $minimalStok }}</p>
    </div>

    <div class="stats">
        <div class="stat-item">
            <div class="stat-number">{{ $stats['hampir_kadaluarsa'] }}</div>
            <div class="stat-label">Hampir Kadaluarsa</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $stats['sudah_kadaluarsa'] }}</div>
            <div class="stat-label">Sudah Kadaluarsa</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $stats['stok_menipis'] }}</div>
            <div class="stat-label">Stok Menipis</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $stats['total_barang'] }}</div>
            <div class="stat-label">Total Barang</div>
        </div>
    </div>

    <!-- Hampir Kadaluarsa -->
    <div class="section">
        <div class="section-title">⚠️ Barang Hampir Kadaluarsa (≤30 hari)</div>
        @if($barangHampirKadaluarsa->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok Sekarang</th>
                    <th>Satuan</th>
                    <th>Tanggal Kadaluarsa</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barangHampirKadaluarsa as $index => $b)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $b->kode_barang }}</td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>{{ $b->kategori }}</td>
                    <td>{{ $b->stok_sekarang }}</td>
                    <td>{{ $b->satuan }}</td>
                    <td>{{ \Carbon\Carbon::parse($b->tanggal_kadaluarsa)->format('d M Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="alert alert-warning">Tidak ada barang hampir kadaluarsa.</div>
        @endif
    </div>

    <!-- Sudah Kadaluarsa -->
    <div class="section">
        <div class="section-title">🚨 Barang Sudah Kadaluarsa</div>
        @if($barangKadaluarsa->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok Sekarang</th>
                    <th>Satuan</th>
                    <th>Tanggal Kadaluarsa</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barangKadaluarsa as $index => $b)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $b->kode_barang }}</td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>{{ $b->kategori }}</td>
                    <td>{{ $b->stok_sekarang }}</td>
                    <td>{{ $b->satuan }}</td>
                    <td>{{ \Carbon\Carbon::parse($b->tanggal_kadaluarsa)->format('d M Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="alert alert-warning">Tidak ada barang kadaluarsa.</div>
        @endif
    </div>

    <!-- Stok Menipis -->
    <div class="section">
        <div class="section-title">📦 Barang Stok Menipis (≤{{ $minimalStok }})</div>
        @if($barangStokMenipis->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok Sekarang</th>
                    <th>Satuan</th>
                    <th>Lokasi Penyimpanan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barangStokMenipis as $index => $b)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $b->kode_barang }}</td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>{{ $b->kategori }}</td>
                    <td>{{ $b->stok_sekarang }}</td>
                    <td>{{ $b->satuan }}</td>
                    <td>{{ $b->lokasi_penyimpanan }}</td>
                    <td>{{ $b->stok_sekarang == 0 ? 'Habis' : 'Menipis' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="alert alert-warning">Tidak ada barang stok menipis.</div>
        @endif
    </div>

    <div class="footer">
        <p>Dicetak oleh: {{ $user->name }} pada {{ $exportDate }}</p>
    </div>
</body>
</html>
