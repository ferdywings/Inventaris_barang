<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DataBarangController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransaksiBarangController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PermintaanBarangController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ManajemenPenggunaController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

        // Dashboard routes (protected by auth and role middleware)
        Route::middleware(['auth', 'role:admin_or_staff'])->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            // Profile routes
            Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
            Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        });

    // Staff routes (protected by auth and staff role)
    Route::middleware(['auth', 'role:staff'])->group(function () {
        // Data Barang routes
        Route::get('/data-barang', [DataBarangController::class, 'index'])->name('data-barang.index');
        Route::get('/data-barang/create', [DataBarangController::class, 'create'])->name('data-barang.create');
        Route::post('/data-barang', [DataBarangController::class, 'store'])->name('data-barang.store');
        Route::get('/data-barang/{barang}/edit', [DataBarangController::class, 'edit'])->name('data-barang.edit');
        Route::put('/data-barang/{barang}', [DataBarangController::class, 'update'])->name('data-barang.update');
        Route::delete('/data-barang/{barang}', [DataBarangController::class, 'destroy'])->name('data-barang.destroy');
        Route::post('/data-barang/{barang}/update-stok', [DataBarangController::class, 'updateStok'])->name('data-barang.update-stok');
        Route::post('/data-barang/import', [DataBarangController::class, 'import'])->name('data-barang.import');

        // Supplier routes
        Route::resource('supplier', SupplierController::class);
        Route::get('/supplier/{supplier}/riwayat', [SupplierController::class, 'riwayat'])->name('supplier.riwayat');

        // Transaksi Barang routes
        Route::prefix('transaksi')->name('transaksi.')->group(function () {
            Route::get('/barang-masuk', [TransaksiBarangController::class, 'barangMasuk'])->name('barang-masuk');
            Route::get('/barang-keluar', [TransaksiBarangController::class, 'barangKeluar'])->name('barang-keluar');
            Route::get('/riwayat', [TransaksiBarangController::class, 'riwayat'])->name('riwayat');
            Route::get('/barang-masuk/create', [TransaksiBarangController::class, 'createBarangMasuk'])->name('create-barang-masuk');
            Route::get('/barang-keluar/create', [TransaksiBarangController::class, 'createBarangKeluar'])->name('create-barang-keluar');
            Route::post('/barang-masuk', [TransaksiBarangController::class, 'storeBarangMasuk'])->name('store-barang-masuk');
            Route::post('/barang-keluar', [TransaksiBarangController::class, 'storeBarangKeluar'])->name('store-barang-keluar');
            Route::get('/{transaksi}', [TransaksiBarangController::class, 'show'])->name('show');
            Route::get('/{transaksi}/edit', [TransaksiBarangController::class, 'edit'])->name('edit');
            Route::put('/{transaksi}', [TransaksiBarangController::class, 'update'])->name('update');
            Route::put('/{transaksi}/status', [TransaksiBarangController::class, 'updateStatus'])->name('update-status');
            Route::delete('/{transaksi}', [TransaksiBarangController::class, 'destroy'])->name('destroy');
        });

        // Permintaan Barang routes
        Route::resource('permintaan', PermintaanBarangController::class);

        // Laporan routes
        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/', [LaporanController::class, 'index'])->name('index');
            Route::get('/summary', [LaporanController::class, 'summary'])->name('summary');
            Route::get('/export/excel', [LaporanController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [LaporanController::class, 'exportPdf'])->name('export.pdf');
        });
    });

    // Admin routes (protected by auth and admin role)
    Route::middleware(['auth', 'role:admin'])->group(function () {
        // Admin Permintaan Barang routes
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/permintaan', [PermintaanBarangController::class, 'adminIndex'])->name('permintaan.index');
            Route::get('/permintaan/{permintaan}', [PermintaanBarangController::class, 'adminShow'])->name('permintaan.show');
            Route::post('/permintaan/{permintaan}/verify', [PermintaanBarangController::class, 'verify'])->name('permintaan.verify');

            // Laporan & Monitoring - Laporan Barang Masuk
            Route::get('/laporan/barang-masuk', [LaporanController::class, 'barangMasukAdmin'])->name('laporan.barang-masuk');
            // Laporan & Monitoring - Export Barang Masuk
            Route::get('/laporan/barang-masuk/export/excel', [LaporanController::class, 'exportBarangMasukExcel'])->name('laporan.barang-masuk.export.excel');
            Route::get('/laporan/barang-masuk/export/pdf', [LaporanController::class, 'exportBarangMasukPdf'])->name('laporan.barang-masuk.export.pdf');
            // Laporan & Monitoring - Laporan Barang Keluar
            Route::get('/laporan/barang-keluar', [LaporanController::class, 'barangKeluarAdmin'])->name('laporan.barang-keluar');
            // Laporan & Monitoring - Export Barang Keluar
            Route::get('/laporan/barang-keluar/export/excel', [LaporanController::class, 'exportBarangKeluarExcel'])->name('laporan.barang-keluar.export.excel');
            Route::get('/laporan/barang-keluar/export/pdf', [LaporanController::class, 'exportBarangKeluarPdf'])->name('laporan.barang-keluar.export.pdf');
            // Laporan & Monitoring - Laporan Permintaan Barang
            Route::get('/laporan/permintaan', [LaporanController::class, 'permintaanAdmin'])->name('laporan.permintaan');
            // Laporan & Monitoring - Export Permintaan Barang
            Route::get('/laporan/permintaan/export/excel', [LaporanController::class, 'exportPermintaanExcel'])->name('laporan.permintaan.export.excel');
            Route::get('/laporan/permintaan/export/pdf', [LaporanController::class, 'exportPermintaanPdf'])->name('laporan.permintaan.export.pdf');
            // Laporan & Monitoring - Laporan Kadaluarsa & Stok Menipis
            Route::get('/laporan/kadaluarsa-stok', [LaporanController::class, 'kadaluarsaStokAdmin'])->name('laporan.kadaluarsa-stok');
            // Laporan & Monitoring - Export Kadaluarsa & Stok Menipis
            Route::get('/laporan/kadaluarsa-stok/export/excel', [LaporanController::class, 'exportKadaluarsaStokExcel'])->name('laporan.kadaluarsa-stok.export.excel');
            Route::get('/laporan/kadaluarsa-stok/export/pdf', [LaporanController::class, 'exportKadaluarsaStokPdf'])->name('laporan.kadaluarsa-stok.export.pdf');

            // Monitoring Stok
            Route::get('/monitoring/stok', [LaporanController::class, 'monitoringStokAdmin'])->name('monitoring.stok');

            // Manajemen Pengguna
            Route::get('/manajemen/pengguna', [ManajemenPenggunaController::class, 'index'])->name('manajemen.pengguna');
            Route::get('/manajemen/pengguna/create', [ManajemenPenggunaController::class, 'create'])->name('manajemen.pengguna.create');
            Route::post('/manajemen/pengguna', [ManajemenPenggunaController::class, 'store'])->name('manajemen.pengguna.store');
            Route::get('/manajemen/pengguna/{user}/edit', [ManajemenPenggunaController::class, 'edit'])->name('manajemen.pengguna.edit');
            Route::put('/manajemen/pengguna/{user}', [ManajemenPenggunaController::class, 'update'])->name('manajemen.pengguna.update');
            Route::delete('/manajemen/pengguna/{user}', [ManajemenPenggunaController::class, 'destroy'])->name('manajemen.pengguna.destroy');

            // Laporan & Monitoring - Export (admin)
            Route::get('/laporan/export/excel', [LaporanController::class, 'exportExcel'])->name('laporan.export.excel');
            Route::get('/laporan/export/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
        });
    });

    // Test route for import debugging
    Route::get('/test-import', function() {
        return response()->json([
            'message' => 'Test route working',
            'timestamp' => now()
        ]);
    });

    // Test import without authentication
    Route::post('/test-import-csv', function(\Illuminate\Http\Request $request) {
        try {
            $file = $request->file('excel_file');
            if (!$file) {
                return response()->json(['error' => 'No file uploaded']);
            }

            $data = [];
            $handle = fopen($file->getPathname(), 'r');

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

            return response()->json([
                'success' => true,
                'data_count' => count($data),
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    });

    // Test supplier delete
    Route::delete('/test-supplier-delete/{id}', function($id) {
        try {
            $supplier = \App\Models\Supplier::find($id);
            if (!$supplier) {
                return response()->json([
                    'success' => false,
                    'message' => 'Supplier tidak ditemukan'
                ], 404);
            }

            $namaSupplier = $supplier->nama_supplier;
            $supplier->delete();

            return response()->json([
                'success' => true,
                'message' => 'Supplier "' . $namaSupplier . '" berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    });
