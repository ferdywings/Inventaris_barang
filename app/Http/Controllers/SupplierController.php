<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Supplier;
use Carbon\Carbon;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Build query with filters
        $query = Supplier::query();

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis_barang')) {
            $query->where('jenis_barang', $request->jenis_barang);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_supplier', 'like', "%{$search}%")
                  ->orWhere('nama_kontak', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('jenis_barang', 'like', "%{$search}%");
            });
        }

        // Get filtered data
        $suppliers = $query->orderBy('created_at', 'desc')->get();

        // Get unique jenis barang for filter
        $jenisBarangOptions = Supplier::distinct()->pluck('jenis_barang')->filter()->sort()->values();

        return view('dashboard.staff.supplier.index', compact('suppliers', 'jenisBarangOptions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.staff.supplier.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'nama_kontak' => 'required|string|max:100',
            'nomor_telepon' => 'required|string|max:20',
            'email' => 'required|email|max:100',
            'alamat_lengkap' => 'required|string|max:500',
            'jenis_barang' => 'required|string|max:100',
            'tanggal_kerja_sama' => 'required|date',
            'keterangan' => 'nullable|string|max:500'
        ]);

        try {
            // Simpan data ke database
            $supplier = Supplier::create([
                'nama_supplier' => $request->nama_supplier,
                'nama_kontak' => $request->nama_kontak,
                'nomor_telepon' => $request->nomor_telepon,
                'email' => $request->email,
                'alamat_lengkap' => $request->alamat_lengkap,
                'jenis_barang' => $request->jenis_barang,
                'tanggal_kerja_sama' => $request->tanggal_kerja_sama,
                'keterangan' => $request->keterangan,
                'status' => 'Aktif'
            ]);

            return redirect()->route('supplier.index')->with('success', 'Supplier "' . $supplier->nama_supplier . '" berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        return view('dashboard.staff.supplier.show', compact('supplier'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        return view('dashboard.staff.supplier.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        // Validasi data
        $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'nama_kontak' => 'required|string|max:100',
            'nomor_telepon' => 'required|string|max:20',
            'email' => 'required|email|max:100',
            'alamat_lengkap' => 'required|string|max:500',
            'jenis_barang' => 'required|string|max:100',
            'tanggal_kerja_sama' => 'required|date',
            'keterangan' => 'nullable|string|max:500',
            'status' => 'required|in:Aktif,Non-Aktif'
        ]);

        try {
            // Update data
            $supplier->update([
                'nama_supplier' => $request->nama_supplier,
                'nama_kontak' => $request->nama_kontak,
                'nomor_telepon' => $request->nomor_telepon,
                'email' => $request->email,
                'alamat_lengkap' => $request->alamat_lengkap,
                'jenis_barang' => $request->jenis_barang,
                'tanggal_kerja_sama' => $request->tanggal_kerja_sama,
                'keterangan' => $request->keterangan,
                'status' => $request->status
            ]);

            return redirect()->route('supplier.index')->with('success', 'Supplier "' . $supplier->nama_supplier . '" berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
        try {
            $namaSupplier = $supplier->nama_supplier;
            $supplier->delete();

            return response()->json([
                'success' => true,
                'message' => 'Supplier "' . $namaSupplier . '" berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show transaction history for supplier
     */
    public function riwayat(Supplier $supplier)
    {
        // For now, return empty array. This can be expanded later with actual transaction data
        $riwayatTransaksi = [];

        return view('dashboard.staff.supplier.riwayat', compact('supplier', 'riwayatTransaksi'));
    }
}
