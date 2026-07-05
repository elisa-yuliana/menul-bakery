<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahan;
use App\Models\BahanBatch; // 1. IMPORT MODEL BATCH
use App\Models\Satuan; 
use Carbon\Carbon;

class BahanController extends Controller
{
    public function index()
    {
        $bahans = Bahan::with(['satuanPembelian', 'satuanProduksi'])->get();
        
        $daftarSatuan = Satuan::all(); 
        
        // LOGIKA JATUH TEMPO TABEL BATCH
        $hseminggu = Carbon::now()->addDays(7)->toDateString();
        $datajatuhtempo = BahanBatch::with('bahan')
                                    ->jatuhTempoKritis($hseminggu)
                                    ->orderBy('tanggal_jatuh_tempo', 'asc')
                                    ->get();
        
        return view('bahan.index', compact('bahans', 'datajatuhtempo', 'daftarSatuan'));
    }

    public function store(Request $request)
{
    // 1. Validasi input data bahan dan batch awal
    $request->validate([
        'nama_bahan'          => 'required|string|max:255',
        'satuan_pembelian_id' => 'required|exists:satuans,id', 
        'satuan_produksi_id'  => 'required|exists:satuans,id',  
        'konversi_nilai'      => 'required|numeric|min:1',   
        'stok_minimum'        => 'required|numeric|min:0',
        'nama_merek'          => 'nullable|string',
        'kategori'            => 'required|string',
        
        // Validasi tambahan untuk batch awal
        'jumlah_stok'         => 'required|numeric|min:0',
        'harga'               => 'required|numeric|min:0',
        'tanggal_expired'     => 'required|date',
        'metode_pembayaran'   => 'required|in:cash,tempo',
        'jenis_tempo'         => 'required_if:metode_pembayaran,tempo|nullable|string',
        'tanggal_jatuh_tempo' => 'required_if:metode_pembayaran,tempo|nullable|date|after:today',
    ]);

    // Hitung total stok terkecil berdasarkan nilai konversi
    $totalStokTerkecil = $request->jumlah_stok * $request->konversi_nilai;

    // Simpan data induk Master Bahan
    $bahan = Bahan::create([
        'nama_bahan'          => $request->nama_bahan,
        'nama_merek'          => $request->nama_merek,
        'kategori'            => $request->kategori,
        'jumlah_stok'         => $totalStokTerkecil, // Langsung terisi jika ada stok awal
        'satuan_pembelian_id' => $request->satuan_pembelian_id,
        'satuan_produksi_id'  => $request->satuan_produksi_id,
        'konversi_nilai'      => $request->konversi_nilai,
        'stok_minimum'        => $request->stok_minimum,
    ]);

    // 4. Jika user menginputkan stok awal > 0, otomatis buat baris batch pertama
    if ($totalStokTerkecil > 0) {
        $kodeKategori = strtoupper(substr($request->kategori, 0, 3));
        $nomorBatchOtomatis = 'BCH-' . $kodeKategori . '-' . time();

        // Menyimpan ke model BahanBatch (sesuai import nama model Anda)
        BahanBatch::create([
            'bahan_id'            => $bahan->id,
            'nomor_batch'         => $nomorBatchOtomatis,
            'stok_awal'           => $totalStokTerkecil,
            'stok_sisa'           => $totalStokTerkecil,
            'harga'               => $request->harga,
            'tanggal_expired'     => $request->tanggal_expired,
            'metode_pembayaran'  => $request->metode_pembayaran,
            'jenis_tempo'        => $request->metode_pembayaran == 'tempo' ? $request->jenis_tempo : null,
            'tanggal_jatuh_tempo'=> $request->metode_pembayaran == 'tempo' ? $request->tanggal_jatuh_tempo : null,
        ]);
    }

    return redirect()->route('bahan.index')->with('success', 'Bahan baru beserta batch awal berhasil didaftarkan.');
}

    public function edit($id)
    {
        $bahan = Bahan::findOrFail($id);
        $daftarSatuan = Satuan::all(); 
        return view('bahan.edit', compact('bahan', 'daftarSatuan'));
    }

    public function update(Request $request, $id)
    {
        // 4. BERSIHKAN JUGA VALIDASI UPDATE DARI KOLOM BATCH
        $request->validate([
            'nama_bahan'          => 'required|string|max:255',
            'satuan_pembelian_id' => 'required|exists:satuans,id',
            'satuan_produksi_id'  => 'required|exists:satuans,id',
            'konversi_nilai'      => 'required|numeric|min:1',
            'stok_minimum'        => 'required|numeric|min:0',
            'nama_merek'          => 'nullable|string',
            'kategori'            => 'required|string',
        ]);
        
        $bahan = Bahan::findOrFail($id);
        
        // Update data identitas saja, jumlah_stok tidak diubah di sini
        $bahan->update([
            'nama_bahan'          => $request->nama_bahan,
            'nama_merek'          => $request->nama_merek,
            'kategori'            => $request->kategori,
            'satuan_pembelian_id' => $request->satuan_pembelian_id,
            'satuan_produksi_id'  => $request->satuan_produksi_id,
            'konversi_nilai'      => $request->konversi_nilai,
            'stok_minimum'        => $request->stok_minimum,
        ]);

        return redirect()->route('bahan.index')->with('success', 'Data bahan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $bahan = Bahan::findOrFail($id);
        
        // 5. PROTEKSI: Mencegah hapus jika master data masih terikat dengan transaksi batch aktif
        $punyaBatchAktif = $bahan->batches()->count();
        if ($punyaBatchAktif > 0) {
            return redirect()->route('bahan.index')->with('error', 'Bahan tidak bisa dihapus karena masih memiliki stok aktif di dalam batch gudang!');
        }

        $bahan->delete();
        return redirect()->route('bahan.index')->with('success', 'Data bahan berhasil dihapus!');
    }
}