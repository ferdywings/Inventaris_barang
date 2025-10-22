<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TransaksiBarang;
use App\Models\Barang;
use App\Models\PermintaanBarang;
use App\Models\Supplier;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Default to current week if no date provided
        $startDate = $request->get('start_date', Carbon::now()->startOfWeek()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfWeek()->format('Y-m-d'));

        // Get transactions for the selected week
        $transaksis = TransaksiBarang::with(['barang', 'supplier', 'user', 'permintaanBarang'])
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        // Separate masuk and keluar
        $barangMasuk = $transaksis->where('jenis_transaksi', 'Barang Masuk');
        $barangKeluar = $transaksis->where('jenis_transaksi', 'Barang Keluar');

        // Calculate statistics
        $stats = [
            'total_masuk' => $barangMasuk->count(),
            'total_keluar' => $barangKeluar->count(),
            'total_transaksi' => $transaksis->count(),
            'total_nilai_masuk' => $barangMasuk->sum('total_harga'),
            'total_nilai_keluar' => $barangKeluar->sum('total_harga'),
            'permintaan_approved' => PermintaanBarang::whereBetween('tanggal_verifikasi', [$startDate, $endDate])
                ->where('status', 'Approved')->count(),
            'permintaan_rejected' => PermintaanBarang::whereBetween('tanggal_verifikasi', [$startDate, $endDate])
                ->where('status', 'Rejected')->count(),
        ];

        // Get top barang by transaction count
        $topBarang = $transaksis->groupBy('barang_id')
            ->map(function ($group) {
                return [
                    'barang' => $group->first()->barang,
                    'count' => $group->count(),
                    'total_jumlah' => $group->sum('jumlah')
                ];
            })
            ->sortByDesc('count')
            ->take(10);

        return view('dashboard.staff.laporan.index', compact(
            'transaksis', 'barangMasuk', 'barangKeluar', 'stats', 'topBarang', 'startDate', 'endDate'
        ));
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfWeek()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfWeek()->format('Y-m-d'));

        // Get transactions
        $transaksis = TransaksiBarang::with(['barang', 'supplier', 'user', 'permintaanBarang'])
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        // Create spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set title
        $sheet->setTitle('Laporan Transaksi Barang');

        // Header
        $sheet->setCellValue('A1', 'LAPORAN TRANSAKSI BARANG');
        $sheet->setCellValue('A2', 'Periode: ' . Carbon::parse($startDate)->format('d M Y') . ' - ' . Carbon::parse($endDate)->format('d M Y'));
        $sheet->setCellValue('A3', 'Tanggal Export: ' . Carbon::now()->format('d M Y H:i'));

        // Merge cells for title
        $sheet->mergeCells('A1:H1');
        $sheet->mergeCells('A2:H2');
        $sheet->mergeCells('A3:H3');

        // Style title
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A2')->getFont()->setSize(12);
        $sheet->getStyle('A3')->getFont()->setSize(10);

        // Table headers
        $headers = [
            'A5' => 'No',
            'B5' => 'Tanggal',
            'C5' => 'Kode Transaksi',
            'D5' => 'Jenis',
            'E5' => 'Nama Barang',
            'F5' => 'Jumlah',
            'G5' => 'Supplier',
            'H5' => 'Petugas',
            'I5' => 'Keterangan',
            'J5' => 'Status',
            'K5' => 'Permintaan'
        ];

        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        // Style headers
        $headerRange = 'A5:K5';
        $sheet->getStyle($headerRange)->getFont()->setBold(true);
        $sheet->getStyle($headerRange)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('E3F2FD');
        $sheet->getStyle($headerRange)->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // Data rows
        $row = 6;
        $no = 1;

        foreach ($transaksis as $transaksi) {
            $sheet->setCellValue('A' . $row, $no);
            $sheet->setCellValue('B' . $row, $transaksi->tanggal_transaksi_formatted);
            $sheet->setCellValue('C' . $row, $transaksi->kode_transaksi);
            $sheet->setCellValue('D' . $row, $transaksi->jenis_transaksi);
            $sheet->setCellValue('E' . $row, $transaksi->barang->nama_barang);
            $sheet->setCellValue('F' . $row, $transaksi->jumlah);
            $sheet->setCellValue('G' . $row, $transaksi->supplier ? $transaksi->supplier->nama_supplier : '-');
            $sheet->setCellValue('H' . $row, $transaksi->user->name);
            $sheet->setCellValue('I' . $row, $transaksi->keterangan ?: '-');
            $sheet->setCellValue('J' . $row, $transaksi->status);
            $sheet->setCellValue('K' . $row, $transaksi->permintaanBarang ? $transaksi->permintaanBarang->kode_permintaan : 'Manual');

            $row++;
            $no++;
        }

        // Auto size columns
        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Add borders to data
        $dataRange = 'A5:K' . ($row - 1);
        $sheet->getStyle($dataRange)->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // Summary section
        $summaryRow = $row + 2;
        $sheet->setCellValue('A' . $summaryRow, 'RINGKASAN:');
        $sheet->getStyle('A' . $summaryRow)->getFont()->setBold(true);

        $summaryRow++;
        $sheet->setCellValue('A' . $summaryRow, 'Total Transaksi: ' . $transaksis->count());
        $summaryRow++;
        $sheet->setCellValue('A' . $summaryRow, 'Barang Masuk: ' . $transaksis->where('jenis_transaksi', 'Barang Masuk')->count());
        $summaryRow++;
        $sheet->setCellValue('A' . $summaryRow, 'Barang Keluar: ' . $transaksis->where('jenis_transaksi', 'Barang Keluar')->count());
        $summaryRow++;
        $sheet->setCellValue('A' . $summaryRow, 'Total Nilai Masuk: Rp ' . number_format($transaksis->where('jenis_transaksi', 'Barang Masuk')->sum('total_harga'), 0, ',', '.'));
        $summaryRow++;
        $sheet->setCellValue('A' . $summaryRow, 'Total Nilai Keluar: Rp ' . number_format($transaksis->where('jenis_transaksi', 'Barang Keluar')->sum('total_harga'), 0, ',', '.'));

        // Generate filename
        $filename = 'Laporan_Transaksi_' . Carbon::parse($startDate)->format('Y-m-d') . '_to_' . Carbon::parse($endDate)->format('Y-m-d') . '.xlsx';

        // Save file
        $writer = new Xlsx($spreadsheet);
        $tempFile = tempnam(sys_get_temp_dir(), 'laporan_');
        $writer->save($tempFile);

        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfWeek()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfWeek()->format('Y-m-d'));

        // Get transactions
        $transaksis = TransaksiBarang::with(['barang', 'supplier', 'user', 'permintaanBarang'])
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        // Calculate statistics
        $stats = [
            'total_masuk' => $transaksis->where('jenis_transaksi', 'Barang Masuk')->count(),
            'total_keluar' => $transaksis->where('jenis_transaksi', 'Barang Keluar')->count(),
            'total_transaksi' => $transaksis->count(),
            'total_nilai_masuk' => $transaksis->where('jenis_transaksi', 'Barang Masuk')->sum('total_harga'),
            'total_nilai_keluar' => $transaksis->where('jenis_transaksi', 'Barang Keluar')->sum('total_harga'),
        ];

        // Get top barang
        $topBarang = $transaksis->groupBy('barang_id')
            ->map(function ($group) {
                return [
                    'barang' => $group->first()->barang,
                    'count' => $group->count(),
                    'total_jumlah' => $group->sum('jumlah')
                ];
            })
            ->sortByDesc('count')
            ->take(10);

        $data = [
            'transaksis' => $transaksis,
            'stats' => $stats,
            'topBarang' => $topBarang,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'exportDate' => Carbon::now()->format('d M Y H:i'),
            'user' => Auth::user()
        ];

        $pdf = Pdf::loadView('dashboard.staff.laporan.pdf', $data);
        $pdf->setPaper('A4', 'landscape');

        $filename = 'Laporan_Transaksi_' . Carbon::parse($startDate)->format('Y-m-d') . '_to_' . Carbon::parse($endDate)->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    public function summary(Request $request)
    {
        $user = Auth::user();

        // Get date range
        $startDate = $request->get('start_date', Carbon::now()->startOfWeek()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfWeek()->format('Y-m-d'));

        // Get weekly data for chart
        $weeklyData = [];
        $current = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        while ($current->lte($end)) {
            $dayStart = $current->copy()->startOfDay();
            $dayEnd = $current->copy()->endOfDay();

            $dayTransaksis = TransaksiBarang::whereBetween('tanggal_transaksi', [$dayStart, $dayEnd])->get();

            $weeklyData[] = [
                'date' => $current->format('d M'),
                'masuk' => $dayTransaksis->where('jenis_transaksi', 'Barang Masuk')->count(),
                'keluar' => $dayTransaksis->where('jenis_transaksi', 'Barang Keluar')->count(),
                'total' => $dayTransaksis->count()
            ];

            $current->addDay();
        }

        // Get category breakdown
        $categoryData = TransaksiBarang::with('barang')
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->get()
            ->groupBy('barang.kategori')
            ->map(function ($group) {
                return [
                    'category' => $group->first()->barang->kategori,
                    'count' => $group->count(),
                    'masuk' => $group->where('jenis_transaksi', 'Barang Masuk')->count(),
                    'keluar' => $group->where('jenis_transaksi', 'Barang Keluar')->count()
                ];
            })
            ->sortByDesc('count');

        return view('dashboard.staff.laporan.summary', compact(
            'weeklyData', 'categoryData', 'startDate', 'endDate'
        ));
    }

    // Admin - Laporan Barang Masuk
    public function barangMasukAdmin(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $query = TransaksiBarang::with(['barang', 'supplier', 'user'])
            ->where('jenis_transaksi', 'Barang Masuk')
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->orderBy('tanggal_transaksi', 'desc');

        $transaksis = $query->get();

        $stats = [
            'total_transaksi' => $transaksis->count(),
            'total_jumlah' => $transaksis->sum('jumlah'),
            'total_nilai' => $transaksis->sum('total_harga'),
            'jumlah_supplier' => $transaksis->pluck('supplier_id')->filter()->unique()->count(),
        ];

        // Top 10 barang masuk berdasarkan jumlah
        $topBarang = $transaksis
            ->groupBy('barang_id')
            ->map(function ($group) {
                return [
                    'barang' => $group->first()->barang,
                    'total_jumlah' => $group->sum('jumlah'),
                    'transaksi' => $group->count(),
                ];
            })
            ->sortByDesc('total_jumlah')
            ->take(10);

        return view('dashboard.admin.laporan.barang-masuk', compact(
            'transaksis', 'stats', 'topBarang', 'startDate', 'endDate'
        ));
    }

    // Admin - Laporan Barang Keluar
    public function barangKeluarAdmin(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $transaksis = TransaksiBarang::with(['barang', 'supplier', 'user', 'permintaanBarang'])
            ->where('jenis_transaksi', 'Barang Keluar')
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        $stats = [
            'total_transaksi' => $transaksis->count(),
            'total_jumlah' => $transaksis->sum('jumlah'),
            'total_nilai' => $transaksis->sum('total_harga'),
            'jumlah_tujuan' => $transaksis->pluck('tujuan_penggunaan')->filter()->unique()->count(),
            'jumlah_barang_unik' => $transaksis->pluck('barang_id')->unique()->count(),
            'jumlah_permintaan' => $transaksis->whereNotNull('permintaan_barang_id')->count(),
        ];

        $topBarang = $transaksis
            ->groupBy('barang_id')
            ->map(function ($group) {
                return [
                    'barang' => $group->first()->barang,
                    'total_jumlah' => $group->sum('jumlah'),
                    'transaksi' => $group->count(),
                ];
            })
            ->sortByDesc('total_jumlah')
            ->take(10);

        return view('dashboard.admin.laporan.barang-keluar', compact(
            'transaksis', 'stats', 'topBarang', 'startDate', 'endDate'
        ));
    }

    // Admin - Laporan Data Supplier
    public function supplierAdmin(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $selectedStaffId = $request->get('staff_id');

        // Ambil supplier beserta ringkasan transaksi masuk pada rentang tanggal
        $transaksis = TransaksiBarang::with(['supplier', 'barang', 'user'])
            ->where('jenis_transaksi', 'Barang Masuk')
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->when($selectedStaffId, function ($q) use ($selectedStaffId) {
                $q->where('user_id', $selectedStaffId);
            })
            ->get();

        $bySupplier = $transaksis->groupBy('supplier_id')->map(function ($group) {
            $supplier = $group->first()->supplier;
            return [
                'supplier' => $supplier,
                'total_transaksi' => $group->count(),
                'total_jumlah' => $group->sum('jumlah'),
                'total_nilai' => $group->sum('total_harga'),
                'barang_unik' => $group->pluck('barang_id')->unique()->count(),
                'petugas_terlibat' => $group->pluck('user_id')->filter()->unique()->count(),
                'terakhir_transaksi' => $group->max('tanggal_transaksi'),
                'items' => $group,
            ];
        })->sortByDesc('total_transaksi');

        // Ringkasan per staff (untuk pemantauan aktivitas staff terkait supplier)
        $byStaff = $transaksis->groupBy('user_id')->map(function ($group) {
            $user = $group->first()->user;
            return [
                'user' => $user,
                'total_transaksi' => $group->count(),
                'total_jumlah' => $group->sum('jumlah'),
                'supplier_terlibat' => $group->pluck('supplier_id')->filter()->unique()->count(),
                'terakhir_transaksi' => $group->max('tanggal_transaksi'),
            ];
        })->sortByDesc('total_transaksi');

        $stats = [
            'jumlah_supplier' => $bySupplier->count(),
            'total_transaksi' => $transaksis->count(),
            'total_jumlah' => $transaksis->sum('jumlah'),
            'total_nilai' => $transaksis->sum('total_harga'),
        ];

        // List staff untuk filter
        $staffUsers = \App\Models\User::where('role', 'staff')->orderBy('name')->get(['id', 'name']);

        return view('dashboard.admin.laporan.supplier', compact(
            'bySupplier', 'byStaff', 'stats', 'startDate', 'endDate', 'staffUsers', 'selectedStaffId'
        ));
    }

    // Admin - Laporan Permintaan Barang
    public function permintaanAdmin(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $status = $request->get('status'); // Pending, Approved, Rejected, Partially_Approved

        $permintaan = PermintaanBarang::with(['barang', 'user', 'admin'])
            ->whereBetween('tanggal_permintaan', [$startDate, $endDate])
            ->when($status, function($q) use ($status) {
                $q->where('status', $status);
            })
            ->orderBy('tanggal_permintaan', 'desc')
            ->get();

        $stats = [
            'total' => $permintaan->count(),
            'pending' => $permintaan->where('status', 'Pending')->count(),
            'approved' => $permintaan->where('status', 'Approved')->count(),
            'rejected' => $permintaan->where('status', 'Rejected')->count(),
            'partial' => $permintaan->where('status', 'Partially_Approved')->count(),
        ];

        $topBarang = $permintaan
            ->groupBy('barang_id')
            ->map(function($group){
                return [
                    'barang' => $group->first()->barang,
                    'count' => $group->count(),
                    'total_diminta' => $group->sum('jumlah_diminta'),
                ];
            })
            ->sortByDesc('count')
            ->take(10);

        return view('dashboard.admin.laporan.permintaan', compact(
            'permintaan', 'stats', 'topBarang', 'startDate', 'endDate', 'status'
        ));
    }

    // Admin - Export Permintaan Barang to Excel
    public function exportPermintaanExcel(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $status = $request->get('status');

        $permintaan = PermintaanBarang::with(['barang', 'user', 'admin'])
            ->whereBetween('tanggal_permintaan', [$startDate, $endDate])
            ->when($status, function($q) use ($status) {
                $q->where('status', $status);
            })
            ->orderBy('tanggal_permintaan', 'desc')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Permintaan Barang');

        // Header
        $sheet->setCellValue('A1', 'Laporan Permintaan Barang');
        $sheet->setCellValue('A2', 'Periode: ' . Carbon::parse($startDate)->format('d M Y') . ' - ' . Carbon::parse($endDate)->format('d M Y'));
        if ($status) {
            $sheet->setCellValue('A3', 'Status: ' . $status);
            $sheet->setCellValue('A4', 'Tanggal Export: ' . Carbon::now()->format('d M Y H:i'));
        } else {
            $sheet->setCellValue('A3', 'Tanggal Export: ' . Carbon::now()->format('d M Y H:i'));
        }

        // Table headers
        $headers = ['No', 'Tanggal', 'Kode Permintaan', 'Nama Barang', 'Kode Barang', 'Jumlah Diminta', 'Satuan', 'Prioritas', 'Status', 'Staff', 'Tujuan Penggunaan', 'Keterangan'];
        $col = 'A';
        $startRow = $status ? '5' : '4';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . $startRow, $header);
            $col++;
        }

        // Data
        $row = $status ? 6 : 5;
        foreach ($permintaan as $index => $p) {
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, Carbon::parse($p->tanggal_permintaan)->format('d M Y'));
            $sheet->setCellValue('C' . $row, $p->kode_permintaan);
            $sheet->setCellValue('D' . $row, $p->barang->nama_barang);
            $sheet->setCellValue('E' . $row, $p->barang->kode_barang);
            $sheet->setCellValue('F' . $row, $p->jumlah_diminta);
            $sheet->setCellValue('G' . $row, $p->barang->satuan);
            $sheet->setCellValue('H' . $row, $p->prioritas);
            $sheet->setCellValue('I' . $row, $p->status);
            $sheet->setCellValue('J' . $row, $p->user->name ?? '-');
            $sheet->setCellValue('K' . $row, $p->tujuan_penggunaan);
            $sheet->setCellValue('L' . $row, $p->keterangan ?? '-');
            $row++;
        }

        // Style header
        $headerRange = $status ? 'A1:L4' : 'A1:L3';
        $tableHeaderRow = $status ? 'A5:L5' : 'A4:L4';

        $sheet->getStyle($headerRange)->getFont()->setBold(true);
        $sheet->getStyle($tableHeaderRow)->getFont()->setBold(true);
        $sheet->getStyle($tableHeaderRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E5E7EB');

        // Auto size columns
        foreach (range('A', 'L') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $filename = 'Laporan_Permintaan_Barang_' . Carbon::parse($startDate)->format('Y-m-d') . '_to_' . Carbon::parse($endDate)->format('Y-m-d') . '.xlsx';

        $writer = new Xlsx($spreadsheet);
        $response = response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $filename);

        return $response;
    }

    // Admin - Export Permintaan Barang to PDF
    public function exportPermintaanPdf(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $status = $request->get('status');

        $permintaan = PermintaanBarang::with(['barang', 'user', 'admin'])
            ->whereBetween('tanggal_permintaan', [$startDate, $endDate])
            ->when($status, function($q) use ($status) {
                $q->where('status', $status);
            })
            ->orderBy('tanggal_permintaan', 'desc')
            ->get();

        $stats = [
            'total' => $permintaan->count(),
            'pending' => $permintaan->where('status', 'Pending')->count(),
            'approved' => $permintaan->where('status', 'Approved')->count(),
            'rejected' => $permintaan->where('status', 'Rejected')->count(),
            'partial' => $permintaan->where('status', 'Partially_Approved')->count(),
        ];

        $data = [
            'permintaan' => $permintaan,
            'stats' => $stats,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'status' => $status,
            'exportDate' => Carbon::now()->format('d M Y H:i'),
            'user' => Auth::user()
        ];

        $pdf = Pdf::loadView('dashboard.admin.laporan.permintaan-pdf', $data);
        $pdf->setPaper('A4', 'landscape');

        $filename = 'Laporan_Permintaan_Barang_' . Carbon::parse($startDate)->format('Y-m-d') . '_to_' . Carbon::parse($endDate)->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    // Admin - Export Barang Masuk to Excel
    public function exportBarangMasukExcel(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $transaksis = TransaksiBarang::with(['barang', 'supplier', 'user'])
            ->where('jenis_transaksi', 'Barang Masuk')
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Barang Masuk');

        // Header
        $sheet->setCellValue('A1', 'Laporan Barang Masuk');
        $sheet->setCellValue('A2', 'Periode: ' . Carbon::parse($startDate)->format('d M Y') . ' - ' . Carbon::parse($endDate)->format('d M Y'));
        $sheet->setCellValue('A3', 'Tanggal Export: ' . Carbon::now()->format('d M Y H:i'));

        // Table headers
        $headers = ['No', 'Tanggal', 'Kode Barang', 'Nama Barang', 'Jumlah Masuk', 'Satuan', 'Supplier', 'Petugas', 'Total Harga', 'Keterangan'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '5', $header);
            $col++;
        }

        // Data
        $row = 6;
        foreach ($transaksis as $index => $t) {
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, Carbon::parse($t->tanggal_transaksi)->format('d M Y'));
            $sheet->setCellValue('C' . $row, $t->barang->kode_barang);
            $sheet->setCellValue('D' . $row, $t->barang->nama_barang);
            $sheet->setCellValue('E' . $row, $t->jumlah);
            $sheet->setCellValue('F' . $row, $t->barang->satuan);
            $sheet->setCellValue('G' . $row, $t->supplier->nama_supplier ?? '-');
            $sheet->setCellValue('H' . $row, $t->user->name ?? '-');
            $sheet->setCellValue('I' . $row, $t->total_harga ?? 0);
            $sheet->setCellValue('J' . $row, $t->keterangan ?? '-');
            $row++;
        }

        // Style header
        $sheet->getStyle('A1:J3')->getFont()->setBold(true);
        $sheet->getStyle('A5:J5')->getFont()->setBold(true);
        $sheet->getStyle('A5:J5')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E5E7EB');

        // Auto size columns
        foreach (range('A', 'J') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $filename = 'Laporan_Barang_Masuk_' . Carbon::parse($startDate)->format('Y-m-d') . '_to_' . Carbon::parse($endDate)->format('Y-m-d') . '.xlsx';

        $writer = new Xlsx($spreadsheet);
        $response = response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $filename);

        return $response;
    }

    // Admin - Export Barang Masuk to PDF
    public function exportBarangMasukPdf(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $transaksis = TransaksiBarang::with(['barang', 'supplier', 'user'])
            ->where('jenis_transaksi', 'Barang Masuk')
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        $stats = [
            'total_transaksi' => $transaksis->count(),
            'total_jumlah' => $transaksis->sum('jumlah'),
            'total_nilai' => $transaksis->sum('total_harga'),
            'jumlah_supplier' => $transaksis->pluck('supplier_id')->filter()->unique()->count(),
        ];

        $data = [
            'transaksis' => $transaksis,
            'stats' => $stats,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'exportDate' => Carbon::now()->format('d M Y H:i'),
            'user' => Auth::user()
        ];

        $pdf = Pdf::loadView('dashboard.admin.laporan.barang-masuk-pdf', $data);
        $pdf->setPaper('A4', 'landscape');

        $filename = 'Laporan_Barang_Masuk_' . Carbon::parse($startDate)->format('Y-m-d') . '_to_' . Carbon::parse($endDate)->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    // Admin - Export Barang Keluar to Excel
    public function exportBarangKeluarExcel(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $transaksis = TransaksiBarang::with(['barang', 'supplier', 'user', 'permintaanBarang'])
            ->where('jenis_transaksi', 'Barang Keluar')
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Barang Keluar');

        // Header
        $sheet->setCellValue('A1', 'Laporan Barang Keluar');
        $sheet->setCellValue('A2', 'Periode: ' . Carbon::parse($startDate)->format('d M Y') . ' - ' . Carbon::parse($endDate)->format('d M Y'));
        $sheet->setCellValue('A3', 'Tanggal Export: ' . Carbon::now()->format('d M Y H:i'));

        // Table headers
        $headers = ['No', 'Tanggal', 'Kode Barang', 'Nama Barang', 'Jumlah Keluar', 'Satuan', 'Tujuan', 'Petugas', 'Total Harga', 'Keterangan'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '5', $header);
            $col++;
        }

        // Data
        $row = 6;
        foreach ($transaksis as $index => $t) {
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, Carbon::parse($t->tanggal_transaksi)->format('d M Y'));
            $sheet->setCellValue('C' . $row, $t->barang->kode_barang);
            $sheet->setCellValue('D' . $row, $t->barang->nama_barang);
            $sheet->setCellValue('E' . $row, $t->jumlah);
            $sheet->setCellValue('F' . $row, $t->barang->satuan);
            $sheet->setCellValue('G' . $row, $t->tujuan_penggunaan ?? ($t->permintaanBarang->tujuan_penggunaan ?? '-'));
            $sheet->setCellValue('H' . $row, $t->user->name ?? '-');
            $sheet->setCellValue('I' . $row, $t->total_harga ?? 0);
            $sheet->setCellValue('J' . $row, $t->keterangan ?? '-');
            $row++;
        }

        // Style header
        $sheet->getStyle('A1:J3')->getFont()->setBold(true);
        $sheet->getStyle('A5:J5')->getFont()->setBold(true);
        $sheet->getStyle('A5:J5')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E5E7EB');

        // Auto size columns
        foreach (range('A', 'J') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $filename = 'Laporan_Barang_Keluar_' . Carbon::parse($startDate)->format('Y-m-d') . '_to_' . Carbon::parse($endDate)->format('Y-m-d') . '.xlsx';

        $writer = new Xlsx($spreadsheet);
        $response = response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $filename);

        return $response;
    }

    // Admin - Export Barang Keluar to PDF
    public function exportBarangKeluarPdf(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $transaksis = TransaksiBarang::with(['barang', 'supplier', 'user', 'permintaanBarang'])
            ->where('jenis_transaksi', 'Barang Keluar')
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        $stats = [
            'total_transaksi' => $transaksis->count(),
            'total_jumlah' => $transaksis->sum('jumlah'),
            'total_nilai' => $transaksis->sum('total_harga'),
            'jumlah_permintaan' => $transaksis->whereNotNull('permintaan_barang_id')->count(),
        ];

        $data = [
            'transaksis' => $transaksis,
            'stats' => $stats,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'exportDate' => Carbon::now()->format('d M Y H:i'),
            'user' => Auth::user()
        ];

        $pdf = Pdf::loadView('dashboard.admin.laporan.barang-keluar-pdf', $data);
        $pdf->setPaper('A4', 'landscape');

        $filename = 'Laporan_Barang_Keluar_' . Carbon::parse($startDate)->format('Y-m-d') . '_to_' . Carbon::parse($endDate)->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    // Admin - Laporan Kadaluarsa & Stok Menipis
    public function kadaluarsaStokAdmin(Request $request)
    {
        $hariKadaluarsa = $request->get('hari_kadaluarsa', 30); // Default 30 hari
        $minimalStok = $request->get('minimal_stok', 10); // Default stok minimal 10

        // Barang hampir kadaluarsa (menggunakan status_kadaluarsa yang sudah dihitung)
        $barangHampirKadaluarsa = Barang::where('status_kadaluarsa', 'Hampir Kadaluarsa')
            ->orderBy('tanggal_kadaluarsa', 'asc')
            ->get();

        // Barang sudah kadaluarsa (menggunakan status_kadaluarsa yang sudah dihitung)
        $barangKadaluarsa = Barang::where('status_kadaluarsa', 'Kadaluarsa')
            ->orderBy('tanggal_kadaluarsa', 'desc')
            ->get();

        // Barang stok menipis (stok <= minimal)
        $barangStokMenipis = Barang::where('stok_sekarang', '<=', $minimalStok)
            ->orderBy('stok_sekarang', 'asc')
            ->get();

        $stats = [
            'hampir_kadaluarsa' => $barangHampirKadaluarsa->count(),
            'sudah_kadaluarsa' => $barangKadaluarsa->count(),
            'stok_menipis' => $barangStokMenipis->count(),
            'total_barang' => Barang::count(),
        ];

        return view('dashboard.admin.laporan.kadaluarsa-stok', compact(
            'barangHampirKadaluarsa', 'barangKadaluarsa', 'barangStokMenipis',
            'stats', 'hariKadaluarsa', 'minimalStok'
        ));
    }

    // Admin - Export Kadaluarsa & Stok Menipis to Excel
    public function exportKadaluarsaStokExcel(Request $request)
    {
        $hariKadaluarsa = $request->get('hari_kadaluarsa', 30);
        $minimalStok = $request->get('minimal_stok', 10);

        $barangHampirKadaluarsa = Barang::where('status_kadaluarsa', 'Hampir Kadaluarsa')
            ->orderBy('tanggal_kadaluarsa', 'asc')
            ->get();

        $barangKadaluarsa = Barang::where('status_kadaluarsa', 'Kadaluarsa')
            ->orderBy('tanggal_kadaluarsa', 'desc')
            ->get();

        $barangStokMenipis = Barang::where('stok_sekarang', '<=', $minimalStok)
            ->orderBy('stok_sekarang', 'asc')
            ->get();

        $spreadsheet = new Spreadsheet();

        // Sheet 1: Hampir Kadaluarsa
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('Hampir Kadaluarsa');

        $sheet1->setCellValue('A1', 'Laporan Barang Hampir Kadaluarsa');
        $sheet1->setCellValue('A2', 'Periode: ' . Carbon::now()->format('d M Y') . ' - ' . Carbon::now()->addDays($hariKadaluarsa)->format('d M Y'));
        $sheet1->setCellValue('A3', 'Tanggal Export: ' . Carbon::now()->format('d M Y H:i'));

        $headers1 = ['No', 'Kode Barang', 'Nama Barang', 'Kategori', 'Stok Sekarang', 'Satuan', 'Tanggal Kadaluarsa', 'Sisa Hari'];
        $col = 'A';
        foreach ($headers1 as $header) {
            $sheet1->setCellValue($col . '5', $header);
            $col++;
        }

        $row = 6;
        foreach ($barangHampirKadaluarsa as $index => $b) {
            $sisaHari = Carbon::parse($b->tanggal_kadaluarsa)->diffInDays(Carbon::now());
            $sheet1->setCellValue('A' . $row, $index + 1);
            $sheet1->setCellValue('B' . $row, $b->kode_barang);
            $sheet1->setCellValue('C' . $row, $b->nama_barang);
            $sheet1->setCellValue('D' . $row, $b->kategori);
            $sheet1->setCellValue('E' . $row, $b->stok_sekarang);
            $sheet1->setCellValue('F' . $row, $b->satuan);
            $sheet1->setCellValue('G' . $row, Carbon::parse($b->tanggal_kadaluarsa)->format('d M Y'));
            $sheet1->setCellValue('H' . $row, $sisaHari . ' hari');
            $row++;
        }

        // Sheet 2: Sudah Kadaluarsa
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Sudah Kadaluarsa');

        $sheet2->setCellValue('A1', 'Laporan Barang Sudah Kadaluarsa');
        $sheet2->setCellValue('A2', 'Tanggal Export: ' . Carbon::now()->format('d M Y H:i'));

        $headers2 = ['No', 'Kode Barang', 'Nama Barang', 'Kategori', 'Stok Sekarang', 'Satuan', 'Tanggal Kadaluarsa', 'Terlambat Hari'];
        $col = 'A';
        foreach ($headers2 as $header) {
            $sheet2->setCellValue($col . '4', $header);
            $col++;
        }

        $row = 5;
        foreach ($barangKadaluarsa as $index => $b) {
            $terlambatHari = Carbon::now()->diffInDays(Carbon::parse($b->tanggal_kadaluarsa));
            $sheet2->setCellValue('A' . $row, $index + 1);
            $sheet2->setCellValue('B' . $row, $b->kode_barang);
            $sheet2->setCellValue('C' . $row, $b->nama_barang);
            $sheet2->setCellValue('D' . $row, $b->kategori);
            $sheet2->setCellValue('E' . $row, $b->stok_sekarang);
            $sheet2->setCellValue('F' . $row, $b->satuan);
            $sheet2->setCellValue('G' . $row, Carbon::parse($b->tanggal_kadaluarsa)->format('d M Y'));
            $sheet2->setCellValue('H' . $row, $terlambatHari . ' hari');
            $row++;
        }

        // Sheet 3: Stok Menipis
        $sheet3 = $spreadsheet->createSheet();
        $sheet3->setTitle('Stok Menipis');

        $sheet3->setCellValue('A1', 'Laporan Barang Stok Menipis');
        $sheet3->setCellValue('A2', 'Minimal Stok: ' . $minimalStok);
        $sheet3->setCellValue('A3', 'Tanggal Export: ' . Carbon::now()->format('d M Y H:i'));

        $headers3 = ['No', 'Kode Barang', 'Nama Barang', 'Kategori', 'Stok Sekarang', 'Satuan', 'Lokasi Penyimpanan', 'Status'];
        $col = 'A';
        foreach ($headers3 as $header) {
            $sheet3->setCellValue($col . '5', $header);
            $col++;
        }

        $row = 6;
        foreach ($barangStokMenipis as $index => $b) {
            $status = $b->stok_sekarang == 0 ? 'Habis' : 'Menipis';
            $sheet3->setCellValue('A' . $row, $index + 1);
            $sheet3->setCellValue('B' . $row, $b->kode_barang);
            $sheet3->setCellValue('C' . $row, $b->nama_barang);
            $sheet3->setCellValue('D' . $row, $b->kategori);
            $sheet3->setCellValue('E' . $row, $b->stok_sekarang);
            $sheet3->setCellValue('F' . $row, $b->satuan);
            $sheet3->setCellValue('G' . $row, $b->lokasi_penyimpanan);
            $sheet3->setCellValue('H' . $row, $status);
            $row++;
        }

        // Style all sheets
        foreach ([$sheet1, $sheet2, $sheet3] as $sheet) {
            $sheet->getStyle('A1:H3')->getFont()->setBold(true);
            $sheet->getStyle('A4:H4')->getFont()->setBold(true);
            $sheet->getStyle('A4:H4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E5E7EB');
            foreach (range('A', 'H') as $column) {
                $sheet->getColumnDimension($column)->setAutoSize(true);
            }
        }

        $filename = 'Laporan_Kadaluarsa_Stok_Menipis_' . Carbon::now()->format('Y-m-d') . '.xlsx';

        $writer = new Xlsx($spreadsheet);
        $response = response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $filename);

        return $response;
    }

    // Admin - Export Kadaluarsa & Stok Menipis to PDF
    public function exportKadaluarsaStokPdf(Request $request)
    {
        $hariKadaluarsa = $request->get('hari_kadaluarsa', 30);
        $minimalStok = $request->get('minimal_stok', 10);

        $barangHampirKadaluarsa = Barang::where('status_kadaluarsa', 'Hampir Kadaluarsa')
            ->orderBy('tanggal_kadaluarsa', 'asc')
            ->get();

        $barangKadaluarsa = Barang::where('status_kadaluarsa', 'Kadaluarsa')
            ->orderBy('tanggal_kadaluarsa', 'desc')
            ->get();

        $barangStokMenipis = Barang::where('stok_sekarang', '<=', $minimalStok)
            ->orderBy('stok_sekarang', 'asc')
            ->get();

        $stats = [
            'hampir_kadaluarsa' => $barangHampirKadaluarsa->count(),
            'sudah_kadaluarsa' => $barangKadaluarsa->count(),
            'stok_menipis' => $barangStokMenipis->count(),
            'total_barang' => Barang::count(),
        ];

        $data = [
            'barangHampirKadaluarsa' => $barangHampirKadaluarsa,
            'barangKadaluarsa' => $barangKadaluarsa,
            'barangStokMenipis' => $barangStokMenipis,
            'stats' => $stats,
            'hariKadaluarsa' => $hariKadaluarsa,
            'minimalStok' => $minimalStok,
            'exportDate' => Carbon::now()->format('d M Y H:i'),
            'user' => Auth::user()
        ];

        $pdf = Pdf::loadView('dashboard.admin.laporan.kadaluarsa-stok-pdf', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'Laporan_Kadaluarsa_Stok_Menipis_' . Carbon::now()->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    // Admin - Monitoring Stok
    public function monitoringStokAdmin(Request $request)
    {
        $kategori = $request->get('kategori', '');
        $status = $request->get('status', '');
        $search = $request->get('search', '');

        $query = Barang::query();

        // Filter by kategori
        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        // Filter by status
        if ($status) {
            if ($status === 'stok_aman') {
                $query->where('stok_sekarang', '>', 20);
            } elseif ($status === 'stok_menipis') {
                $query->where('stok_sekarang', '<=', 20)->where('stok_sekarang', '>', 0);
            } elseif ($status === 'stok_habis') {
                $query->where('stok_sekarang', 0);
            } elseif ($status === 'hampir_kadaluarsa') {
                $query->where('status_kadaluarsa', 'Hampir Kadaluarsa');
            } elseif ($status === 'kadaluarsa') {
                $query->where('status_kadaluarsa', 'Kadaluarsa');
            }
        }

        // Search
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        $barang = $query->orderBy('stok_sekarang', 'asc')
                       ->orderBy('nama_barang', 'asc')
                       ->paginate(20);

        // Get statistics
        $stats = [
            'total_barang' => Barang::count(),
            'stok_aman' => Barang::where('stok_sekarang', '>', 20)->count(),
            'stok_menipis' => Barang::where('stok_sekarang', '<=', 20)->where('stok_sekarang', '>', 0)->count(),
            'stok_habis' => Barang::where('stok_sekarang', 0)->count(),
            'hampir_kadaluarsa' => Barang::where('status_kadaluarsa', 'Hampir Kadaluarsa')->count(),
            'kadaluarsa' => Barang::where('status_kadaluarsa', 'Kadaluarsa')->count(),
        ];

        // Get categories for filter
        $kategoris = Barang::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        return view('dashboard.admin.monitoring.stok', compact(
            'barang', 'stats', 'kategoris', 'kategori', 'status', 'search'
        ));
    }

    // Admin - Send Stock Alert to Staff
    public function sendStockAlert(Request $request)
    {
        $request->validate([
            'barang_ids' => 'required|array',
            'barang_ids.*' => 'exists:barangs,id',
            'message' => 'required|string|max:500'
        ]);

        $barangIds = $request->barang_ids;
        $message = $request->message;
        $barang = Barang::whereIn('id', $barangIds)->get();

        // Create notifications for all staff users
        $staffUsers = User::where('role', 'staff')->get();

        foreach ($staffUsers as $staff) {
            // Create notification record (you might want to create a notifications table)
            // For now, we'll use session flash messages
            session()->flash('stock_alert_sent', [
                'staff_name' => $staff->name,
                'barang_count' => count($barangIds),
                'message' => $message
            ]);
        }

        return redirect()->back()->with('success',
            'Notifikasi stok menipis telah dikirim ke ' . $staffUsers->count() . ' staff untuk ' . count($barangIds) . ' barang.'
        );
    }

    // Admin - Get Stock Alert Form
    public function getStockAlertForm(Request $request)
    {
        $barangIds = $request->get('barang_ids', []);
        $barang = Barang::whereIn('id', $barangIds)->get();

        return view('dashboard.admin.monitoring.stock-alert-form', compact('barang', 'barangIds'));
    }
}
