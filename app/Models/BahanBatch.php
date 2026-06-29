<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BahanBatch extends Model
{
    use HasFactory;

    protected $table = 'bahan_batches';

    protected $fillable = [
        'bahan_id',
        'nomor_batch',
        'stok_awal',
        'stok_sisa',
        'harga',
        'tanggal_expired',
        'metode_pembayaran',
        'jenis_tempo',        
        'tanggal_jatuh_tempo',
    ];

    // Relasi balik ke Master Data Bahan
    public function bahan()
    {
        return $this->belongsTo(Bahan::class, 'bahan_id');
    }

    // Pindahan fungsi Scope Jatuh Tempo Kritis ke Model ini karena kolom pembayarannya dipindah ke sini
    public function scopeJatuhTempoKritis($query, $tanggal)
    {
        return $query->where('metode_pembayaran', 'tempo')
                     ->where('tanggal_jatuh_tempo', '<=', $tanggal);
    }
}