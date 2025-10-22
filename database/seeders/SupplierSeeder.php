<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;
use Carbon\Carbon;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing data to prevent duplicates on re-seeding
        Supplier::truncate();

        $today = Carbon::today();

        Supplier::create([
            'nama_supplier' => 'PT Medika Sejahtera',
            'nama_kontak' => 'Budi Santoso',
            'nomor_telepon' => '081234567890',
            'email' => 'budi@medikasejahtera.com',
            'alamat_lengkap' => 'Jl. Medika Raya No. 123, Jakarta Selatan 12345',
            'jenis_barang' => 'Alat Medis',
            'tanggal_kerja_sama' => $today->subMonths(12)->format('Y-m-d'),
            'keterangan' => 'Supplier utama untuk alat medis berkualitas tinggi',
            'status' => 'Aktif'
        ]);

        Supplier::create([
            'nama_supplier' => 'CV Bersih Jaya',
            'nama_kontak' => 'Siti Aminah',
            'nomor_telepon' => '081234567891',
            'email' => 'siti@bersihjaya.co.id',
            'alamat_lengkap' => 'Jl. Kebersihan No. 456, Bandung 40111',
            'jenis_barang' => 'Kebersihan',
            'tanggal_kerja_sama' => $today->subMonths(8)->format('Y-m-d'),
            'keterangan' => 'Spesialis produk kebersihan dan sanitasi',
            'status' => 'Aktif'
        ]);

        Supplier::create([
            'nama_supplier' => 'PT Farmasi Utama',
            'nama_kontak' => 'Dr. Ahmad Wijaya',
            'nomor_telepon' => '081234567892',
            'email' => 'ahmad@farmasiutama.com',
            'alamat_lengkap' => 'Jl. Farmasi No. 789, Surabaya 60271',
            'jenis_barang' => 'Obat-obatan',
            'tanggal_kerja_sama' => $today->subMonths(18)->format('Y-m-d'),
            'keterangan' => 'Supplier obat-obatan dan suplemen kesehatan',
            'status' => 'Aktif'
        ]);

        Supplier::create([
            'nama_supplier' => 'UD Perlengkapan Medis',
            'nama_kontak' => 'Maya Sari',
            'nomor_telepon' => '081234567893',
            'email' => 'maya@perlengkapanmedis.com',
            'alamat_lengkap' => 'Jl. Perlengkapan No. 321, Yogyakarta 55161',
            'jenis_barang' => 'Perlengkapan',
            'tanggal_kerja_sama' => $today->subMonths(6)->format('Y-m-d'),
            'keterangan' => 'Perlengkapan medis dan alat bantu kesehatan',
            'status' => 'Aktif'
        ]);

        Supplier::create([
            'nama_supplier' => 'PT Nutrisi Sehat',
            'nama_kontak' => 'Rina Melati',
            'nomor_telepon' => '081234567894',
            'email' => 'rina@nutrisisehat.com',
            'alamat_lengkap' => 'Jl. Nutrisi No. 654, Medan 20112',
            'jenis_barang' => 'Makanan & Minuman',
            'tanggal_kerja_sama' => $today->subMonths(3)->format('Y-m-d'),
            'keterangan' => 'Makanan dan minuman sehat untuk pasien',
            'status' => 'Aktif'
        ]);

        Supplier::create([
            'nama_supplier' => 'CV Teknologi Medis',
            'nama_kontak' => 'Eko Prasetyo',
            'nomor_telepon' => '081234567895',
            'email' => 'eko@teknologimedis.com',
            'alamat_lengkap' => 'Jl. Teknologi No. 987, Semarang 50111',
            'jenis_barang' => 'Alat Medis',
            'tanggal_kerja_sama' => $today->subMonths(24)->format('Y-m-d'),
            'keterangan' => 'Alat medis teknologi tinggi dan peralatan canggih',
            'status' => 'Non-Aktif'
        ]);

        Supplier::create([
            'nama_supplier' => 'PT Layanan Kesehatan',
            'nama_kontak' => 'Dewi Kartika',
            'nomor_telepon' => '081234567896',
            'email' => 'dewi@layanankesehatan.com',
            'alamat_lengkap' => 'Jl. Layanan No. 147, Makassar 90231',
            'jenis_barang' => 'Lainnya',
            'tanggal_kerja_sama' => $today->subMonths(1)->format('Y-m-d'),
            'keterangan' => 'Layanan konsultasi dan support kesehatan',
            'status' => 'Aktif'
        ]);
    }
}
