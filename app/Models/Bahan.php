<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    use HasFactory;

    // Pastikan nama tabelnya sudah sesuai dengan di HeidiSQL
    protected $table = 'bahans';

    // WAJIB DAFTARKAN SEMUA KOLOM YANG INGIN DI-INSERT/UPDATE SECARA MASSAL DI SINI
    protected $fillable = [
        'nama_bahan',
        'nama_merek',
        'kategori',
        'jumlah_stok',
        'satuan',
        'satuan_terkecil',
        'satuan_beli',        // Sesuai dengan screenshot HeidiSQL Anda
        'konversi_nilai',     // 💡 Pastikan ini sudah pakai konversi_nilai, bukan nilai_konversi
        'harga',
        'stok_minimum',
        'metode_pembayaran',
        'jenis_tempo',        // 💡 Tambahkan ini agar tidak kena block saat input tempo
        'tanggal_jatuh_tempo',// 💡 Tambahkan ini agar tanggal jatuh tempo masuk database
        'tanggal_expired',
    ];

    // Jika Anda memiliki scope untuk jatuh tempo kritis, biarkan tetap di bawah sini
    public function scopeJatuhTempoKritis($query, $tanggal)
    {
        return $query->where('metode_pembayaran', 'tempo')
                     ->where('tanggal_jatuh_tempo', '<=', $tanggal);
    }
}