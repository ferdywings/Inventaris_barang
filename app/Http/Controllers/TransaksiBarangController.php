<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TransaksiBarang;
use App\Models\Barang;
use App\Models\Supplier;
use Carbon\Carbon;

class TransaksiBarangController extends Controller
{
    /**
     * Display a listing of barang masuk transactions.
     */
    public function barangMasuk(Request $request)
    {
        $user = Auth::user();

        // Build query with filters
        $query = TransaksiBarang::barangMasuk()->with(['barang', 'supplier', 'user']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->byDateRange($request->start_date, $request->end_date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhere('dokumen_referensi', 'like', "%{$search}%")
                  ->orWhereHas('barang', function($barangQuery) use ($search) {
                      $barangQuery->where('nama_barang', 'like', "%{$search}%");
                  });
            });
        }

        // Get filtered data
        $transaksis = $query->orderBy('tanggal_transaksi', 'desc')->get();

        // Get suppliers for filter
        $suppliers = Supplier::where('status', 'Aktif')->orderBy('nama_supplier')->get();

        return view('dashboard.staff.transaksi.barang-masuk', compact('transaksis', 'suppliers'));
    }

    /**
     * Display a listing of barang keluar transactions.
     */
    public function barangKeluar(Request $request)
    {
        $user = Auth::user();

        // Build query with filters
        $query = TransaksiBarang::barangKeluar()->with(['barang', 'supplier', 'user', 'permintaanBarang']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->byDateRange($request->start_date, $request->end_date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhere('dokumen_referensi', 'like', "%{$search}%")
                  ->orWhereHas('barang', function($barangQuery) use ($search) {
                      $barangQuery->where('nama_barang', 'like', "%{$search}%");
                  });
            });
        }

        // Get filtered data
        $transaksis = $query->orderBy('tanggal_transaksi', 'desc')->get();

        return view('dashboard.staff.transaksi.barang-keluar', compact('transaksis'));
    }

    /**
     * Display a listing of all transactions (riwayat).
     */
    public function riwayat(Request $request)
    {
        $user = Auth::user();

        // Build query with filters
        $query = TransaksiBarang::with(['barang', 'supplier', 'user', 'permintaanBarang']);

        // Apply filters
        if ($request->filled('jenis_transaksi')) {
            $query->where('jenis_transaksi', $request->jenis_transaksi);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->byDateRange($request->start_date, $request->end_date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhere('dokumen_referensi', 'like', "%{$search}%")
                  ->orWhereHas('barang', function($barangQuery) use ($search) {
                      $barangQuery->where('nama_barang', 'like', "%{$search}%");
                  });
            });
        }

        // Get filtered data
        $transaksis = $query->orderBy('tanggal_transaksi', 'desc')->get();

        // Get suppliers for filter
        $suppliers = Supplier::where('status', 'Aktif')->orderBy('nama_supplier')->get();

        return view('dashboard.staff.transaksi.riwayat', compact('transaksis', 'suppliers'));
    }

    /**
     * Show the form for creating a new barang masuk transaction.
     */
    public function createBarangMasuk()
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        $suppliers = Supplier::where('status', 'Aktif')->orderBy('nama_supplier')->get();

        return view('dashboard.staff.transaksi.create-barang-masuk', compact('barangs', 'suppliers'));
    }

    /**
     * Show the form for creating a new barang keluar transaction.
     */
    public function createBarangKeluar()
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('dashboard.staff.transaksi.create-barang-keluar', compact('barangs'));
    }

    /**
     * Store a newly created barang masuk transaction.
     */
    public function storeBarangMasuk(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'nullable|numeric|min:0',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable|string|max:255'
        ]);

        try {
            $hargaSatuan = $request->harga_satuan ?? 0;
            $totalHarga = $hargaSatuan * $request->jumlah;

            $transaksi = TransaksiBarang::create([
                'jenis_transaksi' => 'Barang Masuk',
                'barang_id' => $request->barang_id,
                'supplier_id' => $request->supplier_id,
                'jumlah' => $request->jumlah,
                'harga_satuan' => $hargaSatuan,
                'total_harga' => $totalHarga,
                'tanggal_transaksi' => $request->tanggal_masuk,
                'keterangan' => $request->keterangan,
                'status' => 'Approved', // Auto approve barang masuk
                'user_id' => Auth::id()
            ]);

            // Update stok barang
            $barang = Barang::find($request->barang_id);
            $barang->stok_sekarang += $request->jumlah;
            $barang->save();

            return redirect()->route('transaksi.barang-masuk')->with('success', 'Transaksi barang masuk berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Terjadi kesalahan saat menyimpan transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created barang keluar transaction.
     */
    public function storeBarangKeluar(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_keluar' => 'required|date',
            'tujuan_penggunaan' => 'required|string|max:255',
            'petugas' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:255'
        ]);

        try {
            // Check if stok is sufficient
            $barang = Barang::find($request->barang_id);
            if ($barang->stok_sekarang < $request->jumlah) {
                return redirect()->back()
                               ->withInput()
                               ->with('error', 'Stok tidak mencukupi! Stok tersedia: ' . $barang->stok_sekarang);
            }

            $transaksi = TransaksiBarang::create([
                'jenis_transaksi' => 'Barang Keluar',
                'barang_id' => $request->barang_id,
                'supplier_id' => null,
                'jumlah' => $request->jumlah,
                'harga_satuan' => 0,
                'total_harga' => 0,
                'tanggal_transaksi' => $request->tanggal_keluar,
                'keterangan' => $request->tujuan_penggunaan . ' - ' . $request->petugas . ($request->keterangan ? ' | ' . $request->keterangan : ''),
                'status' => 'Approved', // Auto approve barang keluar
                'user_id' => Auth::id()
            ]);

            // Update stok barang
            $barang->stok_sekarang -= $request->jumlah;
            $barang->save();

            return redirect()->route('transaksi.barang-keluar')->with('success', 'Transaksi barang keluar berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Terjadi kesalahan saat menyimpan transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified transaction.
     */
    public function show(TransaksiBarang $transaksi)
    {
        $transaksi->load(['barang', 'supplier', 'user']);
        return view('dashboard.staff.transaksi.show', compact('transaksi'));
    }

    /**
     * Show the form for editing the specified transaction.
     */
    public function edit(TransaksiBarang $transaksi)
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        $suppliers = Supplier::where('status', 'Aktif')->orderBy('nama_supplier')->get();

        return view('dashboard.staff.transaksi.edit', compact('transaksi', 'barangs', 'suppliers'));
    }

    /**
     * Update the specified transaction.
     */
    public function update(Request $request, TransaksiBarang $transaksi)
    {
        if ($transaksi->jenis_transaksi == 'Barang Masuk') {
            $request->validate([
                'barang_id' => 'required|exists:barangs,id',
                'supplier_id' => 'required|exists:suppliers,id',
                'jumlah' => 'required|integer|min:1',
                'harga_satuan' => 'nullable|numeric|min:0',
                'tanggal_transaksi' => 'required|date',
                'keterangan' => 'nullable|string|max:255'
            ]);
        } else {
            $request->validate([
                'barang_id' => 'required|exists:barangs,id',
                'jumlah' => 'required|integer|min:1',
                'tanggal_transaksi' => 'required|date',
                'tujuan_penggunaan' => 'required|string|max:255',
                'petugas' => 'required|string|max:255',
                'keterangan' => 'nullable|string|max:255'
            ]);
        }

        try {
            // Reverse previous stok changes
            $oldBarang = $transaksi->barang;
            if ($transaksi->status === 'Approved') {
                if ($transaksi->jenis_transaksi === 'Barang Masuk') {
                    $oldBarang->stok_sekarang -= $transaksi->jumlah;
                } else {
                    $oldBarang->stok_sekarang += $transaksi->jumlah;
                }
                $oldBarang->save();
            }

            // Update transaction
            $updateData = [
                'barang_id' => $request->barang_id,
                'jumlah' => $request->jumlah,
                'tanggal_transaksi' => $request->tanggal_transaksi,
            ];

            if ($transaksi->jenis_transaksi == 'Barang Masuk') {
                $hargaSatuan = $request->harga_satuan ?? 0;
                $updateData['supplier_id'] = $request->supplier_id;
                $updateData['harga_satuan'] = $hargaSatuan;
                $updateData['total_harga'] = $hargaSatuan * $request->jumlah;
                $updateData['keterangan'] = $request->keterangan;
            } else {
                $updateData['keterangan'] = $request->tujuan_penggunaan . ' - ' . $request->petugas . ($request->keterangan ? ' | ' . $request->keterangan : '');
            }

            $transaksi->update($updateData);

            // Apply new stok changes
            $newBarang = Barang::find($request->barang_id);
            if ($transaksi->jenis_transaksi === 'Barang Masuk') {
                $newBarang->stok_sekarang += $request->jumlah;
            } else {
                // Check if stok is sufficient for barang keluar
                if ($newBarang->stok_sekarang < $request->jumlah) {
                    // Revert old changes
                    if ($transaksi->status === 'Approved') {
                        if ($transaksi->jenis_transaksi === 'Barang Masuk') {
                            $oldBarang->stok_sekarang += $transaksi->jumlah;
                        } else {
                            $oldBarang->stok_sekarang -= $transaksi->jumlah;
                        }
                        $oldBarang->save();
                    }

                    return redirect()->back()
                                   ->withInput()
                                   ->with('error', 'Stok tidak mencukupi! Stok tersedia: ' . $newBarang->stok_sekarang);
                }
                $newBarang->stok_sekarang -= $request->jumlah;
            }
            $newBarang->save();

            return redirect()->route('transaksi.riwayat')->with('success', 'Transaksi berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Terjadi kesalahan saat memperbarui transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Update transaction status.
     */
    public function updateStatus(Request $request, TransaksiBarang $transaksi)
    {
        $request->validate([
            'status' => 'required|in:Pending,Approved,Rejected'
        ]);

        try {
            $transaksi->update(['status' => $request->status]);

            return response()->json([
                'success' => true,
                'message' => 'Status transaksi berhasil diperbarui!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified transaction.
     */
    public function destroy(TransaksiBarang $transaksi)
    {
        try {
            // Reverse stok changes if transaction was approved
            if ($transaksi->status === 'Approved') {
                $barang = $transaksi->barang;
                if ($transaksi->jenis_transaksi === 'Barang Masuk') {
                    $barang->stok_sekarang -= $transaksi->jumlah;
                } else {
                    $barang->stok_sekarang += $transaksi->jumlah;
                }
                $barang->save();
            }

            $transaksi->delete();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus transaksi: ' . $e->getMessage()
            ], 500);
        }
    }
}
