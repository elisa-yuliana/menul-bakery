<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahan;
use App\Models\BahanBatch; // 1. IMPORT MODEL BATCH BARU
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
        // Ambil tahun aktif saat ini
        $tahunAktif = Carbon::now()->year;

       // 1. Ambil bulan terpilih (Default ke bulan berjalan sekarang)
        $bulan_terpilih = $request->get('bulan', Carbon::now()->month);

        // Tombol semua data
        if ($request->has('all') && $request->all == 'true') {
            $bulan_terpilih = null;
        }
        //  filter hari ini
        elseif ($request->has('today')) {
            $query->whereDate('tanggal_keluar', Carbon::today());
            $bulan_terpilih = Carbon::now()->month; 
        } 
        // Filter Utama: Otomatis berjalan saat dropdown berubah
        else {
            $query->whereMonth('tanggal_keluar', $bulan_terpilih)
                ->whereYear('tanggal_keluar', $tahunAktif);
        }

        $data = $query->oldest()->get();

            return view('bahan_keluar.index', compact('data', 'bahans', 'rotis', 'bulan_terpilih'));
    }

    /**
     * CATAT MANUAL: Mengeluarkan bahan baku satu per satu dengan FIFO + Konversi Satuan
     */
    public function store(Request $request)
    {
        $request->validate([
            'bahan_id'       => 'required|exists:bahans,id',
            'jenis_satuan'   => 'required|in:produksi,biasa', 
            'jumlah_keluar'  => 'required|numeric|min:0.01', 
            'tanggal_keluar' => 'required|date',
            'keterangan'     => 'nullable|string|max:255',
        ]);

        $bahan = Bahan::findOrFail($request->bahan_id);
        $stokAwal = $bahan->jumlah_stok; 
        
        $jumlahInput = (float) $request->jumlah_keluar;
        $jumlahKeluarFinal = $jumlahInput; 

        // 1. LOGIKA KONVERSI: Jika memilih satuan besar ('biasa'), kalikan input dengan nilai konversinya
        if ($request->jenis_satuan === 'biasa') {
            $nilaiKonversi = (float) ($bahan->konversi_nilai ?? 1);
            $jumlahKeluarFinal = $jumlahInput * $nilaiKonversi;
        }
        
        // Cek kecukupan stok menggunakan nilai final yang sudah dikonversi ke satuan terkecil (gram)
        if ($stokAwal < $jumlahKeluarFinal) {
            return redirect()->back()->withInput()->with('error', "Stok tidak mencukupi! Stok {$bahan->nama_bahan} saat ini hanya {$stokAwal} " . ($bahan->satuanProduksi->nama_satuan ?? 'gram') . ".");
        }

        // Jalankan DB Transaction agar jika terjadi error di tengah jalan, database otomatis membatalkan seluruh proses
        DB::beginTransaction();
        try {
            // 2. EKSEKUSI PEMOTONGAN BATCH SESUAI ANTRIAN FIFO (Menggunakan jumlah dalam satuan terkecil)
            $this->potongStokSesuaiFIFO($bahan->id, $jumlahKeluarFinal);

            $stokSekarang = $stokAwal - $jumlahKeluarFinal;

            // Simpan track record data transaksi bahan keluar
            BahanKeluar::create([
                'bahan_id'       => $request->bahan_id,
                'stok_awal'      => $stokAwal,  
                'jumlah_keluar'  => $jumlahKeluarFinal, // Disimpan dalam takaran terkecil agar seragam di database
                'stok_sekarang'  => $stokSekarang,
                'tanggal_keluar' => $request->tanggal_keluar,
                'keterangan'     => $request->keterangan ?? 'Pengeluaran manual bahan',
            ]);

            // Update master data stok di tabel 'bahans'
            $bahan->jumlah_stok = $stokSekarang;
            $bahan->save();

            DB::commit();
            return redirect()->back()->with('success', 'Data bahan keluar berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    /**
     * OTOMATIS: Menghitung bahan keluar otomatis berdasarkan input produksi roti + FIFO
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

        // 1. Validasi awal: Cek apakah total stok global mencukupi untuk seluruh kebutuhan resep
        foreach ($roti->bahans as $bahan) {
            $porsiResep = $bahan->pivot->porsi_resep; 
            $jumlahDibutuhkan = $bahan->pivot->jumlah_dibutuhkan; 
            $totalKeluar = ($jumlahProduksi / $porsiResep) * $jumlahDibutuhkan;

            if ($bahan->jumlah_stok < $totalKeluar) {
                return redirect()->back()->with('error', "Stok gagal dipotong! Kebutuhan {$bahan->nama_bahan} adalah {$totalKeluar} " . ($bahan->satuanProduksi->nama_satuan ?? 'gram') . ", sedangkan stok gudang hanya sisa {$bahan->jumlah_stok} " . ($bahan->satuanProduksi->nama_satuan ?? 'gram') . ".");
            }
        }

        // 2. Eksekusi penyimpanan dan pemotongan berantai FIFO
        DB::beginTransaction();
        try {
            foreach ($roti->bahans as $bahan) {
                $porsiResep = $bahan->pivot->porsi_resep; 
                $jumlahDibutuhkan = $bahan->pivot->jumlah_dibutuhkan; 
                $totalKeluar = ($jumlahProduksi / $porsiResep) * $jumlahDibutuhkan;
                
                $stokAwal = $bahan->jumlah_stok;
                $stokSekarang = $stokAwal - $totalKeluar;

                // 3. JALANKAN EKSEKUSI FIFO UNTUK BAHAN RESEP INI
                $this->potongStokSesuaiFIFO($bahan->id, $totalKeluar);

                // Simpan ke tabel log riwayat pengeluaran
                BahanKeluar::create([
                    'bahan_id' => $bahan->id,
                    'stok_awal' => $stokAwal,
                    'jumlah_keluar' => $totalKeluar,
                    'stok_sekarang' => $stokSekarang,
                    'tanggal_keluar' => $request->tanggal_keluar,
                    'keterangan' => $request->keterangan ?? "Otomatis produksi {$jumlahProduksi} pcs {$roti->nama_roti}",
                ]);

                // Update sisa stok utama di tabel bahans
                $bahan->jumlah_stok = $stokSekarang;
                $bahan->save();
            }

            DB::commit();
            return redirect()->back()->with('success', "Berhasil mencatat produksi {$jumlahProduksi} pcs {$roti->nama_roti}.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    /**
     * FUNGSI LOGIKA UTAMA FIFO: Mencari dan menguras sisa stok per batch berdasarkan expired terdekat
     */
    private function potongStokSesuaiFIFO($bahanId, $jumlahDibutuhkan)
    {
        // Ambil semua batch bahan terkait yang stok sisanya > 0, urutkan dari yang PALING DEKAT EXPIRED (FIFO)
        $batches = BahanBatch::where('bahan_id', $bahanId)
                             ->where('stok_sisa', '>', 0)
                             ->orderBy('tanggal_expired', 'asc')
                             ->get();

        foreach ($batches as $batch) {
            if ($jumlahDibutuhkan <= 0) {
                break; // Hentikan loop jika semua kebutuhan bahan sudah terpenuhi
            }

            if ($batch->stok_sisa >= $jumlahDibutuhkan) {
                // KONDISI A: Stok di batch ini melimpah/cukup untuk memenuhi kebutuhan
                $batch->stok_sisa -= $jumlahDibutuhkan;
                $batch->save();
                
                $jumlahDibutuhkan = 0; // Kebutuhan terpenuhi sepenuhnya
            } else {
                // KONDISI B: Stok di batch ini kurang, kuras habis isi batch ini lalu lanjut ke batch antrean berikutnya
                $jumlahDibutuhkan -= $batch->stok_sisa;
                
                $batch->stok_sisa = 0; // Set menjadi 0 karena sudah dikuras habis
                $batch->save();
            }
        }
    }
}