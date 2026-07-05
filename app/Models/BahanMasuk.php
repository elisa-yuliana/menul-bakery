<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanMasuk extends Model
{
    protected $fillable = [
        'bahan_id',
        'stok_awal',
        'jumlah_masuk',
        'stok_sekarang',
        'tanggal_masuk',
        'tanggal_expired'
    ];

    /**
     * Booted method untuk menangani model events.
     */
    protected static function booted()
    {
        static::saved(function ($bahanMasuk) {
            $bahan = $bahanMasuk->bahan; 

            if ($bahan) {
                $bahan->update([
                    'tanggal_expired' => $bahanMasuk->tanggal_expired
                ]);
            }
        });
    }

    /**
     * Relasi Kebalikan (Inverse Relationship) ke Model Bahan
     */
    public function batches()
    {
        // Kita hubungkan data berdasarkan kolom 'bahan_id' yang sama-sama dimiliki kedua tabel
        return $this->hasMany(BahanBatch::class, 'bahan_id', 'bahan_id','harga');
    }

    public function bahan()
    {
        return $this->belongsTo(Bahan::class, 'bahan_id');
    }
}
