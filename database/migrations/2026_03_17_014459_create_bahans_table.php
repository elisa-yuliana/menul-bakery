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
            $table->date('tanggal_expired');
            $table->string('nama_merek')->nullable();
            $table->string('kategori');
            $table->integer('jumlah_stok');
            $table->string('satuan')->nullable();
            $table->string('satuan_terkecil')->default('gram'); // Satuan acuan di database
            $table->string('satuan_beli')->nullable();       // Contoh: 'Karung', 'Dus'
            $table->integer('konversi_nilai')->default(1);
            $table->decimal('harga', 10, 2);
            $table->integer('stok_minimum');
            $table->string('metode_pembayaran')->nullable();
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
        Schema::dropIfExists('bahans');
    }
};
