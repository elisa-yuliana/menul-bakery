<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Bahan;
use App\Models\BahanMasuk;
use App\Models\BahanKeluar;
use App\Models\BahanBatch; // 1. IMPORT MODEL BATCH BARU
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $bahans = Bahan::all();
        $bahanMasuk = BahanMasuk::all();
        $bahanKeluar = BahanKeluar::all();
        $totalBahan = Bahan::count();
        $hariIni = Carbon::today();
        $hseminggu = Carbon::now()->addDays(7)->toDateString();
        
        // 2. AMBIL DATA JATUH TEMPO DARI MODEL BATCH (Sertakan eager loading ke data induk bahans)
        $datajatuhtempo = BahanBatch::with('bahan')
                                    ->jatuhTempoKritis($hseminggu)
                                    ->orderBy('tanggal_jatuh_tempo', 'asc')
                                    ->get();

        $stoklimit = Bahan::whereColumn('jumlah_stok', '<=', 'stok_minimum')->get();
        
        $bahanMasuk = BahanMasuk::whereDate('tanggal_masuk', $hariIni)
            ->distinct('bahan_id')
            ->count('bahan_id');

        $bahanKeluar = BahanKeluar::whereDate('tanggal_keluar', $hariIni)
            ->distinct('bahan_id')
            ->count('bahan_id');
            
        // GRAFIK ROTI TERLARIS
        if ($request->has('bulan_grafik')) {
            $bulanDipilih = sprintf('%02d', $request->get('bulan_grafik'));
        } else {
            $bulanDipilih = date('m');
        }
        
        $tahunSekarang = Carbon::now()->year;
        $targetBulanTahun = $tahunSekarang . '-' . $bulanDipilih;

        $topRoti = \App\Models\Penjualan::join('rotis', 'penjualans.roti_id', '=', 'rotis.id')
            ->select('rotis.nama_roti', \Illuminate\Support\Facades\DB::raw('SUM(penjualans.jumlah) as total_terjual'))
            ->where('penjualans.tanggal_terjual', 'LIKE', $targetBulanTahun . '%')
            ->groupBy('rotis.id', 'rotis.nama_roti')
            ->orderBy('total_terjual', 'desc')
            ->limit(5)
            ->get();
        $chartLabels = [];
        $chartData = [];
        foreach ($topRoti as $roti) {
            $chartLabels[] = $roti->nama_roti;
            $chartData[] = (int) $roti->total_terjual;
        }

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
            'totalBahan',
            'datajatuhtempo',
            'stoklimit',
            'chartLabels',   
            'chartData',     
            'daftarBulan',  
            'bulanDipilih', 
            'user'         
        ));
    }

    // 3. SESUAIKAN FUNGSI PELUNASAN AGAR MENGUBAH BARIS DATA BATCH YANG DIMAKSUD
    public function tandaiLunas($id)
    {
        // Cari datanya di tabel bahan_batches menggunakan ID batch terkait
        $batch = BahanBatch::findOrFail($id);

        $batch->metode_pembayaran = 'cash';
        $batch->tanggal_jatuh_tempo = null;
        $batch->jenis_tempo = null;
        $batch->save();
        
        return redirect()->back()->with('success', 'Tagihan nota batch ' . $batch->nomor_batch . ' berhasil dilunasi!');
    }
}