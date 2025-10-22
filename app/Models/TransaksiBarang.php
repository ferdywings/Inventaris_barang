<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class TransaksiBarang extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'jenis_transaksi',
        'barang_id',
        'supplier_id',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'tanggal_transaksi',
        'keterangan',
        'dokumen_referensi',
        'status',
        'user_id',
        'permintaan_barang_id'
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
        'harga_satuan' => 'decimal:2',
        'total_harga' => 'decimal:2'
    ];

    // Relationships
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function permintaanBarang(): BelongsTo
    {
        return $this->belongsTo(PermintaanBarang::class);
    }

    // Accessors
    public function getTanggalTransaksiFormattedAttribute()
    {
        return $this->tanggal_transaksi->format('d M Y');
    }

    public function getTotalHargaFormattedAttribute()
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    public function getHargaSatuanFormattedAttribute()
    {
        return 'Rp ' . number_format($this->harga_satuan, 0, ',', '.');
    }

    // Scopes
    public function scopeBarangMasuk($query)
    {
        return $query->where('jenis_transaksi', 'Barang Masuk');
    }

    public function scopeBarangKeluar($query)
    {
        return $query->where('jenis_transaksi', 'Barang Keluar');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'Approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'Pending');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'Rejected');
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal_transaksi', [$startDate, $endDate]);
    }

    // Auto-generate kode transaksi
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaksi) {
            if (empty($transaksi->kode_transaksi)) {
                $prefix = $transaksi->jenis_transaksi === 'Barang Masuk' ? 'BM' : 'BK';
                $date = now()->format('Ymd');
                $lastNumber = static::where('kode_transaksi', 'like', $prefix . $date . '%')
                    ->orderBy('kode_transaksi', 'desc')
                    ->value('kode_transaksi');

                $number = $lastNumber ? (int)substr($lastNumber, -3) + 1 : 1;
                $transaksi->kode_transaksi = $prefix . $date . str_pad($number, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}
