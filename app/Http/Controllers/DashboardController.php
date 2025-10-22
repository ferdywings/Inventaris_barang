<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Barang;
use App\Models\TransaksiBarang;
use App\Models\PermintaanBarang;
use App\Models\Supplier;
use Carbon\Carbon;

class DashboardController extends Controller
{
    //

    /**
     * Show the application dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        // Get dashboard data based on user role
        $dashboardData = $this->getDashboardData($user);

        // Return different views based on user role
        if ($user->isAdmin()) {
            return view('dashboard.admin.dashboard', compact('user', 'dashboardData'));
        } elseif ($user->isStaff()) {
            return view('dashboard.staff', compact('user', 'dashboardData'));
        }

        // Fallback to general dashboard
        return view('dashboard.index', compact('user', 'dashboardData'));
    }

    /**
     * Get dashboard data based on user role
     */
    private function getDashboardData($user)
    {
        $data = [
            'statistics' => [],
            'recent_activities' => [],
            'alerts' => [],
            'charts' => []
        ];

        // Common data for both admin and staff
        $data['statistics'] = $this->getStatistics();
        $data['recent_activities'] = $this->getRecentActivities();
        $data['alerts'] = $this->getAlerts();
        $data['charts'] = $this->getChartData();

        if ($user->isAdmin()) {
            // Admin specific data
            $data['admin_stats'] = $this->getAdminStatistics();
            $data['pending_requests'] = $this->getPendingRequests();
            $data['recent_users'] = $this->getRecentUsers();
        } elseif ($user->isStaff()) {
            // Staff specific data
            $data['staff_stats'] = $this->getStaffStatistics();
            $data['my_requests'] = $this->getMyRequests($user);
        }

        return $data;
    }

    /**
     * Get general statistics
     */
    private function getStatistics()
    {
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();

        return [
            'total_barang' => Barang::count(),
            'total_supplier' => Supplier::count(),
            'total_transaksi_hari_ini' => TransaksiBarang::whereDate('tanggal_transaksi', $today)->count(),
            'total_transaksi_minggu_ini' => TransaksiBarang::where('tanggal_transaksi', '>=', $thisWeek)->count(),
            'total_transaksi_bulan_ini' => TransaksiBarang::where('tanggal_transaksi', '>=', $thisMonth)->count(),
            'barang_masuk_hari_ini' => TransaksiBarang::whereDate('tanggal_transaksi', $today)
                ->where('jenis_transaksi', 'Barang Masuk')->count(),
            'barang_keluar_hari_ini' => TransaksiBarang::whereDate('tanggal_transaksi', $today)
                ->where('jenis_transaksi', 'Barang Keluar')->count(),
            'permintaan_pending' => PermintaanBarang::where('status', 'Pending')->count(),
            'permintaan_approved_today' => PermintaanBarang::whereDate('tanggal_verifikasi', $today)
                ->where('status', 'Approved')->count(),
        ];
    }

    /**
     * Get recent activities
     */
    private function getRecentActivities()
    {
        $recentTransaksis = TransaksiBarang::with(['barang', 'user', 'permintaanBarang'])
            ->latest('tanggal_transaksi')
            ->take(10)
            ->get();

        $recentPermintaans = PermintaanBarang::with(['barang', 'user'])
            ->latest('tanggal_permintaan')
            ->take(5)
            ->get();

        return [
            'transaksis' => $recentTransaksis,
            'permintaans' => $recentPermintaans
        ];
    }

    /**
     * Get alerts and notifications
     */
    private function getAlerts()
    {
        $alerts = [];

        // Stok hampir habis (kurang dari 20)
        $stokMenipis = Barang::where('stok_sekarang', '<', 20)
            ->where('stok_sekarang', '>', 0)
            ->orderBy('stok_sekarang', 'asc')
            ->take(10)
            ->get();

        if ($stokMenipis->count() > 0) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'Stok Hampir Habis',
                'message' => "Ada {$stokMenipis->count()} barang dengan stok kurang dari 20 unit",
                'data' => $stokMenipis,
                'icon' => 'fas fa-exclamation-triangle'
            ];
        }

        // Stok habis
        $stokHabis = Barang::where('stok_sekarang', 0)->count();
        if ($stokHabis > 0) {
            $alerts[] = [
                'type' => 'danger',
                'title' => 'Stok Habis',
                'message' => "Ada {$stokHabis} barang dengan stok habis",
                'count' => $stokHabis,
                'icon' => 'fas fa-times-circle'
            ];
        }

        // Barang kadaluarsa
        $kadaluarsa = Barang::where('status_kadaluarsa', 'Kadaluarsa')->count();
        if ($kadaluarsa > 0) {
            $alerts[] = [
                'type' => 'danger',
                'title' => 'Barang Kadaluarsa',
                'message' => "Ada {$kadaluarsa} barang yang sudah kadaluarsa",
                'count' => $kadaluarsa,
                'icon' => 'fas fa-calendar-times'
            ];
        }

        // Barang hampir kadaluarsa
        $hampirKadaluarsa = Barang::where('status_kadaluarsa', 'Hampir Kadaluarsa')->count();
        if ($hampirKadaluarsa > 0) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'Barang Hampir Kadaluarsa',
                'message' => "Ada {$hampirKadaluarsa} barang yang hampir kadaluarsa",
                'count' => $hampirKadaluarsa,
                'icon' => 'fas fa-calendar-check'
            ];
        }

        return $alerts;
    }

    /**
     * Get chart data
     */
    private function getChartData()
    {
        $last7Days = [];
        $masukData = [];
        $keluarData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $last7Days[] = $date->format('d M');

            $masuk = TransaksiBarang::whereDate('tanggal_transaksi', $date)
                ->where('jenis_transaksi', 'Barang Masuk')
                ->count();
            $keluar = TransaksiBarang::whereDate('tanggal_transaksi', $date)
                ->where('jenis_transaksi', 'Barang Keluar')
                ->count();

            $masukData[] = $masuk;
            $keluarData[] = $keluar;
        }

        return [
            'labels' => $last7Days,
            'masuk' => $masukData,
            'keluar' => $keluarData
        ];
    }

    /**
     * Get admin specific statistics
     */
    private function getAdminStatistics()
    {
        return [
            'total_users' => \App\Models\User::count(),
            'admin_users' => \App\Models\User::where('role', 'admin')->count(),
            'staff_users' => \App\Models\User::where('role', 'staff')->count(),
            'regular_users' => \App\Models\User::where('role', 'user')->count(),
            'pending_permintaans' => PermintaanBarang::where('status', 'Pending')->count(),
            'approved_today' => PermintaanBarang::whereDate('tanggal_verifikasi', Carbon::today())
                ->where('status', 'Approved')->count(),
            'rejected_today' => PermintaanBarang::whereDate('tanggal_verifikasi', Carbon::today())
                ->where('status', 'Rejected')->count(),
        ];
    }

    /**
     * Get staff specific statistics
     */
    private function getStaffStatistics()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();

        return [
            // My requests
            'my_permintaans' => PermintaanBarang::where('user_id', $user->id)->count(),
            'my_permintaans_pending' => PermintaanBarang::where('user_id', $user->id)
                ->where('status', 'Pending')->count(),
            'my_permintaans_approved' => PermintaanBarang::where('user_id', $user->id)
                ->where('status', 'Approved')->count(),
            'my_transaksis_today' => TransaksiBarang::where('user_id', $user->id)
                ->whereDate('tanggal_transaksi', $today)->count(),

            // Stock summary
            'total_stok' => Barang::sum('stok_sekarang'),
            'stok_aman' => Barang::where('stok_sekarang', '>=', 20)->count(),
            'stok_menipis' => Barang::where('stok_sekarang', '<', 20)
                ->where('stok_sekarang', '>', 0)->count(),
            'stok_habis' => Barang::where('stok_sekarang', 0)->count(),

            // Recent transactions
            'barang_masuk_minggu_ini' => TransaksiBarang::where('tanggal_transaksi', '>=', $thisWeek)
                ->where('jenis_transaksi', 'Barang Masuk')->count(),
            'barang_keluar_minggu_ini' => TransaksiBarang::where('tanggal_transaksi', '>=', $thisWeek)
                ->where('jenis_transaksi', 'Barang Keluar')->count(),

            // Expiry alerts
            'kadaluarsa' => Barang::where('status_kadaluarsa', 'Kadaluarsa')->count(),
            'hampir_kadaluarsa' => Barang::where('status_kadaluarsa', 'Hampir Kadaluarsa')->count(),
        ];
    }

    /**
     * Get pending requests for admin
     */
    private function getPendingRequests()
    {
        return PermintaanBarang::with(['barang', 'user'])
            ->where('status', 'Pending')
            ->orderBy('prioritas', 'asc')
            ->orderBy('created_at', 'asc')
            ->take(10)
            ->get();
    }

    /**
     * Get my requests for staff
     */
    private function getMyRequests($user)
    {
        return PermintaanBarang::with(['barang', 'admin'])
            ->where('user_id', $user->id)
            ->latest('tanggal_permintaan')
            ->take(5)
            ->get();
    }

    /**
     * Get recent users for admin
     */
    private function getRecentUsers()
    {
        return \App\Models\User::latest('created_at')
            ->take(10)
            ->get();
    }
}
