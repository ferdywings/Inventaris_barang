<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Barang;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class DataBarangController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Build query with filters
        $query = Barang::query();

        // Apply filters
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('lokasi')) {
            $query->where('lokasi_penyimpanan', $request->lokasi);
        }

        if ($request->filled('status_stok')) {
            switch ($request->status_stok) {
                case 'aman':
                    $query->where('stok_sekarang', '>=', 20);
                    break;
                case 'menipis':
                    $query->whereBetween('stok_sekarang', [10, 19]);
                    break;
                case 'habis':
                    $query->where('stok_sekarang', '<', 10);
                    break;
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        // Get filtered data
        $daftarBarang = $query->orderBy('created_at', 'desc')->get();
        $stokBarang = $query->orderBy('stok_sekarang', 'asc')->get();
        $barangKadaluarsa = $query->whereIn('status_kadaluarsa', ['Kadaluarsa', 'Hampir Kadaluarsa'])
                                 ->orderBy('tanggal_kadaluarsa', 'asc')
                                 ->get();

        return view('dashboard.staff.data-barang', compact('daftarBarang', 'stokBarang', 'barangKadaluarsa'));
    }

    public function create()
    {
        return view('dashboard.staff.tambah-barang');
    }

    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'kode_barang' => 'required|string|max:50|unique:barangs,kode_barang',
            'nama_barang' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'satuan' => 'required|string|max:20',
            'stok_awal' => 'required|integer|min:0',
            'lokasi_penyimpanan' => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:255',
            'tanggal_kadaluarsa' => 'required|date|after:today',
            'harga_beli' => 'nullable|numeric|min:0'
        ]);

        try {
            // Simpan data ke database
            $barang = Barang::create([
                'kode_barang' => $request->kode_barang,
                'nama_barang' => $request->nama_barang,
                'kategori' => $request->kategori,
                'satuan' => $request->satuan,
                'stok_awal' => $request->stok_awal,
                'stok_sekarang' => $request->stok_awal, // Stok sekarang = stok awal saat pertama kali
                'lokasi_penyimpanan' => $request->lokasi_penyimpanan,
                'keterangan' => $request->keterangan,
                'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa,
                'harga_beli' => $request->harga_beli
            ]);

            return redirect()->route('data-barang.index')->with('success', 'Barang "' . $barang->nama_barang . '" berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit(Barang $barang)
    {
        return view('dashboard.staff.edit-barang', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        // Validasi data
        $request->validate([
            'kode_barang' => 'required|string|max:50|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'satuan' => 'required|string|max:20',
            'stok_awal' => 'required|integer|min:0',
            'lokasi_penyimpanan' => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:255',
            'tanggal_kadaluarsa' => 'required|date|after:today',
            'harga_beli' => 'nullable|numeric|min:0'
        ]);

        try {
            // Update data
            $barang->update([
                'kode_barang' => $request->kode_barang,
                'nama_barang' => $request->nama_barang,
                'kategori' => $request->kategori,
                'satuan' => $request->satuan,
                'stok_awal' => $request->stok_awal,
                'lokasi_penyimpanan' => $request->lokasi_penyimpanan,
                'keterangan' => $request->keterangan,
                'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa,
                'harga_beli' => $request->harga_beli
            ]);

            return redirect()->route('data-barang.index')->with('success', 'Barang "' . $barang->nama_barang . '" berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    public function updateStok(Request $request, Barang $barang)
    {
        $request->validate([
            'action' => 'required|in:tambah,kurangi',
            'jumlah' => 'required|integer|min:1'
        ]);

        try {
            $jumlah = $request->jumlah;

            if ($request->action === 'tambah') {
                $barang->stok_sekarang += $jumlah;
                $message = "Stok berhasil ditambahkan sebanyak {$jumlah} unit!";
            } else {
                if ($barang->stok_sekarang < $jumlah) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Stok tidak mencukupi! Stok tersedia: ' . $barang->stok_sekarang
                    ], 400);
                }
                $barang->stok_sekarang -= $jumlah;
                $message = "Stok berhasil dikurangi sebanyak {$jumlah} unit!";
            }

            $barang->save();

            return response()->json([
                'success' => true,
                'message' => $message,
                'stok_sekarang' => $barang->stok_sekarang
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengupdate stok: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Barang $barang)
    {
        try {
            $namaBarang = $barang->nama_barang;
            $barang->delete();

            return response()->json([
                'success' => true,
                'message' => 'Barang "' . $namaBarang . '" berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function import(Request $request)
    {
        // Debug: Log request data
        \Log::info('Import request received', [
            'has_file' => $request->hasFile('excel_file'),
            'file_name' => $request->hasFile('excel_file') ? $request->file('excel_file')->getClientOriginalName() : 'No file',
            'skip_duplicates' => $request->input('skip_duplicates'),
            'all_input' => $request->all()
        ]);

        try {
            $request->validate([
                'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:2048',
                'skip_duplicates' => 'boolean'
            ]);
            \Log::info('Validation passed');
        } catch (\Exception $e) {
            \Log::error('Validation failed: ' . $e->getMessage());
            return redirect()->route('data-barang.index')
                           ->with('error', 'Validation error: ' . $e->getMessage());
        }

        try {
            $file = $request->file('excel_file');
            $skipDuplicates = $request->boolean('skip_duplicates');

            // Debug: Log file info
            \Log::info('File info', [
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'extension' => $file->getClientOriginalExtension()
            ]);

            // Read Excel file
            \Log::info('About to read file...');
            $data = $this->readExcelFile($file);
            \Log::info('File read successfully, data count: ' . count($data));

            // Debug: Log parsed data
            \Log::info('Parsed data count: ' . count($data));
            \Log::info('First few rows:', array_slice($data, 0, 3));

            $imported = 0;
            $skipped = 0;
            $errors = [];

            foreach ($data as $index => $row) {
                try {
                    // Debug: Log each row
                    \Log::info("Processing row " . ($index + 1), $row);

                    // Validate required fields
                    if (empty($row['kode_barang']) || empty($row['nama_barang']) ||
                        empty($row['kategori']) || empty($row['satuan']) ||
                        empty($row['stok_awal']) || empty($row['lokasi_penyimpanan']) ||
                        empty($row['tanggal_kadaluarsa'])) {
                        $errors[] = "Baris " . ($index + 2) . ": Field wajib tidak boleh kosong";
                        \Log::warning("Row " . ($index + 1) . " has empty required fields");
                        continue;
                    }

                    // Check for duplicates
                    if ($skipDuplicates && Barang::where('kode_barang', $row['kode_barang'])->exists()) {
                        $skipped++;
                        \Log::info("Skipping duplicate: " . $row['kode_barang']);
                        continue;
                    }

                    // Create barang
                    $barang = Barang::create([
                        'kode_barang' => $row['kode_barang'],
                        'nama_barang' => $row['nama_barang'],
                        'kategori' => $row['kategori'],
                        'satuan' => $row['satuan'],
                        'stok_awal' => (int) $row['stok_awal'],
                        'stok_sekarang' => (int) $row['stok_awal'],
                        'lokasi_penyimpanan' => $row['lokasi_penyimpanan'],
                        'keterangan' => $row['keterangan'] ?? null,
                        'tanggal_kadaluarsa' => $row['tanggal_kadaluarsa'],
                        'harga_beli' => $row['harga_beli'] ?? null
                    ]);

                    $imported++;
                    \Log::info("Successfully created barang: " . $barang->kode_barang);
                } catch (\Exception $e) {
                    $errors[] = "Baris " . ($index + 2) . ": " . $e->getMessage();
                    \Log::error("Error processing row " . ($index + 1) . ": " . $e->getMessage());
                }
            }

            $message = "Import selesai! Berhasil: {$imported}, Dilewati: {$skipped}";
            if (!empty($errors)) {
                $message .= ", Error: " . count($errors);
            }

            \Log::info('Import completed', [
                'imported' => $imported,
                'skipped' => $skipped,
                'errors' => count($errors)
            ]);

            return redirect()->route('data-barang.index')
                           ->with('success', $message)
                           ->with('import_errors', $errors);

        } catch (\Exception $e) {
            \Log::error('Import failed: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());

            return redirect()->route('data-barang.index')
                           ->with('error', 'Terjadi kesalahan saat import: ' . $e->getMessage());
        }
    }

    private function readExcelFile($file)
    {
        try {
            $extension = $file->getClientOriginalExtension();
            \Log::info('File extension: ' . $extension);

            if ($extension === 'csv') {
                \Log::info('Reading CSV file...');
                return $this->readCsvFile($file);
            } else {
                \Log::info('Reading Excel file...');
                return $this->readExcelFilePhpSpreadsheet($file);
            }
        } catch (\Exception $e) {
            \Log::error('Error in readExcelFile: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            throw new \Exception('Error reading file: ' . $e->getMessage());
        }
    }

    private function readCsvFile($file)
    {
        $data = [];
        $handle = fopen($file->getPathname(), 'r');

        // Skip header row
        fgetcsv($handle);

        while (($row = fgetcsv($handle)) !== false) {
            // Skip empty rows
            if (empty(array_filter($row))) {
                continue;
            }

            // Ensure we have at least 7 columns (minimum required)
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
        return $data;
    }

    private function readExcelFilePhpSpreadsheet($file)
    {
        // Load the Excel file
        $spreadsheet = IOFactory::load($file->getPathname());
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        $data = [];

        // Skip header row (index 0)
        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];

            // Skip empty rows
            if (empty(array_filter($row))) {
                continue;
            }

            // Ensure we have at least 7 columns (minimum required)
            if (count($row) >= 7) {
                $data[] = [
                    'kode_barang' => trim($row[0] ?? ''),
                    'nama_barang' => trim($row[1] ?? ''),
                    'kategori' => trim($row[2] ?? ''),
                    'satuan' => trim($row[3] ?? ''),
                    'stok_awal' => trim($row[4] ?? ''),
                    'lokasi_penyimpanan' => trim($row[5] ?? ''),
                    'tanggal_kadaluarsa' => $this->formatDate($row[6] ?? ''),
                    'harga_beli' => isset($row[7]) && !empty($row[7]) ? trim($row[7]) : null,
                    'keterangan' => isset($row[8]) && !empty($row[8]) ? trim($row[8]) : null
                ];
            }
        }

        return $data;
    }

    private function formatDate($dateValue)
    {
        if (empty($dateValue)) {
            return '';
        }

        // If it's already a string in YYYY-MM-DD format
        if (is_string($dateValue) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateValue)) {
            return $dateValue;
        }

        // If it's an Excel date serial number
        if (is_numeric($dateValue)) {
            try {
                return Date::excelToDateTimeObject($dateValue)->format('Y-m-d');
            } catch (\Exception $e) {
                return '';
            }
        }

        // Try to parse as date string
        try {
            return \Carbon\Carbon::parse($dateValue)->format('Y-m-d');
        } catch (\Exception $e) {
            return '';
        }
    }
}
