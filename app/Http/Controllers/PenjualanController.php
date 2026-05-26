<?php

namespace App\Http\Controllers;

use App\Models\Roti;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PenjualanController extends Controller
{
    // 1. Menampilkan halaman input penjualan
    public function index(Request $request)
{
    $rotis = Roti::all(); 

    // Ambil tanggal dari request, jika kosong ATAU tombol hari_ini ditekan, set langsung ke hari ini
    if ($request->has('hari_ini') || !$request->filled('dari_tanggal') || !$request->filled('sampai_tanggal')) {
        $dari_tanggal = \Carbon\Carbon::today()->toDateString();
        $sampai_tanggal = \Carbon\Carbon::today()->toDateString();
        
        $riwayatPenjualan = Penjualan::with('roti')
            ->whereDate('tanggal_terjual', \Carbon\Carbon::today())
            ->orderBy('tanggal_terjual', 'desc')
            ->get();
    } else {
        // Jika admin mengisi filter rentang tanggal secara manual
        $dari_tanggal = $request->dari_tanggal;
        $sampai_tanggal = $request->sampai_tanggal;

        $riwayatPenjualan = Penjualan::with('roti')
            ->whereBetween('tanggal_terjual', [$dari_tanggal, $sampai_tanggal])
            ->orderBy('tanggal_terjual', 'desc')
            ->get();
    }

    return view('penjualan.index', compact('rotis', 'riwayatPenjualan', 'dari_tanggal', 'sampai_tanggal'));
}
    // 2. Menyimpan data transaksi roti terjual
    public function store(Request $request)
    {
        $request->validate([
            'roti_id' => 'required|exists:rotis,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_terjual' => 'required|date'
        ]);

        // Ambil data roti terpilih untuk mendapatkan harga satuannya
        $roti = Roti::findOrFail($request->roti_id);
        $harga_satuan = $roti->harga_jual;
        $subtotal = $harga_satuan * $request->jumlah;

        // Simpan data ke tabel penjualans
        Penjualan::create([
            'roti_id' => $request->roti_id,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $harga_satuan,
            'subtotal' => $subtotal,
            'tanggal_terjual' => $request->tanggal_terjual

        ]);

        return redirect()->back()->with('success', 'Data penjualan berhasil dicatat!');
    }
    // Menampilkan halaman daftar roti dan form tambah roti
public function rotiIndex()
{
    $rotis = Roti::all();
    return view('penjualan.roti', compact('rotis'));
}

// Menyimpan varian roti baru ke database
public function rotiStore(Request $request)
{
    $request->validate([
        'nama_roti' => 'required|string|max:255',
        'harga_jual' => 'required|integer|min:0',
        'kategori' => 'nullable|string|max:255',
    ]);

    Roti::create($request->all());

    return redirect()->back()->with('success', 'Varian roti baru berhasil ditambahkan!');
}
// Menampilkan form edit untuk varian roti tertentu
// Ubah dari "update" menjadi "rotiUpdate"
public function rotiUpdate(Request $request, $id)
{
    $request->validate([
        'nama_roti' => 'required',
        'harga_jual' => 'required|integer|min:0',
        'kategori' => 'nullable|string|max:255',
    ]);

    $roti = Roti::findOrFail($id);
    $roti->update($request->all());

    return redirect()->route('roti.index')->with('success', 'Data diperbarui!');
}

// Menghapus data roti jika diperlukan
public function rotiDestroy($id)
{
    $roti = Roti::findOrFail($id);
    $roti->delete();

    return redirect()->back()->with('success', 'Data roti berhasil dihapus!');
}
}