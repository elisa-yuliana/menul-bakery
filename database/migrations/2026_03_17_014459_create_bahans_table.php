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
    Schema::create('bahans', function (Blueprint $table) {
        $table->id();
        $table->string('nama_bahan');
        $table->string('nama_merek')->nullable();
        $table->string('kategori');
        $table->integer('jumlah_stok')->default(0); // Tambahkan kembali dengan default 0
        $table->integer('stok_minimum');
        
        // Fitur Satuan & Konversi bawaan projectmu
        $table->string('satuan_pembelian_id')->nullable();
        $table->string('satuan_produksi_id')->default('gram'); 
        $table->integer('konversi_nilai')->default(1);
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bahans');
    }
};
