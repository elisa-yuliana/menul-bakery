<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahan;
use App\Models\BahanKeluar;

class BahanKeluarController extends Controller
{
    public function index(Request $request)
{
    $bahans = Bahan::all(); 
    $query = BahanKeluar::with('bahan');

    // Ambil input awal
    $start_date = $request->start_date;
    $end_date = $request->end_date;

    // KONDISI 1: Jika tombol 'Semua Data' ditekan
    if ($request->has('all') && $request->all == 'true') {
        // Jangan tambahkan whereDate atau whereBetween (biarkan query mengambil semua)
        // Kosongkan variabel tanggal agar input kembali menjadi dd/mm/yyyy
        $start_date = null;
        $end_date = null;
    }
    // KONDISI 2: Jika tombol 'Hari ini' ditekan
    elseif ($request->has('today')) {
        $today = date('Y-m-d');
        $query->whereDate('tanggal_keluar', $today);
        $start_date = $today;
        $end_date = $today;
    } 
    // KONDISI 3: Jika menggunakan filter rentang tanggal biasa
    elseif ($request->filled('start_date') && $request->filled('end_date')) {
        $query->whereBetween('tanggal_keluar', [$start_date, $end_date]);
    }

    $data = $query->latest()->get();

    return view('bahan_keluar.index', compact('data', 'bahans', 'start_date', 'end_date'));
}
    public function store(Request $request)
{

    $request->validate([
        'bahan_id' => 'required|exists:bahans,id',
        'jumlah_keluar' => 'required|numeric|min:1',
        'tanggal_keluar' => 'required|date',
    ]);

    $bahan = Bahan::findOrFail($request->bahan_id);
    $stokAwal = $bahan->jumlah_stok;
    $jumlahKeluar = $request->jumlah_keluar;
    $stokSekarang = $stokAwal - $jumlahKeluar;

    BahanKeluar::create([
        'bahan_id' => $request->bahan_id,
        'stok_awal' => $stokAwal,  
        'jumlah_keluar' => $jumlahKeluar,
        'stok_sekarang' => $stokSekarang,
        'tanggal_keluar' => $request->tanggal_keluar,
    ]);
    $bahan->jumlah_stok = $stokSekarang;
    $bahan->save();

    return redirect()->back()->with('success', 'Data bahan keluar berhasil disimpan!');
}
}