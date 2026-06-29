<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    use HasFactory;

    protected $table = 'bahans';

    protected $fillable = [
        'nama_bahan',
        'nama_merek',
        'kategori',
        'jumlah_stok',         // Dipertahankan sebagai total akumulasi otomatis
        'satuan_pembelian_id', // ID dari tabel satuans
        'satuan_produksi_id',  // ID dari tabel satuans
        'konversi_nilai',     
        'stok_minimum',
    ];

    /**
     * Relasi ke tabel bahan_batches (Mengambil semua batch yang masih aktif)
     * Data otomatis diurutkan berdasarkan tanggal expired terdekat (FIFO)
     */
    public function batches()
    {
        return $this->hasMany(BahanBatch::class, 'bahan_id')
                    ->where('stok_sisa', '>', 0)
                    ->orderBy('tanggal_expired', 'asc');
    }

    // Relasi ke tabel satuans untuk Satuan Pembelian
    public function satuanPembelian()
    {
        return $this->belongsTo(Satuan::class, 'satuan_pembelian_id');
    }

    // Relasi ke tabel satuans untuk Satuan Produksi / Terkecil
    public function satuanProduksi()
    {
        return $this->belongsTo(Satuan::class, 'satuan_produksi_id');
    }
}