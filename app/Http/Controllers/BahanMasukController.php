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
    
    // Ambil tahun aktif saat ini
    $tahunAktif = Carbon::now()->year;

    // 1. Ambil bulan terpilih (Default ke bulan berjalan sekarang)
    $bulan_terpilih = $request->get('bulan', Carbon::now()->month);

    // Tombol semua data
    if ($request->has('all') && $request->all == 'true') {
        $bulan_terpilih = null;
    }
    // 🌟 PASTIKAN 'today' berada di atas filter utama agar tidak tertimpa request bulan otomatis
    elseif ($request->has('today')) {
        $query->whereDate('tanggal_masuk', Carbon::today());
        $bulan_terpilih = Carbon::now()->month; 
    } 
    // Filter Utama: Otomatis berjalan saat dropdown berubah
    else {
        $query->whereMonth('tanggal_masuk', $bulan_terpilih)
            ->whereYear('tanggal_masuk', $tahunAktif);
    }

    $data = $query->oldest()->get();

    // 2. Ambil nominal harga untuk masing-masing baris berdasarkan kecocokan data batch
    foreach ($data as $bm) {
        $batchTerkait = BahanBatch::where('bahan_id', $bm->bahan_id)
            ->whereDate('created_at', $bm->tanggal_masuk)
            ->latest('id')
            ->first();

        // Menyimpan ke properti $bm->harga seperti kodemu sebelumnya
        $bm->harga = $batchTerkait ? $batchTerkait->harga : 0;
    }

    // 3. 🌟 SINKRONISASI TOTAL BELANJA DI BAWAH TABEL
    // Total belanja otomatis mengikuti filter bulan yang sedang aktif dibuka user
    if ($bulan_terpilih == null) {
        $harga = BahanBatch::sum('harga'); // Total seluruh masa jika klik 'Semua Data'
    } else {
        $harga = BahanBatch::whereMonth('created_at', $bulan_terpilih)
            ->whereYear('created_at', $tahunAktif)
            ->sum('harga'); 
        // Jika dropdown di posisi bulan berjalan, nilainya otomatis Rp 74.000 (Sama dengan Dashboard!)
    }

    // Kirim variabel baru $bulan_terpilih ke View Blade menggantikan start_date & end_date
    return view('bahan_masuk.index', compact('data', 'bahans', 'bulan_terpilih', 'harga'));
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