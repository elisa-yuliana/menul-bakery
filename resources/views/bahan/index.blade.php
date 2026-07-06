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
            <span class="input-group-text bg-primary text-white">Cari</span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success m-3 alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger m-3 alert-dismissible fade show" role="alert">
            <strong>Gagal!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Bahan</th>
                        <th>Nama Merek</th>
                        <th>Kategori</th>
                        <th>Total Stok Saat Ini</th>
                        <th>Stok Minimum</th>
                        <th>Satuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
    @php $No = 1; @endphp

    @forelse($bahans as $bahan)
        @php
            $infoMinim = ($bahan->jumlah_stok <= $bahan->stok_minimum);
            $rowClass = $infoMinim ? 'table-danger' : '';
        @endphp

        <tr class="{{ $rowClass }}">
            <td>{{ $No++ }}</td>
            <td>
                <strong>{{ $bahan->nama_bahan }}</strong>
            </td>
            <td>{{ $bahan->nama_merek }}</td>
            <td>{{ $bahan->kategori }}</td>
            <td>
                <span class="fw-bold">{{ number_format($bahan->jumlah_stok, 0, ',', '.') }}</span>
            </td>
            <td>{{ number_format($bahan->stok_minimum, 0, ',', '.') }}</td>
            <td>{{ $bahan->satuanProduksi->nama_satuan ?? 'gram' }}</td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-info text-white fw-bold me-1" data-bs-toggle="modal" data-bs-target="#modalDetailBatch{{ $bahan->id }}">
                    Detail
                </button>
                <a href="{{ route('bahan.edit', $bahan->id) }}" class="btn btn-sm btn-warning fw-bold">Edit</a>
                <button type="button" class="btn btn-sm btn-danger fw-bold" data-bs-toggle="modal" data-bs-target="#modalHapus{{ $bahan->id }}">
                    Hapus
                </button>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="text-center text-muted py-3">Tidak ada data bahan.</td>
        </tr>
    @endforelse
</tbody>
</table> </div> </div> </div> @foreach($bahans as $bahan)
    <div class="modal fade" id="modalDetailBatch{{ $bahan->id }}" tabindex="-1" aria-labelledby="modalDetailLabel{{ $bahan->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="modalDetailLabel{{ $bahan->id }}"> Detail Batch Stok: {{ $bahan->nama_bahan }} ({{ $bahan->nama_merek ?? '-' }})</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted">Berikut rincian stok aktif yang diurutkan berdasarkan <strong>Masa Kedaluwarsa</strong>:</p>
                    
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover text-center align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No.Batch</th>
                                    <th>Jumlah</th>
                                    <th>Harga Beli</th>
                                    <th>Tanggal Expired</th>
                                    <th>Pembayaran</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Status Bahan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $activeBatches = $bahan->batches->where('stok_sisa', '>', 0)->sortBy('tanggal_expired');
                                    $loopIndex = 0;
                                @endphp

                                @forelse($activeBatches as $batch)
                                    @php
                                        $hariIni = \Carbon\Carbon::today();
                                        $tujuhHariLagi = \Carbon\Carbon::today()->addDays(7);
                                        $isTelat = false;

                                        if ($batch->metode_pembayaran == 'tempo' && $batch->tanggal_jatuh_tempo) {
                                            $tglTempo = \Carbon\Carbon::parse($batch->tanggal_jatuh_tempo)->startOfDay();
                                            $isTelat = $tglTempo->isPast() && !$tglTempo->isToday();
                                        }
                                        
                                        $loopIndex++;
                                    @endphp
                                    <tr class="{{ $isTelat ? 'table-warning' : '' }}">
                                        <td><code class="text-dark fw-bold">{{ $batch->nomor_batch ?? 'BATCH-'.$batch->id }}</code></td>
                                        <td class="fw-bold text-primary">{{ number_format($batch->stok_sisa, 0, ',', '.') }} {{ $bahan->satuanProduksi->nama_satuan ?? 'gram' }}</td>
                                        <td>Rp {{ number_format($batch->harga, 0, ',', '.') }}</td>
                                        <td>{{ $batch->tanggal_expired ? \Carbon\Carbon::parse($batch->tanggal_expired)->format('d-m-Y') : '-' }}</td>
                                        <td>
                                            <span class="badge {{ $batch->metode_pembayaran == 'tempo' ? 'bg-danger' : 'bg-success' }}">
                                                {{ ucfirst($batch->metode_pembayaran) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($isTelat)
                                                <span class="text-danger fw-bold">{{ \Carbon\Carbon::parse($batch->tanggal_jatuh_tempo)->format('d-m-Y') }} (TELAT)</span>
                                            @else
                                                {{ $batch->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($batch->tanggal_jatuh_tempo)->format('d-m-Y') : '-' }}
                                            @endif
                                        </td>
                                        <td>
                                            @if($loopIndex === 1)
                                                <span class="badge bg-warning text-dark">Prioritas Utama</span>
                                            @else
                                                <span class="badge bg-light text-muted">Antrean {{ $loopIndex }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-2">Tidak ada batch aktif untuk bahan ini. Silakan lakukan transaksi Bahan Masuk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHapus{{ $bahan->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Konfirmasi Hapus Data Bahan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p>Apakah Anda yakin ingin menghapus data bahan <strong>{{ $bahan->nama_bahan }}</strong>?</p>
                    <p class="text-danger small font-weight-bold">Peringatan: Menghapus data induk akan menghapus semua antrean transaksi batch masuk/keluar terkait bahan ini secara permanen.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('bahan.destroy', $bahan->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Ya, Hapus Semua</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach
            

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
                        <input type="text" name="nama_merek" class="form-control" placeholder="optional">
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
                        <label class="form-label">Jumlah Stok Pembelian</label>
                        <input type="number" name="jumlah_stok" class="form-control" value="0" min="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Satuan Pembelian (Satuan Besar)</label>
                        <select name="satuan_pembelian_id" class="form-select" required>
                            <option value="">-- Pilih Satuan Pembelian --</option>
                            @foreach($daftarSatuan as $satuan)
                                <option value="{{ $satuan->id }}">{{ $satuan->nama_satuan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Satuan Produksi / kecil (Acuan Resep Dapur)</label>
                        <select name="satuan_produksi_id" class="form-select" required>
                            <option value="">-- Pilih Satuan Produksi --</option>
                            @foreach($daftarSatuan as $satuan)
                                <option value="{{ $satuan->id }}">{{ $satuan->nama_satuan }}</option>
                            @endforeach
                        </select>                   
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konversi nilai (1 Satuan Besar = Berapa Satuan kecil?)</label>
                        <input type="number" name="konversi_nilai" class="form-control" placeholder="Contoh: Jika 1 Karung isi 25 kg, ketik 25000" min="1" required>
                        <small class="text-muted">Isi angka 1 jika satuan beli dan produksinya sama.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga Beli (RP)</label>
                        <input type="text" class="form-control input-harga" id="harga_display" data-target="harga" value="{{ old('harga', 0) }}">
                        <input type="hidden" name="harga" id="harga" value="{{ old('harga', 0) }}">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tanggal Expired</label>
                        <input type="date" name="tanggal_expired" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Stok Minimum Warning (Gunakan Satuan kecil)</label>
                        <input type="number" name="stok_minimum" class="form-control" value="0" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Metode Pembayaran</label>
                        <select name="metode_pembayaran" id="metodePembayaran" class="form-select" onchange="toggleJatuhTempoModal(this.value)" required>
                            <option value="cash">Cash / Tunai</option>
                            <option value="tempo">Tempo / Kredit</option>
                        </select>
                    </div>

                    <div id="kolomTempo" class="d-none border p-3 rounded bg-light">
                        <div class="mb-3">
                            <label class="form-label small font-weight-bold">Jenis / Keterangan Tempo</label>
                            <input type="text" name="jenis_tempo" class="form-control" placeholder="Misal: Nota Toko, Supplier Tepung">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small font-weight-bold text-danger">Tanggal Jatuh Tempo</label>
                            <input type="date" name="tanggal_jatuh_tempo" id="inputJatuhTempo" class="form-control">
                        </div>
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
<script src="{{ asset('js/bahan.js') }}"></script> 
<script>
    // Pastikan fungsi toggle jatuh tempo tetap berjalan aman
    function toggleJatuhTempoModal(val) {
        const kolomTempo = document.getElementById('kolomTempo');
        const inputJatuhTempo = document.getElementById('inputJatuhTempo');
        if (val === 'tempo') {
            kolomTempo.classList.remove('d-none');
            inputJatuhTempo.required = true;
        } else {
            kolomTempo.classList.add('d-none');
            inputJatuhTempo.required = false;
            inputJatuhTempo.value = '';
        }
    }
</script>
@endpush