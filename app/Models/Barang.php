<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Barang extends Model
{
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'satuan',
        'stok_awal',
        'stok_sekarang',
        'lokasi_penyimpanan',
        'keterangan',
        'tanggal_kadaluarsa',
        'harga_beli',
        'status_kadaluarsa'
    ];

    protected $casts = [
        'tanggal_kadaluarsa' => 'date',
        'harga_beli' => 'decimal:2',
        'stok_awal' => 'integer',
        'stok_sekarang' => 'integer'
    ];

    // Boot method untuk auto-update status kadaluarsa
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($barang) {
            $barang->updateStatusKadaluarsa();
        });

        static::updating(function ($barang) {
            $barang->updateStatusKadaluarsa();
        });
    }

    // Method untuk update status kadaluarsa
    public function updateStatusKadaluarsa()
    {
        $today = Carbon::today();
        $kadaluarsa = Carbon::parse($this->tanggal_kadaluarsa);

        if ($kadaluarsa->isPast()) {
            $this->status_kadaluarsa = 'Kadaluarsa';
        } elseif ($kadaluarsa->diffInDays($today) <= 30) {
            $this->status_kadaluarsa = 'Hampir Kadaluarsa';
        } else {
            $this->status_kadaluarsa = 'Aman';
        }
    }

    // Accessor untuk format tanggal kadaluarsa
    public function getTanggalKadaluarsaFormattedAttribute()
    {
        return $this->tanggal_kadaluarsa->format('d M Y');
    }

    // Scope untuk barang kadaluarsa
    public function scopeKadaluarsa($query)
    {
        return $query->where('status_kadaluarsa', 'Kadaluarsa');
    }

    // Scope untuk barang hampir kadaluarsa
    public function scopeHampirKadaluarsa($query)
    {
        return $query->where('status_kadaluarsa', 'Hampir Kadaluarsa');
    }

    // Scope untuk stok menipis
    public function scopeStokMenipis($query)
    {
        return $query->where('stok_sekarang', '<', 20);
    }
}
