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
    Schema::create('bahan_keluars', function (Blueprint $table) {
        $table->id();
        
        // Menghubungkan ke tabel bahan (wajib ada bahan baku)
        $table->foreignId('bahan_id')->constrained()->onDelete('cascade');
        
        // Kolom numerik wajib diisi, defaultnya 0 jika tidak dimasukkan angka
        $table->double('stok_awal')->default(0);
        $table->double('jumlah_keluar')->default(0);
        $table->date('tanggal_keluar');
        $table->double('stok_sekarang')->default(0);
        
        // Kolom keterangan ini bebas dikosongkan saat input data
        $table->string('keterangan')->nullable(); 
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bahan_keluars');
    }
};
