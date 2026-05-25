<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = ['roti_id', 'jumlah', 'harga_satuan', 'subtotal','tanggal_terjual'];

    // Relasi balik ke tabel master roti
    public function roti()
    {
        return $this->belongsTo(Roti::class);
    }
}