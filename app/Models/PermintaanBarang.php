<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;

class PermintaanBarang extends Model
{
    protected $fillable = [
        'kode_permintaan',
        'barang_id',
        'jumlah_diminta',
        'jumlah_disetujui',
        'tujuan_penggunaan',
        'prioritas',
        'keterangan',
        'status',
        'alasan_admin',
        'user_id',
        'admin_id',
        'tanggal_permintaan',
        'tanggal_verifikasi'
    ];

    protected $casts = [
        'tanggal_permintaan' => 'datetime',
        'tanggal_verifikasi' => 'datetime'
    ];

    // Relationships
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function transaksiBarang(): HasOne
    {
        return $this->hasOne(TransaksiBarang::class);
    }

    // Accessors
    public function getTanggalPermintaanFormattedAttribute()
    {
        return $this->tanggal_permintaan->format('d M Y H:i');
    }

    public function getTanggalVerifikasiFormattedAttribute()
    {
        return $this->tanggal_verifikasi ? $this->tanggal_verifikasi->format('d M Y H:i') : '-';
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'Pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'Approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'Rejected');
    }

    public function scopePartiallyApproved($query)
    {
        return $query->where('status', 'Partially_Approved');
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('prioritas', $priority);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Auto-generate kode permintaan
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($permintaan) {
            if (empty($permintaan->kode_permintaan)) {
                $date = now()->format('Ymd');
                $lastNumber = static::where('kode_permintaan', 'like', 'REQ' . $date . '%')
                    ->orderBy('kode_permintaan', 'desc')
                    ->value('kode_permintaan');

                $number = $lastNumber ? (int)substr($lastNumber, -3) + 1 : 1;
                $permintaan->kode_permintaan = 'REQ' . $date . str_pad($number, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}
