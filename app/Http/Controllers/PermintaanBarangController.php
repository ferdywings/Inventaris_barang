<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PermintaanBarang;
use App\Models\Barang;
use App\Models\TransaksiBarang;
use Carbon\Carbon;

class PermintaanBarangController extends Controller
{
    // Staff methods
    public function index(Request $request)
    {
        $user = Auth::user();

        // Build query with filters
        $query = PermintaanBarang::with(['barang', 'admin'])
            ->byUser($user->id);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_permintaan', 'like', "%{$search}%")
                  ->orWhere('tujuan_penggunaan', 'like', "%{$search}%")
                  ->orWhereHas('barang', function($barangQuery) use ($search) {
                      $barangQuery->where('nama_barang', 'like', "%{$search}%");
                  });
            });
        }

        // Get filtered data
        $permintaans = $query->orderBy('created_at', 'desc')->get();

        return view('dashboard.staff.permintaan.index', compact('permintaans'));
    }

    public function create()
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        return view('dashboard.staff.permintaan.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah_diminta' => 'required|integer|min:1',
            'tujuan_penggunaan' => 'required|string|max:255',
            'prioritas' => 'required|in:Urgent,High,Normal,Low',
            'keterangan' => 'nullable|string|max:500'
        ]);

        try {
            // Check if barang exists and has enough stock
            $barang = Barang::findOrFail($request->barang_id);

            if ($barang->stok_sekarang < $request->jumlah_diminta) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Stok tidak mencukupi! Stok tersedia: ' . $barang->stok_sekarang);
            }

            // Create permintaan
            $permintaan = PermintaanBarang::create([
                'barang_id' => $request->barang_id,
                'jumlah_diminta' => $request->jumlah_diminta,
                'tujuan_penggunaan' => $request->tujuan_penggunaan,
                'prioritas' => $request->prioritas,
                'keterangan' => $request->keterangan,
                'user_id' => Auth::id(),
                'tanggal_permintaan' => now()
            ]);

            return redirect()->route('permintaan.index')
                ->with('success', 'Permintaan barang berhasil dibuat dengan kode: ' . $permintaan->kode_permintaan);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat membuat permintaan: ' . $e->getMessage());
        }
    }

    public function show(PermintaanBarang $permintaan)
    {
        // Check if user can view this permintaan
        if (Auth::user()->role === 'staff' && $permintaan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk melihat permintaan ini.');
        }

        $permintaan->load(['barang', 'user', 'admin']);
        return view('dashboard.staff.permintaan.show', compact('permintaan'));
    }

    public function destroy(PermintaanBarang $permintaan)
    {
        // Check if user can delete this permintaan
        if (Auth::user()->role === 'staff' && $permintaan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus permintaan ini.');
        }

        // Only allow deletion if status is Pending
        if ($permintaan->status !== 'Pending') {
            return response()->json([
                'success' => false,
                'message' => 'Permintaan yang sudah diproses tidak dapat dihapus!'
            ], 400);
        }

        try {
            $kodePermintaan = $permintaan->kode_permintaan;
            $permintaan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Permintaan "' . $kodePermintaan . '" berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus permintaan: ' . $e->getMessage()
            ], 500);
        }
    }

    // Admin methods
    public function adminIndex(Request $request)
    {
        $user = Auth::user();

        // Build query with filters
        $query = PermintaanBarang::with(['barang', 'user', 'admin']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_permintaan', 'like', "%{$search}%")
                  ->orWhere('tujuan_penggunaan', 'like', "%{$search}%")
                  ->orWhereHas('barang', function($barangQuery) use ($search) {
                      $barangQuery->where('nama_barang', 'like', "%{$search}%");
                  })
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Get filtered data
        $permintaans = $query->orderBy('prioritas', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.admin.permintaan.index', compact('permintaans'));
    }

    public function adminShow(PermintaanBarang $permintaan)
    {
        $permintaan->load(['barang', 'user', 'admin']);
        return view('dashboard.admin.permintaan.show', compact('permintaan'));
    }

    public function verify(Request $request, PermintaanBarang $permintaan)
    {
        $request->validate([
            'status' => 'required|in:Approved,Rejected,Partially_Approved',
            'jumlah_disetujui' => 'required_if:status,Partially_Approved|integer|min:1|max:' . $permintaan->jumlah_diminta,
            'alasan_admin' => 'required|string|max:500'
        ]);

        try {
            // Update permintaan
            $permintaan->update([
                'status' => $request->status,
                'jumlah_disetujui' => $request->jumlah_disetujui ?? $permintaan->jumlah_diminta,
                'alasan_admin' => $request->alasan_admin,
                'admin_id' => Auth::id(),
                'tanggal_verifikasi' => now()
            ]);

            // If approved or partially approved, update stock and create transaksi
            if (in_array($request->status, ['Approved', 'Partially_Approved'])) {
                $barang = $permintaan->barang;
                $jumlahKeluar = $request->status === 'Approved' ? $permintaan->jumlah_diminta : $request->jumlah_disetujui;

                if ($barang->stok_sekarang >= $jumlahKeluar) {
                    // Update stock
                    $barang->stok_sekarang -= $jumlahKeluar;
                    $barang->save();

                    // Create transaksi barang keluar
                    TransaksiBarang::create([
                        'jenis_transaksi' => 'Barang Keluar',
                        'barang_id' => $permintaan->barang_id,
                        'jumlah' => $jumlahKeluar,
                        'tanggal_transaksi' => now(),
                        'keterangan' => "Barang keluar berdasarkan permintaan: {$permintaan->kode_permintaan}. Tujuan: {$permintaan->tujuan_penggunaan}",
                        'status' => 'Approved',
                        'user_id' => $permintaan->user_id,
                        'permintaan_barang_id' => $permintaan->id
                    ]);
                } else {
                    return redirect()->back()
                        ->with('error', 'Stok tidak mencukupi untuk memenuhi permintaan!');
                }
            }

            $statusText = [
                'Approved' => 'Disetujui',
                'Rejected' => 'Ditolak',
                'Partially_Approved' => 'Disetujui Sebagian'
            ];

            return redirect()->route('admin.permintaan.index')
                ->with('success', 'Permintaan ' . $permintaan->kode_permintaan . ' berhasil ' . $statusText[$request->status] . '!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memverifikasi permintaan: ' . $e->getMessage());
        }
    }
}
