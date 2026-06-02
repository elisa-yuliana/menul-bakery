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
        Schema::create('bahan_masuks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bahan_id')->constrained()->onDelete('cascade');
            $table->integer('stok_awal');
            $table->integer('jumlah_masuk');
            $table->integer('stok_sekarang');
            $table->date('tanggal_masuk');
            $table->date('tanggal_expired')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bahan_masuks');
    }
};
