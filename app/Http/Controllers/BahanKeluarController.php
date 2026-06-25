<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahan;
use App\Models\BahanKeluar;
use App\Models\Roti; // Ambil Model Roti untuk membaca resep
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; // Digunakan untuk DB Transaction

class BahanKeluarController extends Controller
{
    public function index(Request $request)
    {
        $bahans = Bahan::all(); 
        
        // Ambil data varian roti untuk pilihan di dropdown form produksi
        $rotis = Roti::all(); 
        
        $query = BahanKeluar::with('bahan');
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        // Tombol semua data
        if ($request->has('all') && $request->all == 'true') {
            $start_date = null;
            $end_date = null;
        }
        // Tombol 'Hari ini'
        elseif ($request->has('today')) {
            $today = date('Y-m-d');
            $query->whereDate('tanggal_keluar', $today);
            $start_date = $today;
            $end_date = $today;
        } 
        // Tombol filter rentang tanggal 
        elseif ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_keluar', [$start_date, $end_date]);
        }
        else {
            $query->whereDate('tanggal_keluar', Carbon::today());
            $start_date = Carbon::today()->toDateString();
            $end_date = Carbon::today()->toDateString();
        }
        
        // Catatan: Sesuai aturan Menul Bakery, tampilkan urutan dari data terlama ke terbaru (Oldest) untuk kebutuhan audit
        $data = $query->oldest('tanggal_keluar')->get();

        // Tambahkan 'rotis' ke dalam compact agar bisa dirender di View
        return view('bahan_keluar.index', compact('data', 'bahans', 'rotis', 'start_date', 'end_date'));
    }

    /**
     * CATAT MANUAL: Mengeluarkan bahan baku satu per satu
     */
    public function store(Request $request)
    {
        $request->validate([
            'bahan_id' => 'required|exists:bahans,id',
            // Diubah ke 0.001 supaya bisa input desimal manual (misal: 0.5 kg)
            'jumlah_keluar' => 'required|numeric|min:0.001', 
            'tanggal_keluar' => 'required|date',
        ]);

        $bahan = Bahan::findOrFail($request->bahan_id);
        $stokAwal = $bahan->jumlah_stok;
        $jumlahKeluar = $request->jumlah_keluar;
        
        if ($stokAwal < $jumlahKeluar) {
            return redirect()->back()->with('error', "Stok tidak mencukupi! Stok {$bahan->nama_bahan} saat ini hanya {$stokAwal} {$bahan->satuan}.");
        }

        $stokSekarang = $stokAwal - $jumlahKeluar;

        BahanKeluar::create([
            'bahan_id' => $request->bahan_id,
            'stok_awal' => $stokAwal,  
            'jumlah_keluar' => $jumlahKeluar,
            'stok_sekarang' => $stokSekarang,
            'tanggal_keluar' => $request->tanggal_keluar,
            'keterangan' => $request->keterangan ?? 'Pengeluaran manual',
        ]);

        $bahan->jumlah_stok = $stokSekarang;
        $bahan->save();

        return redirect()->back()->with('success', 'Data bahan keluar berhasil disimpan!');
    }

    /**
     * OTOMATIS: Menghitung bahan keluar otomatis berdasarkan input produksi roti
     */
    public function prosesProduksi(Request $request)
    {
        $request->validate([
            'roti_id' => 'required|exists:rotis,id',
            'jumlah_produksi' => 'required|integer|min:1',
            'tanggal_keluar' => 'required|date',
        ]);

        // 1. Ambil data roti beserta resepnya yang ada di tabel resep_roti
        $roti = Roti::with('bahans')->findOrFail($request->roti_id);
        $jumlahProduksi = $request->jumlah_produksi;

        if ($roti->bahans->isEmpty()) {
            return redirect()->back()->with('error', "Gagal! Varian '{$roti->nama_roti}' belum memiliki formula resep. Atur resep terlebih dahulu di Master Data Roti.");
        }

        // 2. Cek ketersediaan stok semua bahan di resep terlebih dahulu sebelum memotong
        foreach ($roti->bahans as $bahan) {
            $porsiResep = $bahan->pivot->porsi_resep; 
            $jumlahDibutuhkan = $bahan->pivot->jumlah_dibutuhkan; 
            $totalKeluar = ($jumlahProduksi / $porsiResep) * $jumlahDibutuhkan;

            if ($bahan->jumlah_stok < $totalKeluar) {
                return redirect()->back()->with('error', "Stok gagal dipotong! Kebutuhan {$bahan->nama_bahan} untuk membuat {$jumlahProduksi} pcs roti adalah {$totalKeluar} {$bahan->satuan}, sedangkan stok gudang hanya sisa {$bahan->jumlah_stok} {$bahan->satuan}.");
            }
        }

        // 3. Eksekusi penyimpanan menggunakan DB Transaction agar aman
        DB::beginTransaction();
        try {
            foreach ($roti->bahans as $bahan) {
                $porsiResep = $bahan->pivot->porsi_resep; 
                $jumlahDibutuhkan = $bahan->pivot->jumlah_dibutuhkan; 
                
                // Kalkulasi matematika resep otomatis
                $totalKeluar = ($jumlahProduksi / $porsiResep) * $jumlahDibutuhkan;
                
                $stokAwal = $bahan->jumlah_stok;
                $stokSekarang = $stokAwal - $totalKeluar;

                // Simpan baris riwayat ke tabel bahan_keluars
                BahanKeluar::create([
                    'bahan_id' => $bahan->id,
                    'stok_awal' => $stokAwal,
                    'jumlah_keluar' => $totalKeluar,
                    'stok_sekarang' => $stokSekarang,
                    'tanggal_keluar' => $request->tanggal_keluar,
                    'keterangan' => "Otomatis produksi {$jumlahProduksi} pcs {$roti->nama_roti}",
                ]);

                // Update sisa stok utama di tabel bahans
                $bahan->jumlah_stok = $stokSekarang;
                $bahan->save();
            }

            DB::commit();
            return redirect()->back()->with('success', "Berhasil mencatat produksi {$jumlahProduksi} pcs {$roti->nama_roti}. Semua stok bahan baku resep otomatis terpotong!");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem saat memotong stok: ' . $e->getMessage());
        }
    }
}