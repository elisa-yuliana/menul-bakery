<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Pastikan DB ter-import dengan benar
use App\Models\Bahan;
use App\Models\BahanMasuk;
use App\Models\BahanKeluar;
use App\Models\BahanBatch; 
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
{
    $bahans = Bahan::all();
    $totalBahan = Bahan::count();
    $hariIni = Carbon::today();
    $hseminggu = Carbon::now()->addDays(7)->toDateString();
    $masaexpired = Carbon::today()->addDays(60);
    
    // 2. AMBIL DATA JATUH TEMPO DARI MODEL BATCH (Untuk Tabel Bawah)
    $datajatuhtempo = BahanBatch::with('bahan')
                                ->jatuhTempoKritis($hseminggu)
                                ->orderBy('tanggal_jatuh_tempo', 'asc')
                                ->get();

    $stoklimit = Bahan::whereColumn('jumlah_stok', '<=', 'stok_minimum')->get();
    
    //  KARTU 1 & 2: Hitung Jumlah Jenis Bahan Masuk & Keluar Hari Ini
    $bahanMasukCount = BahanMasuk::whereDate('tanggal_masuk', $hariIni)
        ->distinct('bahan_id')
        ->count('bahan_id');

    $bahanKeluarCount = BahanKeluar::whereDate('tanggal_keluar', $hariIni)
        ->distinct('bahan_id')
        ->count('bahan_id');
        
    // Ambil filter bulan
    if ($request->has('bulan')) {
        $bulanDipilih = sprintf('%02d', $request->get('bulan'));
    } else {
        $bulanDipilih = Carbon::now()->format('m');
    }
    
    $tahunSekarang = Carbon::now()->year;

    // --- LOGIKA LOOPING BULANAN (Tetap Dibiarkan Barangkali Diperlukan) ---
    $jumlahHari = Carbon::createFromDate($tahunSekarang, $bulanDipilih)->daysInMonth;
    
    $chartLabels = [];
    $chartDataMasuk = [];
    $chartDataKeluar = [];

    for ($hari = 1; $hari <= $jumlahHari; $hari++) {
        $tanggal = sprintf('%04d-%02d-%02d', $tahunSekarang, $bulanDipilih, $hari);
        
        $chartLabels[] = sprintf('%02d', $hari);

        $totalMasukGram = BahanMasuk::whereDate('tanggal_masuk', $tanggal)->sum('jumlah_masuk');
        $totalKeluarGram = BahanKeluar::whereDate('tanggal_keluar', $tanggal)->sum('jumlah_keluar');

        $chartDataMasuk[] = round($totalMasukGram / 1000, 2);
        $chartDataKeluar[] = round($totalKeluarGram / 1000, 2);
    }

    $bahanMasuk = BahanMasuk::all();
    $bahanKeluar = BahanKeluar::all();

    // 💰 KARTU 3 & 4: LOGIKA METREK KEUANGAN (DARI MODEL BATCH)
    
    // Total Belanja Rupiah Bulan Ini
    $totalBelanjaBulanIni = BahanBatch::whereMonth('created_at', $bulanDipilih)
        ->whereYear('created_at', $tahunSekarang)
        ->sum('harga'); //

    // Total Utang Belanja (Metode Pembayaran Tempo) yang Belum Lunas
    $totalUtangBelumLunas = BahanBatch::where('metode_pembayaran', 'like', '%Tempo%')
        ->sum('harga'); //


    // 📋 DATA UNTUK 2 TABEL BARU (PENGGANTI GRAFIK CANVAS)
    
    // 1. Ambil 5 Bahan dengan jumlah stok fisik terbanyak (Overstock)
    $tabelStokTerbanyak = Bahan::orderBy('jumlah_stok', 'desc')
        ->take(5)
        ->get();

    // 2. Ambil 7 Batch Bahan aktif yang paling mendekati kedaluwarsa
    $tabelAkanExpired = BahanBatch::with('bahan')
    ->where('stok_sisa', '>', 0)
    ->whereNotNull('tanggal_expired')
    ->whereBetween('tanggal_expired', [$hariIni, $masaexpired]) // 🌟 Filter khusus 60 hari ke depan
    ->orderBy('tanggal_expired', 'asc')
    ->take(7)
    ->get();


    // Daftar nama bulan 
    $daftarBulan = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', 
        '05' => 'Mei',     '06' => 'Juni',     '07' => 'Juli',  '08' => 'Agustus', 
        '09' => 'September','10' => 'Oktober',  '11' => 'November','12' => 'Desember'
    ];

    $user = Auth::user();

    return view('dashboard', compact(
        'bahans',
        'bahanMasuk',        
        'bahanKeluar',       
        'bahanMasukCount',   
        'bahanKeluarCount',  
        'totalBahan',
        'datajatuhtempo',
        'stoklimit',
        'chartLabels',   
        'chartDataMasuk',    
        'chartDataKeluar',      
        'daftarBulan',  
        'bulanDipilih', 
        'user',
        // Passing data 4 Kartu
        'totalBelanjaBulanIni',
        'totalUtangBelumLunas',
        // Passing data 2 Tabel Baru
        'tabelStokTerbanyak',
        'tabelAkanExpired'
    ));
}

    public function tandaiLunas($id)
    {
        $batch = BahanBatch::findOrFail($id);

        $batch->metode_pembayaran = 'cash';
        $batch->tanggal_jatuh_tempo = null;
        $batch->jenis_tempo = null;
        $batch->save();
        
        return redirect()->back()->with('success', 'Tagihan nota batch ' . $batch->nomor_batch . ' berhasil dilunasi!');
    }
}