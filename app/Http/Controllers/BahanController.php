<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahan;
use Carbon\Carbon;

class BahanController extends Controller
{
    public function index()
    {
        $bahans = Bahan::all();
        $hariIni = Carbon::today();
        $hseminggu = Carbon::now()->addDays(7)->toDateString();
        $datajatuhtempo = Bahan::jatuhTempoKritis($hseminggu)->orderBy('tanggal_jatuh_tempo', 'asc')->get();
        return view('bahan.index', compact('bahans','datajatuhtempo'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nama_bahan'        => 'required|string|max:255',
            'satuan'            => 'required|string',          // Contoh: Dus, Karung
            'satuan_terkecil'   => 'required|string',          // Contoh: pcs, gram
            'konversi_nilai'    => 'required|numeric|min:1',   
            'jumlah_stok'       => 'required|numeric|min:0',
            'stok_minimum'      => 'required|numeric|min:0',
            'harga'             => 'required|numeric|min:0',
            'nama_merek'        => 'nullable|string',
            'kategori'          => 'required|string',
            'tanggal_expired'   => 'required|date',
            'metode_pembayaran' => 'required|string',
            'jenis_tempo'       => 'nullable|string',
            'tanggal_jatuh_tempo' => 'nullable|date',
        ]);

        // 2. Ambil semua input untuk diolah
        $data = $request->all();

        // Jika metode pembayaran cash, bersihkan field tempo
        if ($request->metode_pembayaran == 'cash') {
            $data['tanggal_jatuh_tempo'] = null;
            $data['jenis_tempo'] = null;
        }

        // --- PROSES KONVERSI OTOMATIS SEBELUM SIMPAN ---
        // Misal: Input 1 Karung dengan Nilai Konversi 25000 (gram) -> stok disimpan menjadi 25000
        $data['jumlah_stok'] = $request->jumlah_stok * $request->konversi_nilai;

        // 3. Simpan ke Database (CUKUP SATU KALI PANGGIL)
        Bahan::create($data);

        return redirect()->route('bahan.index')->with('success', 'Bahan berhasil ditambahkan dengan konversi satuan.');
    }

    public function edit($id)
    {
        $bahan = Bahan::findOrFail($id);
        return view('bahan.edit', compact('bahan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_bahan'        => 'required',
            'nama_merek'        => 'nullable|string|max:255',
            'kategori'          => 'required',
            'jumlah_stok'       => 'required|numeric', 
            'satuan'            => 'nullable|string',
            'satuan_terkecil'   => 'required',
            'konversi_nilai'    => 'required|numeric',
            'harga'             => 'required|numeric',
            'tanggal_expired'   => 'required|date',
            'stok_minimum'      => 'required|numeric',
            'metode_pembayaran' => 'required',
            'jenis_tempo'       => 'nullable|string',
            'tanggal_jatuh_tempo' => 'nullable|date',
        ]);
        
        $data = $request->all();

        if ($request->metode_pembayaran == 'cash') {
            $data['tanggal_jatuh_tempo'] = null;
            $data['jenis_tempo'] = null;
        }

        // Konversi otomatis saat update data bahan jika diperlukan
        $data['jumlah_stok'] = $request->jumlah_stok * $request->konversi_nilai;

        $bahan = Bahan::findOrFail($id);
        $bahan->update($data);

        return redirect()->route('bahan.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $bahan = Bahan::findOrFail($id);
        $bahan->delete();

        return redirect()->route('bahan.index')->with('success', 'Data dihapus!');
    }
}