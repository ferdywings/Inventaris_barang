<?php

// Simple script to create Excel file for testing
require_once 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header row
$sheet->setCellValue('A1', 'Kode Barang');
$sheet->setCellValue('B1', 'Nama Barang');
$sheet->setCellValue('C1', 'Kategori');
$sheet->setCellValue('D1', 'Satuan');
$sheet->setCellValue('E1', 'Stok Awal');
$sheet->setCellValue('F1', 'Lokasi Penyimpanan');
$sheet->setCellValue('G1', 'Tanggal Kadaluarsa');
$sheet->setCellValue('H1', 'Harga Beli');
$sheet->setCellValue('I1', 'Keterangan');

// Data rows
$data = [
    ['BRG006', 'Syringe 5ml', 'Alat Medis', 'Pcs', 50, 'Gudang A', '2025-08-15', 5000, 'Syringe sekali pakai 5ml'],
    ['BRG007', 'Betadine', 'Kebersihan', 'Botol', 30, 'Gudang B', '2025-12-20', 25000, 'Antiseptik betadine'],
    ['BRG008', 'Gauze Steril', 'Alat Medis', 'Pak', 100, 'Gudang A', '2025-10-30', 15000, 'Gauze steril untuk luka'],
    ['BRG009', 'Thermometer Digital', 'Alat Medis', 'Pcs', 25, 'Gudang C', '2026-01-15', 75000, 'Thermometer digital'],
    ['BRG010', 'Face Shield', 'Alat Medis', 'Pcs', 200, 'Gudang A', '2025-11-30', 12000, 'Face shield sekali pakai']
];

$row = 2;
foreach ($data as $item) {
    $sheet->setCellValue('A' . $row, $item[0]);
    $sheet->setCellValue('B' . $row, $item[1]);
    $sheet->setCellValue('C' . $row, $item[2]);
    $sheet->setCellValue('D' . $row, $item[3]);
    $sheet->setCellValue('E' . $row, $item[4]);
    $sheet->setCellValue('F' . $row, $item[5]);
    $sheet->setCellValue('G' . $row, $item[6]);
    $sheet->setCellValue('H' . $row, $item[7]);
    $sheet->setCellValue('I' . $row, $item[8]);
    $row++;
}

$writer = new Xlsx($spreadsheet);
$writer->save('sample_import.xlsx');

echo "Excel file created successfully!\n";
