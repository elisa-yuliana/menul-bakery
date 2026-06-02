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
    // === DATA INVENTORIS BAHAN (KODE LAMA KAMU) ===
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
        
   // === TAMBAHAN BARU: LOGIKA GRAFIK ROTI TERLARIS ===
    // Ambil dari request, jika ada, pastikan formatnya diubah jadi 2 digit (misal: 5 jadi 05)
    if ($request->has('bulan_grafik')) {
        $bulanDipilih = sprintf('%02d', $request->get('bulan_grafik'));
    } else {
        $bulanDipilih = date('m'); // Default bulan sekarang (pasti 2 digit, misal '05')
    }
    
    $tahunSekarang = Carbon::now()->year;

   // === TAMBAHAN BARU: LOGIKA GRAFIK ROTI TERLARIS ===
    // Ambil dari request, jika ada, pastikan formatnya diubah jadi 2 digit (misal: 6 jadi 06)
    if ($request->has('bulan_grafik')) {
        $bulanDipilih = sprintf('%02d', $request->get('bulan_grafik'));
    } else {
        $bulanDipilih = date('m'); // Default bulan sekarang (pasti 2 digit, misal '06' untuk Juni)
    }
    
    $tahunSekarang = Carbon::now()->year;

    // === PERBAIKAN DI SINI: Satukan tahun dan bulan yang dipilih secara dinamis ===
    $targetBulanTahun = $tahunSekarang . '-' . $bulanDipilih; // Hasilnya: '2026-06' jika pilih Juni

    $topRoti = \App\Models\Penjualan::join('rotis', 'penjualans.roti_id', '=', 'rotis.id')
        ->select('rotis.nama_roti', \Illuminate\Support\Facades\DB::raw('SUM(penjualans.jumlah) as total_terjual'))
        ->where('penjualans.tanggal_terjual', 'LIKE', $targetBulanTahun . '%')
        ->groupBy('rotis.id', 'rotis.nama_roti')
        ->orderBy('total_terjual', 'desc')
        ->limit(5)
        ->get();

    // 3. Pecah data penjualan ke array untuk dibaca Chart.js
    // 3. Pecah data penjualan ke array untuk dibaca Chart.js
    $chartLabels = [];
    $chartData = [];
    foreach ($topRoti as $roti) {
        $chartLabels[] = $roti->nama_roti;
        $chartData[] = (int) $roti->total_terjual;
    } // 👈 Batas akhir foreach
    
    // Pindahkan dd() ke SINI (Luar Foreach) untuk melihat hasil aslinya
    //dd($chartLabels, $chartData);

    // 4. Daftar nama bulan untuk komponen select/dropdown filter di Blade
    // === UBAH BAGIAN INI: Berikan leading zero '0' dan tanda petik pada key bulannya ===
    $daftarBulan = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', 
        '05' => 'Mei',     '06' => 'Juni',     '07' => 'Juli',  '08' => 'Agustus', 
        '09' => 'September','10' => 'Oktober',  '11' => 'November','12' => 'Desember'
    ];
    
    $user = Auth::user();

    // === RETURN VIEW DENGAN COMPACT SEMUA VARIABEL ===
    return view('dashboard', compact(
        'bahans',
        'bahanMasuk',
        'bahanKeluar',
        'totalBahan',
        'datajatuhtempo',
        'stoklimit',
        'chartLabels',   // Tambahan untuk grafik
        'chartData',     // Tambahan untuk grafik
        'daftarBulan',   // Tambahan untuk grafik
        'bulanDipilih',  // Tambahan untuk grafik
        'user'            // Tambahan untuk menampilkan informasi pengguna
    ));
}
    public function tandaiLunas($id)
    {
        $bahan = Bahan::findOrFail($id);

        $bahan->metode_pembayaran = 'cash';
        $bahan->save();
        
        return redirect()->back()->with('success','Tagihan bahan berhasil dilunasi');
    }
}