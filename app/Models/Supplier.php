<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Supplier extends Model
{
    protected $fillable = [
        'nama_supplier',
        'nama_kontak',
        'nomor_telepon',
        'email',
        'alamat_lengkap',
        'jenis_barang',
        'tanggal_kerja_sama',
        'keterangan',
        'status'
    ];

    protected $casts = [
        'tanggal_kerja_sama' => 'date'
    ];

    // Accessor untuk format tanggal kerja sama
    public function getTanggalKerjaSamaFormattedAttribute()
    {
        return $this->tanggal_kerja_sama->format('d M Y');
    }

    // Scope untuk supplier aktif
    public function scopeAktif($query)
    {
        return $query->where('status', 'Aktif');
    }

    // Scope untuk supplier non-aktif
    public function scopeNonAktif($query)
    {
        return $query->where('status', 'Non-Aktif');
    }

    // Scope untuk filter berdasarkan jenis barang
    public function scopeJenisBarang($query, $jenis)
    {
        return $query->where('jenis_barang', $jenis);
    }

    // Scope untuk search
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('nama_supplier', 'like', "%{$search}%")
              ->orWhere('nama_kontak', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('jenis_barang', 'like', "%{$search}%");
        });
    }
}
