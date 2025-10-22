<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barangData = [
            [
                'kode_barang' => 'BRG001',
                'nama_barang' => 'Masker Bedah',
                'kategori' => 'Alat Medis',
                'satuan' => 'Box',
                'stok_awal' => 100,
                'stok_sekarang' => 85,
                'lokasi_penyimpanan' => 'Gudang A',
                'keterangan' => 'Masker bedah sekali pakai',
                'tanggal_kadaluarsa' => '2025-12-31',
                'harga_beli' => 150000.00,
            ],
            [
                'kode_barang' => 'BRG002',
                'nama_barang' => 'Hand Sanitizer',
                'kategori' => 'Kebersihan',
                'satuan' => 'Botol',
                'stok_awal' => 50,
                'stok_sekarang' => 12,
                'lokasi_penyimpanan' => 'Gudang B',
                'keterangan' => 'Hand sanitizer 70% alkohol',
                'tanggal_kadaluarsa' => '2025-06-15',
                'harga_beli' => 25000.00,
            ],
            [
                'kode_barang' => 'BRG003',
                'nama_barang' => 'Sarung Tangan Latex',
                'kategori' => 'Alat Medis',
                'satuan' => 'Box',
                'stok_awal' => 200,
                'stok_sekarang' => 150,
                'lokasi_penyimpanan' => 'Gudang A',
                'keterangan' => 'Sarung tangan latex ukuran M',
                'tanggal_kadaluarsa' => '2026-03-20',
                'harga_beli' => 120000.00,
            ],
            [
                'kode_barang' => 'BRG004',
                'nama_barang' => 'Alkohol 70%',
                'kategori' => 'Kebersihan',
                'satuan' => 'Liter',
                'stok_awal' => 30,
                'stok_sekarang' => 5,
                'lokasi_penyimpanan' => 'Gudang B',
                'keterangan' => 'Alkohol untuk disinfektan',
                'tanggal_kadaluarsa' => '2025-04-10',
                'harga_beli' => 45000.00,
            ],
            [
                'kode_barang' => 'BRG005',
                'nama_barang' => 'Kapas Steril',
                'kategori' => 'Alat Medis',
                'satuan' => 'Pak',
                'stok_awal' => 80,
                'stok_sekarang' => 45,
                'lokasi_penyimpanan' => 'Gudang A',
                'keterangan' => 'Kapas steril untuk perawatan',
                'tanggal_kadaluarsa' => '2025-11-30',
                'harga_beli' => 35000.00,
            ]
        ];

        foreach ($barangData as $data) {
            Barang::create($data);
        }
    }
}
