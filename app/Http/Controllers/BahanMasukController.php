<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahan;
use App\Models\BahanMasuk;
use App\Models\BahanBatch; // 1. IMPORT MODEL BATCH BARU
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; // Digunakan untuk menjaga keamanan database transaksi

class BahanMasukController extends Controller
{
    public function index(Request $request)
    {
        $bahans = Bahan::all(); 
        $query = BahanMasuk::with('bahan');
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        // Tombol semua data
        if ($request->has('all') && $request->all == 'true') {
            $start_date = null;
            $end_date = null;
        }
        // Tombol hari ini
        elseif ($request->has('today')) {
            $today = date('Y-m-d');
            $query->whereDate('tanggal_masuk', $today);
            $start_date = $today;
            $end_date = $today;
        } 
        // Tombol filter rentang tanggal
        elseif ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_masuk', [$start_date, $end_date]);
        }
        else {
            $query->whereDate('tanggal_masuk', Carbon::today());
            $start_date = Carbon::today()->toDateString();
            $end_date = Carbon::today()->toDateString();
        }

        $data = $query->latest()->get();

        return view('bahan_masuk.index', compact('data', 'bahans', 'start_date', 'end_date'));
    }

    public function store(Request $request)
    {
        // 1. TAMBAHKAN VALIDASI INPUT UNTUK ELEMEN FINANSIAL BATCH
        $request->validate([
            'bahan_id'           => 'required|exists:bahans,id',
            'jumlah_masuk'       => 'required|numeric|min:0.01',
            'jenis_satuan'       => 'required|in:satuan,terkecil', 
            'tanggal_masuk'      => 'required|date',
            'tanggal_expired'    => 'required|date',
            
            // Kolom baru untuk kebutuhan pelacakan finansial Menul Bakery
            'harga'              => 'required|numeric|min:0',
            'metode_pembayaran'  => 'required|in:cash,tempo',
            'jenis_tempo'        => 'required_if:metode_pembayaran,tempo|nullable|string',
            'tanggal_jatuh_tempo'=> 'required_if:metode_pembayaran,tempo|nullable|date|after:today',
        ]);

        $bahan = Bahan::findOrFail($request->bahan_id);
        $stokAwal = $bahan->jumlah_stok; 
        $jumlahInputUser = $request->jumlah_masuk;

        // --- TETAP MEMPERTAHANKAN PROSES PERHITUNGAN KONVERSI ASLIMU ---
        if ($request->jenis_satuan === 'satuan') { 
            $nilaiKonversi = ($bahan->konversi_nilai > 0) ? $bahan->konversi_nilai : 1;
            $jumlahMasukKonversi = $jumlahInputUser * $nilaiKonversi;
        } else {
            $jumlahMasukKonversi = $jumlahInputUser;
        }
        
        $stokSekarang = $stokAwal + $jumlahMasukKonversi;

        // Gunakan DB Transaction agar jika salah satu tabel error, data tidak pecah sebelah
        DB::beginTransaction();
        try {
            // Generate otomatis nomor batch unik (Contoh: BCH-ID-TIMESTAMP)
            $nomorBatch = 'BCH-' . $bahan->id . '-' . time();

            // 2. LAHIRKAN BATCH BARU KE TABEL bahan_batches (UNTUK FIFO)
            BahanBatch::create([
                'bahan_id'           => $request->bahan_id,
                'nomor_batch'        => $nomorBatch,
                'stok_awal'          => $jumlahMasukKonversi, // Diisi nilai hasil konversi (Gram)
                'stok_sisa'          => $jumlahMasukKonversi, // Awal masuk, sisa masih utuh
                'harga'              => $request->harga,
                'tanggal_expired'    => $request->tanggal_expired,
                'metode_pembayaran'  => $request->metode_pembayaran,
                'jenis_tempo'        => $request->metode_pembayaran == 'tempo' ? $request->jenis_tempo : null,
                'tanggal_jatuh_tempo'=> $request->metode_pembayaran == 'tempo' ? $request->tanggal_jatuh_tempo : null,
            ]);

            // 3. TETAP SIMPAN LOG HISTORY DI TABEL TRACK RECORD ASLIMU (BahanMasuk)
            BahanMasuk::create([
                'bahan_id'        => $request->bahan_id,
                'stok_awal'       => $stokAwal,
                'jumlah_masuk'    => $jumlahMasukKonversi, 
                'stok_sekarang'   => $stokSekarang,       
                'tanggal_masuk'   => $request->tanggal_masuk,
                'tanggal_expired' => $request->tanggal_expired,
            ]);

            // 4. UPDATE MASTER DATA STOK DI TABEL 'bahans'
            $bahan->jumlah_stok = $stokSekarang;
            $bahan->save();

            DB::commit();
            return redirect()->back()->with('success', 'Data bahan masuk berhasil dikonversi dan disimpan ke sistem Batch FIFO!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }
}