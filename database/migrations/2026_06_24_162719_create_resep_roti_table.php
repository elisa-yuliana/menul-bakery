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
        Schema::create('resep_roti', function (Blueprint $table) {
        $table->id();
        $table->foreignId('roti_id')->constrained('rotis')->onDelete('cascade');
        $table->foreignId('bahan_id')->constrained('bahans')->onDelete('cascade');
        $table->double('jumlah_dibutuhkan'); // Jumlah bahan baku
        $table->integer('porsi_resep');      // Hasil pcs dari takaran bahan tersebut (misal: 12 atau 15)
        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resep_roti');
    }
};
