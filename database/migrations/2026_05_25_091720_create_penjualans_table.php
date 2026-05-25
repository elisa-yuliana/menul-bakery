<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            
            // Relasi langsung ke tabel master roti. Jika data roti dihapus, transaksi ikut terhapus.
            $table->foreignId('roti_id')->constrained('rotis')->onDelete('cascade');
            
            $table->integer('jumlah');       // Jumlah unit roti yang terjual (Qty)
            $table->integer('harga_satuan'); // Harga saat terjual (menghindari bug jika nanti harga master roti berubah)
            $table->integer('subtotal');     // Hasil otomatis dari: jumlah x harga_satuan
            $table->date('tanggal_terjual'); // Tanggal saat roti terjual
            $table->timestamps();            // Wajib untuk melacak tanggal & bulan penjualan (created_at)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};