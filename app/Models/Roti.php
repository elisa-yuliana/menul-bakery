<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Roti extends Model
{
    use HasFactory;

    protected $fillable = ['nama_roti', 'harga_jual', 'kategori'];

    // Relasi ke tabel penjualan
    public function penjualan()
    {
        return $this->hasMany(Penjualan::class);
    }

    /**
     * Relasi Banyak-ke-Banyak ke tabel Bahan melalui tabel pivot resep_roti
     */
    public function bahans()
    {
        return $this->belongsToMany(Bahan::class, 'resep_roti')
                    ->withPivot('jumlah_dibutuhkan', 'porsi_resep')
                    ->withTimestamps();
    }
}