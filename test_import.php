<?php

// Simple test script for import functionality
require_once 'vendor/autoload.php';

use App\Models\Barang;
use Illuminate\Support\Facades\DB;

// Test CSV reading
$csvFile = 'sample_import.csv';
if (file_exists($csvFile)) {
    echo "Testing CSV file reading...\n";

    $data = [];
    $handle = fopen($csvFile, 'r');

    // Skip header row
    fgetcsv($handle);

    while (($row = fgetcsv($handle)) !== false) {
        if (empty(array_filter($row))) {
            continue;
        }

        if (count($row) >= 7) {
            $data[] = [
                'kode_barang' => trim($row[0] ?? ''),
                'nama_barang' => trim($row[1] ?? ''),
                'kategori' => trim($row[2] ?? ''),
                'satuan' => trim($row[3] ?? ''),
                'stok_awal' => trim($row[4] ?? ''),
                'lokasi_penyimpanan' => trim($row[5] ?? ''),
                'tanggal_kadaluarsa' => trim($row[6] ?? ''),
                'harga_beli' => isset($row[7]) && !empty($row[7]) ? trim($row[7]) : null,
                'keterangan' => isset($row[8]) && !empty($row[8]) ? trim($row[8]) : null
            ];
        }
    }

    fclose($handle);

    echo "CSV data parsed: " . count($data) . " rows\n";
    print_r($data);
} else {
    echo "CSV file not found\n";
}

// Test database connection
try {
    $barangCount = Barang::count();
    echo "Current barang count in database: " . $barangCount . "\n";
} catch (Exception $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
