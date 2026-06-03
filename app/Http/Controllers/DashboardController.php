<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Bahan;
use App\Models\BahanMasuk;
use App\Models\BahanKeluar;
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
        
        $datajatuhtempo = Bahan::jatuhTempoKritis($hseminggu)->orderBy('tanggal_jatuh_tempo', 'asc')->get();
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
    public function tandaiLunas($id)
    {
        $bahan = Bahan::findOrFail($id);

        $bahan->metode_pembayaran = 'cash';
        $bahan->tanggal_jatuh_tempo = null;
        $bahan->save();
        
        return redirect()->back()->with('success','Tagihan bahan berhasil dilunasi');
    }
}