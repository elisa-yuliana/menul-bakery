<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahan;
use App\Models\BahanKeluar;
use App\Models\Roti; 
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; 

class BahanKeluarController extends Controller
{
    public function index(Request $request)
    {
        $bahans = Bahan::all(); 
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
        
        // Menampilkan urutan data terlama ke terbaru (Oldest) sesuai aturan audit
        $data = $query->oldest('tanggal_keluar')->get();

        return view('bahan_keluar.index', compact('data', 'bahans', 'rotis', 'start_date', 'end_date'));
    }

    /**
     * CATAT MANUAL: Mengeluarkan bahan baku satu per satu
     * Sesuai kebutuhan, bagian dapur menginput langsung dalam "Gram" (Satuan Terkecil)
     */
    public function store(Request $request)
    {
        $request->validate([
            'bahan_id' => 'required|exists:bahans,id',
            'jumlah_keluar' => 'required|numeric|min:1', // Diubah ke min:1 karena input sudah pasti dalam gram (angka bulat)
            'tanggal_keluar' => 'required|date',
        ]);

        $bahan = Bahan::findOrFail($request->bahan_id);
        $stokAwal = $bahan->jumlah_stok; // Sudah dalam gram
        $jumlahKeluar = $request->jumlah_keluar; // Dapur menginput gram langsung
        
        if ($stokAwal < $jumlahKeluar) {
            // Mengubah teks error agar menampilkan 'satuan_terkecil' (misal: gram)
            return redirect()->back()->with('error', "Stok tidak mencukupi! Stok {$bahan->nama_bahan} saat ini hanya {$stokAwal} {$bahan->satuan_terkecil}.");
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

        $roti = Roti::with('bahans')->findOrFail($request->roti_id);
        $jumlahProduksi = $request->jumlah_produksi;

        if ($roti->bahans->isEmpty()) {
            return redirect()->back()->with('error', "Gagal! Varian '{$roti->nama_roti}' belum memiliki formula resep.");
        }

        // 1. Cek ketersediaan stok (Semua variabel dihitung dalam satuan terkecil / gram)
        foreach ($roti->bahans as $bahan) {
            $porsiResep = $bahan->pivot->porsi_resep; 
            $jumlahDibutuhkan = $bahan->pivot->jumlah_dibutuhkan; // Pastikan isi data resep ini adalah gram (misal: 250)
            $totalKeluar = ($jumlahProduksi / $porsiResep) * $jumlahDibutuhkan;

            if ($bahan->jumlah_stok < $totalKeluar) {
                // Teks error menggunakan satuan_terkecil
                return redirect()->back()->with('error', "Stok gagal dipotong! Kebutuhan {$bahan->nama_bahan} untuk membuat {$jumlahProduksi} pcs roti adalah {$totalKeluar} {$bahan->satuan_terkecil}, sedangkan stok gudang hanya sisa {$bahan->jumlah_stok} {$bahan->satuan_terkecil}.");
            }
        }

        // 2. Eksekusi penyimpanan menggunakan DB Transaction
        DB::beginTransaction();
        try {
            foreach ($roti->bahans as $bahan) {
                $porsiResep = $bahan->pivot->porsi_resep; 
                $jumlahDibutuhkan = $bahan->pivot->jumlah_dibutuhkan; 
                
                // Kalkulasi otomatis menghasilkan angka gram yang bulat dan presisi
                $totalKeluar = ($jumlahProduksi / $porsiResep) * $jumlahDibutuhkan;
                
                $stokAwal = $bahan->jumlah_stok;
                $stokSekarang = $stokAwal - $totalKeluar;

                // Simpan ke tabel log dengan nilai gram bersih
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
            return redirect()->back()->with('success', "Berhasil mencatat produksi {$jumlahProduksi} pcs {$roti->nama_roti}. Semua stok otomatis terpotong rapi!");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}