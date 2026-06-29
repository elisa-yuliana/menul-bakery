<?php

namespace App\Providers;

use App\Models\Bahan;
use App\Models\BahanBatch; // 1. IMPORT MODEL BATCH BARU DI SINI
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $hSeminggu = Carbon::now()->addDays(7)->toDateString();
            
            // Perhitungan stok limit tetap aman menggunakan model Bahan
            $stoklimit = Bahan::whereColumn('jumlah_stok', '<=', 'stok_minimum')->count(); 
            
            // 2. PINDAHKAN QUERY KE MODEL BahanBatch KARENA KOLOMNYA SUDAH PINDAH KE SANA
            $jumlahJatuhTempo = BahanBatch::where('metode_pembayaran', 'tempo')
                                         ->whereNotNull('tanggal_jatuh_tempo')
                                         ->where('tanggal_jatuh_tempo', '<=', $hSeminggu)
                                         ->count();

            // Total notifikasi gabungan untuk badge di sidebar/navbar
            $view->with('totalNotifikasi', $stoklimit + $jumlahJatuhTempo);
        });
    }
}