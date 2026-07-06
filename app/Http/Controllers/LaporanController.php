<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BahanMasuk;
use App\Models\BahanKeluar;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // 🌟 WAJIB IMPORT CARBON

class LaporanController extends Controller
{
    // 1. FUNGSI GET DATA (DENGAN DUKUNGAN BULAN, HARI INI, DAN SEMUA DATA)
    private function getLaporanData($request)
    {
        $masukQuery = BahanMasuk::with('bahan');
        $keluarQuery = BahanKeluar::with('bahan');

        // A. KONDISI JIKA TOMBOL "HARI INI" DITEKAN
        if ($request->has('today')) {
            $masukQuery->whereDate('tanggal_masuk', Carbon::today());
            $keluarQuery->whereDate('tanggal_keluar', Carbon::today());
        }
        // B. KONDISI JIKA TOMBOL "SEMUA DATA" DITEKAN
        elseif ($request->has('all') && $request->all == 'true') {
            // Biarkan kosong agar menarik seluruh riwayat data
        }
        // C. KONDISI DEFAULT / FILTER DROPDOWN BULAN
        else {
            // Ambil bulan terpilih (default ke bulan berjalan sekarang jika null)
            $bulan = $request->input('bulan', Carbon::now()->month);
            $tahun = $request->input('tahun', Carbon::now()->year);

            $masukQuery->whereMonth('tanggal_masuk', $bulan)
                       ->whereYear('tanggal_masuk', $tahun);
            $keluarQuery->whereMonth('tanggal_keluar', $bulan)
                        ->whereYear('tanggal_keluar', $tahun);
        }

        // Ambil semua data satuan dan bentuk menjadi key-value pair
        $daftarSatuan = DB::table('satuans')->pluck('nama_satuan', 'id')->toArray();

        // --- PADA MAP DATA BAHAN MASUK ---
    $masuk = $masukQuery->get()->map(function($item) use ($daftarSatuan) {
        $satuanId = $item->bahan->satuan_produksi_id ?? null;
        $namaSatuan = $daftarSatuan[$satuanId] ?? '';

        return [
            'id' => $item->id,
            'tanggal' => $item->tanggal_masuk,
            'nama_bahan' => $item->bahan->nama_bahan ?? 'Bahan Dihapus',
            'nama_merek' => $item->bahan->nama_merek ?? '-',
            'stok_awal' => $item->stok_sekarang - $item->jumlah_masuk, // 🌟 HITUNG STOK AWAL MASUK
            'jumlah' => $item->jumlah_masuk,
            'satuan' => $namaSatuan, 
            'jenis' => 'Masuk',
            'stok_sekarang' => $item->stok_sekarang,
            'stok_minimum' => $item->bahan->stok_minimum ?? 0,
            'created_at' => $item->created_at
        ];
    });

    // --- PADA MAP DATA BAHAN KELUAR ---
    $keluar = $keluarQuery->get()->map(function($item) use ($daftarSatuan) {
        $satuanId = $item->bahan->satuan_produksi_id ?? null;
        $namaSatuan = $daftarSatuan[$satuanId] ?? '';

        return [
            'id' => $item->id,
            'tanggal' => $item->tanggal_keluar,
            'nama_bahan' => $item->bahan->nama_bahan ?? 'Bahan Dihapus',
            'nama_merek' => $item->bahan->nama_merek ?? '-',
            'stok_awal' => $item->stok_sekarang + $item->jumlah_keluar, // 🌟 HITUNG STOK AWAL KELUAR
            'jumlah' => $item->jumlah_keluar,
            'satuan' => $namaSatuan, 
            'jenis' => 'Keluar',
            'stok_sekarang' => $item->stok_sekarang,
            'stok_minimum' => $item->bahan->stok_minimum ?? 0,
            'created_at' => $item->created_at
        ];
    });

        // Tetap menggunakan sortBy dari tertua ke terbaru sesuai aturan audit tokomu
        return collect($masuk)->concat($keluar)->sortBy('created_at')->values();
    } 

    // 2. FUNGSI INDEX
    public function index(Request $request)
    {
        // Tetapkan penanda bulan & tahun aktif untuk dropdown select di blade
        if ($request->has('all') && $request->all == 'true') {
            $bulan = null;
            $tahun = null;
        } else {
            $bulan = $request->input('bulan', Carbon::now()->month);
            $tahun = $request->input('tahun', Carbon::now()->year);
        }

        // Panggil fungsi data dengan mengirimkan seluruh object $request
        $laporan = $this->getLaporanData($request);

        return view('laporan.index', [
            'laporan' => $laporan,
            'bulan_terpilih' => $bulan,
            'tahun_terpilih' => $tahun
        ]);
    }

    // 3. FUNGSI EXPORT
    public function exportPdf(Request $request)
    {
        // Jika tombol 'Semua Data' ditekan, set null agar judul menyesuaikan
        if ($request->has('all') && $request->all == 'true') {
            $bulan_terpilih = null;
            $tahun_terpilih = null;
        } else {
            // Gunakan nama variabel yang sama dengan yang ada di view cetak PDF kamu
            $bulan_terpilih = $request->input('bulan', \Carbon\Carbon::now()->month);
            $tahun_terpilih = $request->input('tahun', \Carbon\Carbon::now()->year);
        }
        
        $laporan = $this->getLaporanData($request);
        
        // 🌟 KUNCI UTAMA: Masukkan 'bulan_terpilih' dan 'tahun_terpilih' ke dalam compact
        $pdf = Pdf::loadView('laporan.pdf', compact('laporan', 'bulan_terpilih', 'tahun_terpilih'));
        $pdf->setPaper('a4', 'portrait');
        
        // Nama file unduhan biar lebih rapi pakai nama bulan asli, bukan angka mentah
        $namaBulanFile = $bulan_terpilih ? \Carbon\Carbon::create()->month($bulan_terpilih)->isoFormat('MMMM') : 'Semua_Periode';
        return $pdf->download('laporan_stok_' . $namaBulanFile . '_' . ($tahun_terpilih ?? \Carbon\Carbon::now()->year) . '.pdf');
    }
}