<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        'jumlah_stok',
        'satuan_pembelian_id', // ID dari tabel satuans
        'satuan_produksi_id',  // ID dari tabel satuans
        'konversi_nilai',     
        'harga',
        'stok_minimum',
        'metode_pembayaran',
        'jenis_tempo',        
        'tanggal_jatuh_tempo',
        'tanggal_expired',
    ];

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

    public function scopeJatuhTempoKritis($query, $tanggal)
    {
        return $query->where('metode_pembayaran', 'tempo')
                     ->where('tanggal_jatuh_tempo', '<=', $tanggal);
    }
}