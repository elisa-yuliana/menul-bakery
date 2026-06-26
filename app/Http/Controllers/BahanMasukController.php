<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahan;
use App\Models\BahanMasuk;
use Carbon\Carbon;

class BahanMasukController extends Controller
{
    public function index(Request $request)
    {
        $bahans = Bahan::all(); 
        $query = BahanMasuk::with('bahan');
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        // tombol semua data
        if ($request->has('all') && $request->all == 'true') {
            $start_date = null;
            $end_date = null;
        }
        // tombol hari ini
        elseif ($request->has('today')) {
            $today = date('Y-m-d');
            $query->whereDate('tanggal_masuk', $today);
            $start_date = $today;
            $end_date = $today;
        } 
        // tombol filter rentang tanggal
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
        // 1. Validasi input dari form modal
        $request->validate([
            'bahan_id'       => 'required|exists:bahans,id',
            'jumlah_masuk'   => 'required|numeric|min:0.01',
            'jenis_satuan'   => 'required|in:satuan,terkecil', // Sesuai dengan value di view
            'tanggal_masuk'  => 'required|date',
            'tanggal_expired'=> 'required|date',
        ]);

        $bahan = Bahan::findOrFail($request->bahan_id);
        
        // Ambil nilai riil stok awal dari database
        $stokAwal = $bahan->jumlah_stok; 
        
        // --- PROSES PERHITUNGAN KONVERSI OTOMATIS ---
        $jumlahInputUser = $request->jumlah_masuk;

        if ($request->jenis_satuan === 'satuan') { 
            // FIX: Menggunakan konversi_nilai sesuai nama kolom di tabel bahans Anda
            $nilaiKonversi = ($bahan->konversi_nilai > 0) ? $bahan->konversi_nilai : 1;
            $jumlahMasukKonversi = $jumlahInputUser * $nilaiKonversi;
        } else {
            // Jika memilih opsi "Satuan Terkecil", langsung masukkan nilainya tanpa dikali
            $jumlahMasukKonversi = $jumlahInputUser;
        }
        
        // Hitung stok sekarang (Stok Awal + Hasil Konversi)
        $stokSekarang = $stokAwal + $jumlahMasukKonversi;

        // 2. Simpan track record data transaksi bahan masuk
        BahanMasuk::create([
            'bahan_id'        => $request->bahan_id,
            'stok_awal'       => $stokAwal,
            'jumlah_masuk'    => $jumlahMasukKonversi, // Menyimpan nilai satuan terkecil riil
            'stok_sekarang'   => $stokSekarang,       // Menyimpan hasil total riil setelah ditambah
            'tanggal_masuk'   => $request->tanggal_masuk,
            'tanggal_expired' => $request->tanggal_expired,
        ]);

        // 3. Update master data stok di tabel 'bahans'
        $bahan->jumlah_stok = $stokSekarang;
        $bahan->save();

        return redirect()->back()->with('success', 'Data bahan masuk berhasil dikonversi dan disimpan!');
    }
}