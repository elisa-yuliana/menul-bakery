@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="report-card">
            <div class="d-flex align-items-center mb-4">
                <img src="{{ asset('img/icons/clipboard2-data-fill.svg') }}" 
                     class="me-2"
                     style="width: 24px; height: 24px;">
                    <h2 class="mb-0">Laporan Stok Bahan</h2>
                </div>
                <div class="row mb-2">
                    <div class="col-md-2">
                        <div class="card border-left-primary shadow h-100 py-0">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Transaksi</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $laporan->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                 <!-- FILTER -->
                <div class="card shadow border-0" style="border-radius: 8px;">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom">
                        
                        <form method="GET" action="{{ url('/laporan') }}" class="d-flex align-items-center gap-2 m-0">
                            
                            <div class="d-flex align-items-center gap-2">
                                <label class="m-0 small text-muted fw-bold text-nowrap">Pilih Bulan:</label>
                                <select name="bulan" class="form-select form-select-sm" style="width: 150px;" onchange="this.form.submit()">
                                    @for ($m = 1; $m <= 12; $m++)
                                        <option value="{{ $m }}" {{ isset($bulan_terpilih) && $bulan_terpilih == $m ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <button type="submit" name="today" value="true" class="btn btn-light border-dark btn-sm fw-bold text-dark">
                                    Hari ini
                                </button>

                        <a href="{{ route('laporan.pdf', request()->all()) }}"   
                        class="btn btn-danger btn-sm fw-bold text-white d-flex align-items-center">
                            <img src="{{ asset('img/icons/file-pdf-fill.svg') }}" class="me-1 icon-putih" 
                                style="width: 16px; height: 16px;">
                            Export PDF
                        </a>

                        </form>

                        <h6 class="m-0 font-weight-bold text-muted small fw-bold d-none d-md-block">
                            laporan bahan masuk & keluar menul bakery
                        </h6>
                    </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered">
                                        <thead class="table-light">
                                                <tr>
                                                    <th style="width: 5%">No</th>
                                                    <th>Tanggal</th>
                                                    <th>Nama Bahan</th>
                                                    <th>Nama Merek</th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center">Jumlah Awal</th>
                                                    <th class="text-center">Jumlah</th>
                                                    <th class="text-center">Total Stok</th>
                                                    <th class="text-center">Batas Stok Minimal</th>
                                                    <th class="text-center">Keterangan</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($laporan as $index => $item)
                                            {{-- Baris akan otomatis berwarna merah tipis jika stok saat ini di bawah batas minimum --}}
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') }}</td>
                                                    <td><strong>{{ strtoupper($item['nama_bahan']) }}</strong></td>
                                                    <td><strong>{{ strtoupper($item['nama_merek']) }}</strong></td>
                                                    <td class="text-center">
                                                        <span class="badge {{ $item['jenis'] == 'Masuk' ? 'bg-success' : 'bg-danger' }}">
                                                            {{ $item['jenis'] }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        {{ is_numeric($item['stok_awal']) ? (floor($item['stok_awal']) == $item['stok_awal'] ? number_format($item['stok_awal'], 0, ',', '.') : number_format($item['stok_awal'], 1, ',', '.')) : $item['stok_awal'] }}
                                                        <small class="text-muted">{{ $item['satuan'] }}</small>
                                                    </td>
                                                    {{-- Jumlah + Satuan dengan Simbol Dinamis Berdasarkan Jenis --}}
                                                @if($item['jenis'] === 'Masuk')
                                                    <td class="text-success fw-bold text-center">
                                                        +{{ is_numeric($item['jumlah']) ? (floor($item['jumlah']) == $item['jumlah'] ? number_format($item['jumlah'], 0, ',', '.') : number_format($item['jumlah'], 1, ',', '.')) : $item['jumlah'] }} 
                                                        <small class="text-muted">{{ $item['satuan'] }}</small>
                                                    </td>
                                                @else
                                                    <td class="text-danger fw-bold text-center">
                                                        -{{ is_numeric($item['jumlah']) ? (floor($item['jumlah']) == $item['jumlah'] ? number_format($item['jumlah'], 0, ',', '.') : number_format($item['jumlah'], 1, ',', '.')) : $item['jumlah'] }} 
                                                        <small class="text-muted">{{ $item['satuan'] }}</small>
                                                    </td>
                                                @endif
                                                    
                                                    {{-- Total Stok + Satuan (Sudah diperbaiki dengan @if) --}}
                                                    <td class="text-center">
                                                    {{ is_numeric($item['stok_sekarang']) ? (floor($item['stok_sekarang']) == $item['stok_sekarang'] ? number_format($item['stok_sekarang'], 0, ',', '.') : number_format($item['stok_sekarang'], 1, ',', '.')) : $item['stok_sekarang'] }} 
                                                    <small class="text-muted">{{ $item['satuan'] }}</small>
                                                </td>
                                                    
                                                    {{-- Batas Stok (Sudah diperbaiki dengan @if) --}}
                                                <td class="text-center">
                                                    {{ is_numeric($item['stok_minimum']) ? (floor($item['stok_minimum']) == $item['stok_minimum'] ? number_format($item['stok_minimum'], 0, ',', '.') : number_format($item['stok_minimum'], 1, ',', '.')) : $item['stok_minimum'] }} 
                                                    <small class="text-muted">{{ $item['satuan'] }}</small>
                                                </td>
                                                    
                                                    {{-- Kolom Keterangan Indikator --}}
                                                    <td class="text-center">
                                                        @if($item['stok_sekarang'] <= $item['stok_minimum'])
                                                            <span class="badge bg-danger text-white px-2 py-1" style="font-size: 11px;">Harus restok!</span>
                                                        @else
                                                            <span class="badge bg-light text-success border border-success px-2 py-1" style="font-size: 11px;">Aman</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                        </tbody>
                                </table>
                            </div>
                        </div>
        </div>
    </div>
    @push('scripts')
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/format-rupiah.js') }}"></script>
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/select2.min.js') }}"></script>
    @endpush
@endsection