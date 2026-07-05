<?php

namespace App\Http\Controllers;

use App\Models\Roti;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; // Tambahkan facade DB untuk transaction

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $rotis = Roti::all(); 
        if ($request->has('hari_ini') || !$request->filled('dari_tanggal') || !$request->filled('sampai_tanggal')) {
            $dari_tanggal = \Carbon\Carbon::today()->toDateString();
            $sampai_tanggal = \Carbon\Carbon::today()->toDateString();
            
            $riwayatPenjualan = Penjualan::with('roti')
                ->whereDate('tanggal_terjual', \Carbon\Carbon::today())
                ->orderBy('tanggal_terjual', 'desc')
                ->get();
        } else {
            // filter rentang tanggal
            $dari_tanggal = $request->dari_tanggal;
            $sampai_tanggal = $request->sampai_tanggal;

            $riwayatPenjualan = Penjualan::with('roti')
                ->whereBetween('tanggal_terjual', [$dari_tanggal, $sampai_tanggal])
                ->orderBy('tanggal_terjual', 'desc')
                ->get();
        }

        return view('penjualan.index', compact('rotis', 'riwayatPenjualan', 'dari_tanggal', 'sampai_tanggal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'roti_id' => 'required|exists:rotis,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_terjual' => 'required|date'
        ]);

        // 1. Ambil data roti sekalian dengan data resepnya (relasi bahans)
        $roti = Roti::with('bahans')->findOrFail($request->roti_id);
        $harga_satuan = $roti->harga_jual;
        $subtotal = $harga_satuan * $request->jumlah;

        // 2. Mulai Database Transaction untuk keamanan data stok
        DB::beginTransaction();
        try {
            
            // 3. Loop untuk cek kecukupan bahan baku terlebih dahulu
            foreach ($roti->bahans as $bahan) {
                $bahanDibutuhkan = $bahan->pivot->jumlah_dibutuhkan;
                $porsiResep = $bahan->pivot->porsi_resep;

                // Rumus Batch: (Jumlah Penjualan / Porsi Standar) * Takaran Bahan
                $totalPengurangan = ($request->jumlah / $porsiResep) * $bahanDibutuhkan;

                // Validasi: Jika stok di gudang tidak mencukupi, gagalkan transaksi
                if ($bahan->stok < $totalPengurangan) {
                    DB::rollBack();
                    return redirect()->back()->with('error', "Stok gagal dikurangi! Bahan '{$bahan->nama_bahan}' kurang. Dibutuhkan " . round($totalPengurangan, 2) . " {$bahan->satuan}.");
                }

                // Kurangi stok bahan baku
                $bahan->decrement('stok', $totalPengurangan);
            }

            // 4. Jika semua bahan aman, simpan data penjualan
            Penjualan::create([
                'roti_id' => $request->roti_id,
                'jumlah' => $request->jumlah,
                'harga_satuan' => $harga_satuan,
                'subtotal' => $subtotal,
                'tanggal_terjual' => $request->tanggal_terjual
            ]);

            // Simpan semua perubahan secara permanen ke database
            DB::commit();
            return redirect()->back()->with('success', 'Data penjualan berhasil dicatat dan stok bahan otomatis terpotong!');

        } catch (\Exception $e) {
            // Batalkan semua perubahan jika ada error tidak terduga
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function rotiIndex()
    {
        $rotis = Roti::all();
        return view('penjualan.roti', compact('rotis'));
    }

    public function rotiStore(Request $request)
    {
        $request->validate([
            'nama_roti' => 'required|string|max:255',
            'harga_jual' => 'nullable|string|max:255',
            'kategori' => 'nullable|string|max:255',
        ]);

        Roti::create($request->all());

        return redirect()->back()->with('success', 'Varian roti baru berhasil ditambahkan!');
    }

    public function rotiUpdate(Request $request, $id)
    {
        $request->validate([
            'nama_roti' => 'required',
            'harga_jual' => 'nullable|string|max:255',
            'kategori' => 'nullable|string|max:255',
        ]);

        $roti = Roti::findOrFail($id);
        $roti->update($request->all());

        return redirect()->route('roti.index')->with('success', 'Data diperbarui!');
    }

    public function rotiDestroy($id)
    {
        $roti = Roti::findOrFail($id);
        $roti->delete();

        return redirect()->back()->with('success', 'Data roti berhasil dihapus!');
    }
    public function rotiResepStore(Request $request, $id)
    {
        $request->validate([
            'porsi_resep' => 'required|integer|min:1',
            'bahan_id' => 'required|array',
            'bahan_id.*' => 'exists:bahans,id',
            'jumlah_dibutuhkan' => 'required|array',
            'jumlah_dibutuhkan.*' => 'numeric|min:0.001',
        ]);

        $roti = Roti::findOrFail($id);

        $dataSync = [];
        foreach ($request->bahan_id as $index => $bahanId) {
            $dataSync[$bahanId] = [
                'jumlah_dibutuhkan' => $request->jumlah_dibutuhkan[$index],
                'porsi_resep' => $request->porsi_resep,
            ];
        }

        $roti->bahans()->sync($dataSync);

        return redirect()->back()->with('success', 'Resep adonan berhasil diperbarui!');
    }
}