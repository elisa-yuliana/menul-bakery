@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header text-primary d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Stok Bahan Roti</h5>
        <div>
            <button type="button" class="btn btn-primary btn-sm fw-bold text-light" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Bahan
            </button>
        </div>
    </div>
    
    <div class="search-container p-3">
        <div class="input-group">
            <input type="text" id="cariBahan" class="form-control" placeholder="Ketik nama bahan untuk mencari...">
            <span class="input-group-text bg-primary text-white">
                Cari
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success m-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Bahan</th>
                        <th>Nama Merek</th>
                        <th>Kategori</th>
                        <th>Stok Saat Ini</th>
                        <th>Harga Beli</th>
                        <th>Tanggal Expired</th>
                        <th>Stok Minimum</th>
                        <th>Pembayaran</th>
                        <th>Jatuh Tempo</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $No = 1; @endphp

                    @forelse($bahans as $bahan)
                        @php
                            $hariIni = \Carbon\Carbon::today();
                            $tujuhHariLagi = \Carbon\Carbon::today()->addDays(7);

                            // 1. Cek Stok Minim
                            $infoMinim = ($bahan->jumlah_stok <= $bahan->stok_minimum);

                            // 2. Logika Jatuh Tempo
                            $isTelat = false;
                            $isWarning = false; 

                            if ($bahan->metode_pembayaran == 'tempo' && $bahan->tanggal_jatuh_tempo) {
                                $tglTempo = \Carbon\Carbon::parse($bahan->tanggal_jatuh_tempo)->startOfDay();
                                $isTelat = $tglTempo->isPast() && !$tglTempo->isToday();
                                $isWarning = $tglTempo->between($hariIni, $tujuhHariLagi);
                            }

                            // 3. Tentukan class baris
                            $rowClass = '';
                            if ($infoMinim) {
                                $rowClass = 'table-danger'; 
                            } elseif ($isWarning || $isTelat) {
                                $rowClass = 'table-warning'; 
                            }
                        @endphp

                        <tr class="{{ $rowClass }}">
                            <td>{{ $No++ }}</td>
                            <td>{{ $bahan->nama_bahan }}</td>
                            <td>{{ $bahan->nama_merek }}</td>
                            <td>{{ $bahan->kategori }}</td>
                            
                            <!-- Menampilkan Stok Utama dalam Satuan Terkecil (Database Real) -->
                            <td>
                                {{ number_format($bahan->jumlah_stok, 0, ',', '.') }} {{ $bahan->satuan_terkecil }}
                            </td>
                            
                            <td>Rp {{ number_format($bahan->harga, 0, ',', '.') }}</td>
                            <td>{{ \Carbon\Carbon::parse($bahan->tanggal_expired)->format('d-m-Y') }}</td>
                            
                            <!-- Menampilkan Stok Minimum dalam Satuan Terkecil -->
                            <td>
                                {{ number_format($bahan->stok_minimum, 0, ',', '.') }} {{ $bahan->satuan_terkecil }}
                            </td>
                            
                            <td>
                                <span class="badge {{ $bahan->metode_pembayaran == 'tempo' ? 'bg-danger' : 'bg-success' }}">
                                    {{ $bahan->metode_pembayaran }}
                                </span>
                            </td>
                            <td>
                                @if($isTelat)
                                    <b class="text-danger">{{ \Carbon\Carbon::parse($bahan->tanggal_jatuh_tempo)->format('d-m-Y') }} (TELAT)</b>
                                @else
                                    {{ $bahan->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($bahan->tanggal_jatuh_tempo)->format('d-m-Y') : '-' }}
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('bahan.edit', $bahan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus{{ $bahan->id }}">
                                    Hapus
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Hapus -->
                        <div class="modal fade" id="modalHapus{{ $bahan->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <p>Apakah Anda yakin ingin menghapus bahan <strong>{{ $bahan->nama_bahan }}</strong>?</p>
                                        <p class="text-muted small">Tindakan ini tidak dapat dibatalkan dan akan menghapus histori terkait bahan ini.</p>
                                    </div>
                                    <div class="modal-footer justify-content-center">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <form action="{{ route('bahan.destroy', $bahan->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-success">Ya, Hapus Data</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center">Tidak ada data bahan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div> 
</div>

<!-- Modal Tambah Bahan Baru -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('bahan.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Bahan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Bahan</label>
                        <input type="text" name="nama_bahan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Merek</label>
                        <input type="text" name="nama_merek" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="Tepung">Tepung</option>
                            <option value="Filling">Filling</option>
                            <option value="Mentega">Mentega</option>
                            <option value="Pelengkap">Pelengkap</option>
                            <option value="Topping">Topping</option>
                            <option value="Kemasan">Kemasan</option>
                            <option value="Susu">Susu</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Jumlah Stok (Berdasarkan Satuan Pembelian)</label>
                        <input type="number" name="jumlah_stok" class="form-control" value="0" min="0" required>
                    </div>

                    <!-- 1. Satuan Beli (Satuan Besar) -->
                    <div class="mb-3">
                        <label class="form-label">Satuan Pembelian (Satuan Besar)</label>
                        <select name="satuan" class="form-select">
                            <option value="Karung">Karung</option>
                            <option value ="pcs">pcs</option>
                            <option value="Sak">Sak</option>
                            <option value="Dus">Dus</option>
                            <option value="Bungkus">Bungkus</option>
                            <option value="kg">kg (kilogram)</option>
                            <option value="liter">liter</option>
                            <option value="Botol">Botol</option>
                            <option value="Pouch">Pouch</option>
                        </select>
                    </div>

                    <!-- 2. Tambahan: Satuan Terkecil / Produksi -->
                    <div class="mb-3">
                        <label class="form-label">Satuan Produksi / Terkecil (Acuan Resep Dapur)</label>
                        <select name="satuan_terkecil" class="form-select">
                            <option value="gram">gram (g)</option>
                            <option value="ml">ml (mililiter)</option>
                            <option value="pcs">pcs / lembar</option>
                        </select>
                    </div>

                    <!-- 3. Tambahan: Nilai Konversi Bertingkat -->
                    <div class="mb-3">
                        <label class="form-label">Konversi nilai (1 Satuan Besar = Berapa Satuan Terkecil?)</label>
                        <input type="number" name="konversi_nilai" class="form-control" placeholder="Contoh: Jika 1 Karung isi 25 kg, ketik 25000" min="1" required>
                        <small class="text-muted">Isi angka 1 jika satuan beli dan satuan produksinya sama (misal: beli bungkus, pakai bungkus).</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga Beli Per Satuan Besar</label>
                        <input type="text" class="form-control input-harga" id="harga_display" data-target="harga" value="{{ old('harga', 0) }}">
                        <input type="hidden" name="harga" id="harga" value="{{ old('harga', 0) }}">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tanggal Expired</label>
                        <input type="date" name="tanggal_expired" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Stok Minimum Warning (Gunakan Satuan Terkecil/Gram)</label>
                        <input type="number" name="stok_minimum" class="form-control" value="0" placeholder="Contoh: ketik 1000 untuk batas aman 1 kg" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select" onchange="toggleJatuhTempo(this.value)" required>
                            <option value="cash">Cash</option>
                            <option value="tempo">Tempo</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jatuh Tempo</label>
                        <input type="date" name="tanggal_jatuh_tempo" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/format-rupiah.js') }}"></script>
<script src="{{ asset('js/search-bahan.js') }}"></script>
<script>
    // Pastikan fungsi toggle jatuh tempo tetap berjalan aman
    function toggleJatuhTempo(val) {
        const inputTempo = document.getElementsByName('tanggal_jatuh_tempo')[0];
        if(val === 'cash') {
            inputTempo.value = '';
            inputTempo.disabled = true;
        } else {
            inputTempo.disabled = false;
        }
    }
    // Jalankan sekali saat load halaman awal
    toggleJatuhTempo('cash');
</script>
@endpush