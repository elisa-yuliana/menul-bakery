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
    Schema::create('bahan_batches', function (Blueprint $table) {
        $table->id();
        // Menghubungkan batch ke tabel master bahans
        $table->foreignId('bahan_id')->constrained('bahans')->onDelete('cascade');
        
        // Kolom khusus manajemen FIFO & Batch
        $table->string('nomor_batch')->unique();
        $table->integer('stok_awal'); // Jumlah saat pertama kali masuk (konversi ke satuan produksi)
        $table->integer('stok_sisa'); // Jumlah yang akan dipotong bertahap oleh FIFO
        
        // Kolom finansial & kedaluwarsa pindahan dari tabel bahans asli
        $table->decimal('harga', 10, 2);
        $table->date('tanggal_expired');
        $table->string('metode_pembayaran')->nullable(); // cash atau tempo
        $table->string('jenis_tempo')->nullable();
        $table->date('tanggal_jatuh_tempo')->nullable();
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bahan_batches');
    }
};
