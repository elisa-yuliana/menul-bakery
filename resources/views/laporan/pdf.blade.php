<!DOCTYPE html>
<html>
<head>
    <title>Laporan Stok Bahan</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #bbb; padding: 8px 6px; }
        th { background-color: #f2f2f2; font-weight: bold; text-align: center; }
        
        /* Helper Alignment */
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        
        /* Status & Indikator Styles */
        .text-masuk { color: #2e7d32; font-weight: bold; }
        .text-keluar { color: #c62828; font-weight: bold; }
        .text-muted { color: #666; font-size: 0.9em; }
        
        /* Keterangan Indikator */
        .status-aman { color: #2e7d32; font-weight: bold; }
        .status-order { color: #c62828; font-weight: bold; }
        
        /* Highlight baris jika di bawah stok minimum */
        .bg-danger-light { background-color: #fffe00; } /* Dompdf render warna tipis lebih aman pakai hex soft atau biarkan putih bersih agar terbaca */
    </style>
</head>
<body>
    <h2 style="text-align: center; margin-bottom: 5px; font-family: sans-serif;">LAPORAN STOK BAHAN - MENUL BAKERY</h2>
<p style="text-align: center; margin-top: 0; font-size: 13px; font-family: sans-serif; color: #495057;">
    Periode: 
    @if(!empty($bulan_terpilih))
        {{-- Sekarang ini akan mendeteksi variabel dengan sukses dan mencetak nama bulannya --}}
        {{ \Carbon\Carbon::create()->month($bulan_terpilih)->isoFormat('MMMM') }} {{ $tahun_terpilih }}
    @else
        Semua Periode Data
    @endif
</p>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="25%">Nama Bahan</th>
                <th width="10%">Status</th>
                <th width="15%">Jumlah Awal</th>
                <th width="15%">Jumlah</th>
                <th width="15%">Total Stok</th>
                <th width="15%">Batas Stok Minimal</th>
                <th width="15%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporan as $index => $item)
            <tr class="{{ $item['stok_sekarang'] <= $item['stok_minimum'] ? 'bg-danger-light' : '' }}">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') }}</td>
                <td class="text-left"><strong>{{ strtoupper($item['nama_bahan']) }}</strong></td>
                <td class="text-center {{ $item['jenis'] == 'Masuk' ? 'text-masuk' : 'text-keluar' }}">
                    {{ $item['jenis'] }}
                </td>
                <td class="text-center">
                    {{ is_numeric($item['stok_awal']) ? (floor($item['stok_awal']) == $item['stok_awal'] ? number_format($item['stok_awal'], 0, ',', '.') : number_format($item['stok_awal'], 1, ',', '.')) : $item['stok_awal'] }}
                    <small class="text-muted">{{ $item['satuan'] }}</small>
                </td>
                {{-- Jumlah + Satuan dengan Simbol Dinamis Berdasarkan Jenis --}}
                @if($item['jenis'] === 'Masuk')
                    <td style="color: #28a745; font-weight: bold; text-align: center;">
                        +{{ is_numeric($item['jumlah']) ? (floor($item['jumlah']) == $item['jumlah'] ? number_format($item['jumlah'], 0, ',', '.') : number_format($item['jumlah'], 1, ',', '.')) : $item['jumlah'] }} 
                        <small style="color: #6c757d;">{{ $item['satuan'] }}</small>
                    </td>
                @else
                    <td style="color: #dc3545; font-weight: bold; text-align: center;">
                        -{{ is_numeric($item['jumlah']) ? (floor($item['jumlah']) == $item['jumlah'] ? number_format($item['jumlah'], 0, ',', '.') : number_format($item['jumlah'], 1, ',', '.')) : $item['jumlah'] }} 
                        <small style="color: #6c757d;">{{ $item['satuan'] }}</small>
                    </td>
                @endif
                
                {{-- Stok Sisa + Satuan --}}
                <td class="text-center" style="font-weight: bold;">
                    {{ is_numeric($item['stok_sekarang']) ? (floor($item['stok_sekarang']) == $item['stok_sekarang'] ? number_format($item['stok_sekarang'], 0, ',', '.') : number_format($item['stok_sekarang'], 1, ',', '.')) : $item['stok_sekarang'] }}
                    @if(!empty($item['satuan']))
                        <span class="text-muted">{{ $item['satuan'] }}</span>
                    @endif
                </td>
                
                {{-- Batas Stok Minimal + Satuan --}}
                <td class="text-center">
                    {{ $item['stok_minimum'] }} 
                    @if(!empty($item['satuan']))
                        <span class="text-muted">{{ $item['satuan'] }}</span>
                    @endif
                </td>
                
                {{-- Keterangan Indikator --}}
                <td class="text-center">
                    @if($item['stok_sekarang'] <= $item['stok_minimum'])
                        <span class="status-order">Harus Order Lagi!</span>
                    @else
                        <span class="status-aman">Aman</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>