<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahan;
use App\Models\Satuan; // 1. IMPORT MODEL SATUAN
use Carbon\Carbon;

class BahanController extends Controller
{
    public function index()
    {
        // Gunakan eager loading (with) agar query lebih ringan saat mengambil data relasi satuan
        $bahans = Bahan::with(['satuanPembelian', 'satuanProduksi'])->get();
        
        // 2. AMBIL SEMUA DATA SATUAN UNTUK DROPDOWN MODAL
        $daftarSatuan = Satuan::all(); 
        
        $hariIni = Carbon::today();
        $hseminggu = Carbon::now()->addDays(7)->toDateString();
        $datajatuhtempo = Bahan::jatuhTempoKritis($hseminggu)->orderBy('tanggal_jatuh_tempo', 'asc')->get();
        
        // Kirim $daftarSatuan ke view bahan.index
        return view('bahan.index', compact('bahans', 'datajatuhtempo', 'daftarSatuan'));
    }

    public function store(Request $request)
    {
        // 3. SEUSAIKAN VALIDASI MENGGUNAKAN EXISTS DI TABEL SATUANS
        $request->validate([
            'nama_bahan'          => 'required|string|max:255',
            'satuan_pembelian_id' => 'required|exists:satuans,id', // Validasi ID satuan pembelian
            'satuan_produksi_id'  => 'required|exists:satuans,id',  // Validasi ID satuan produksi/terkecil
            'konversi_nilai'      => 'required|numeric|min:1',   
            'jumlah_stok'         => 'required|numeric|min:0',
            'stok_minimum'        => 'required|numeric|min:0',
            'harga'               => 'required|numeric|min:0',
            'nama_merek'          => 'nullable|string',
            'kategori'            => 'required|string',
            'tanggal_expired'     => 'required|date',
            'metode_pembayaran'   => 'required|string',
            'jenis_tempo'         => 'nullable|string',
            'tanggal_jatuh_tempo' => 'nullable|date',
        ]);

        $data = $request->all();

        if ($request->metode_pembayaran == 'cash') {
            $data['tanggal_jatuh_tempo'] = null;
            $data['jenis_tempo'] = null;
        }

        // Proses konversi otomatis sebelum simpan
        $data['jumlah_stok'] = $request->jumlah_stok * $request->konversi_nilai;

        Bahan::create($data);

        return redirect()->route('bahan.index')->with('success', 'Bahan berhasil ditambahkan dengan konversi satuan.');
    }

    public function edit($id)
    {
        $bahan = Bahan::findOrFail($id);
        $daftarSatuan = Satuan::all(); // Sediakan data satuan juga untuk halaman edit jika terpisah
        return view('bahan.edit', compact('bahan', 'daftarSatuan'));
    }

    public function update(Request $request, $id)
    {
        // 4. SESUAIKAN VALIDASI SAMA SEPERTI DI STORE
        $request->validate([
            'nama_bahan'          => 'required',
            'nama_merek'          => 'nullable|string|max:255',
            'kategori'            => 'required',
            'jumlah_stok'         => 'required|numeric', 
            'satuan_pembelian_id' => 'required|exists:satuans,id',
            'satuan_produksi_id'  => 'required|exists:satuans,id',
            'konversi_nilai'      => 'required|numeric',
            'harga'               => 'required|numeric',
            'tanggal_expired'     => 'required|date',
            'stok_minimum'        => 'required|numeric',
            'metode_pembayaran'   => 'required',
            'jenis_tempo'         => 'nullable|string',
            'tanggal_jatuh_tempo' => 'nullable|date',
        ]);
        
        $data = $request->all();

        if ($request->metode_pembayaran == 'cash') {
            $data['tanggal_jatuh_tempo'] = null;
            $data['jenis_tempo'] = null;
        }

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