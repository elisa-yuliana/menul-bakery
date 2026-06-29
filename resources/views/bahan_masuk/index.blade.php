@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header text-success d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Daftar Bahan Masuk</h3>

        <div class="header-actions d-flex align-items-center py-1 mt-2">
            <form action="{{ route('bahan_masuk.index') }}" method="GET" class="filter-form">
                <label class="text-dark">Dari:</label>
                <input type="date" name="start_date" value="{{ $start_date ?? '' }}" class="input-date border-dark">
                <label class="text-dark">Sampai:</label>
                <input type="date" name="end_date" value="{{ $end_date ?? '' }}" class="input-date border-dark">
                <button type="submit" class="btn btn-light border-dark btn-sm fw-bold text-dark">Filter</button>

                <button type="submit" name="today" value="true" class="btn btn-light border-dark btn-sm fw-bold text-dark">
                    Hari ini
                </button>

                <button type="submit" name="all" value="true" class="btn btn-light border-dark btn-sm fw-bold text-dark">
                    Semua Data
                </button>

                <button type="button" class="btn btn-light border-dark btn-sm fw-bold text-dark" data-bs-toggle="modal" data-bs-target="#modalTambahBahan">
                    Input Bahan Masuk
                </button>
            </form>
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
                        <th>Tanggal</th>
                        <th>Bahan</th>
                        <th>Jumlah Stok Awal</th>
                        <th>Jumlah Stok Tambah</th>
                        <th>Jumlah Total</th>
                        <th>Tanggal Expired</th>
                    </tr>
                </thead>
               <tbody>
    @forelse($data as $index => $d)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ \Carbon\Carbon::parse($d->tanggal_masuk)->format('d-m-Y') }}</td>
        <td><strong>{{ $d->bahan->nama_bahan }}</strong></td>
        
        <td>
            {{ number_format($d->stok_awal, 0, ',', '.') }}
            <span class="text-muted small">{{ $d->bahan->satuanProduksi->nama_satuan ?? 'pcs' }}</span>
        </td>

        <td>
            {{ number_format($d->jumlah_masuk, 0, ',', '.') }} 
            <span class="text-muted small">{{ $d->bahan->satuanProduksi->nama_satuan ?? 'pcs' }}</span>
        </td>

        <td>
            <span class="fw-bold text-primary">{{ number_format($d->stok_sekarang, 0, ',', '.') }}</span> 
            <span class="text-muted small">{{ $d->bahan->satuanProduksi->nama_satuan ?? 'pcs' }}</span>
        </td>
        
        <td>{{ \Carbon\Carbon::parse($d->tanggal_expired)->format('d-m-Y') }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="7" class="text-center text-muted py-3">Tidak ada data bahan masuk.</td>
    </tr>
    @endforelse
</tbody>
            </table>
        </div>
    </div>
</div>
                
<div class="modal fade" id="modalTambahBahan" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Input Bahan Masuk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('bahan_masuk.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Cari Bahan</label>
                        <select id="selectBahanMasuk" name="bahan_id" class="form-select js-select2" style="width: 100%" required>
                            <option value="">-- Pilih Bahan --</option>
                            @foreach($bahans as $b)
                                <option value="{{ $b->id }}" 
                                        data-satuan="{{ $b->satuanPembelian->nama_satuan ?? 'Satuan' }}"
                                        data-satuan-produksi="{{ $b->satuanProduksi->nama_satuan ?? 'pcs' }}"
                                        data-nilai-konversi="{{ $b->konversi_nilai ?? 1 }}">
                                    {{ $b->nama_bahan }} (Sisa: {{ number_format($b->jumlah_stok, 0, ',', '.') }} {{ $b->satuanProduksi->nama_satuan ?? '' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3 d-none" id="containerPilihanSatuan">
                        <label class="form-label font-weight-bold text-secondary small">PILIH ACUAN SATUAN INPUT</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input radio-satuan" type="radio" name="jenis_satuan" id="radioSatuanUtama" value="satuan" checked>
                                <label class="form-check-label" for="radioSatuanUtama">
                                    Satuan Besar (<span id="txtSatuanBiasa">-</span>)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input radio-satuan" type="radio" name="jenis_satuan" id="radioProduksi" value="terkecil">
                                <label class="form-check-label" for="radioProduksi">
                                    Satuan Terkecil (<span id="txtSatuanProduksi">-</span>)
                                </label>
                            </div>
                        </div>
                        <small class="text-muted d-block mt-1 dynamic-hint"></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah Masuk</label>
                        <div class="input-group">
                            <input type="number" name="jumlah_masuk" id="inputJumlahMasuk" step="any" class="form-control" placeholder="0" required>
                            <span class="input-group-text bg-light text-dark label-satuan-statis" style="min-width: 80px; text-align: center;">-</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga Beli Total Nota (Rp)</label>
                        <input type="number" name="harga" class="form-control" placeholder="Rp 0" min="0" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Expired</label>
                            <input type="date" name="tanggal_expired" class="form-control" value="{{ date('Y-m-d', strtotime('+3 months')) }}" required>
                        </div>
                    </div>

                    <hr>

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
<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/select2.min.js') }}"></script>
<script>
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

    $(document).ready(function() {
        // Init Select2
        $('.js-select2').select2({
            dropdownParent: $('#modalTambahBahan'),
            placeholder: "-- Pilih Bahan --",
            allowClear: true
        });

        // LOGIKA PILIHAN SATUAN DINAMIS
        $('#selectBahanMasuk').on('change', function() {
            var selectedOpt = $(this).find(':selected');
            
            if ($(this).val() === "") {
                $('#containerPilihanSatuan').addClass('d-none');
                $('.label-satuan-statis').text('-');
                return;
            }

            var satuanDasar = selectedOpt.data('satuan');
            var satuanProduksi = selectedOpt.data('satuan-produksi');
            var nilaiKonversi = selectedOpt.data('nilai-konversi');

            // Set teks pada label opsi radio button
            $('#txtSatuanBiasa').text(satuanDasar);
            $('#txtSatuanProduksi').text(satuanProduksi);
            
            // Tampilkan container radio button
            $('#containerPilihanSatuan').removeClass('d-none');

            // Update label input utama
            updateLabelDanPetunjuk(satuanDasar, satuanProduksi, nilaiKonversi);
        });

        // Deteksi perubahan radio button
        $('.radio-satuan').on('change', function() {
            var selectedOpt = $('#selectBahanMasuk').find(':selected');
            var satuanDasar = selectedOpt.data('satuan');
            var satuanProduksi = selectedOpt.data('satuan-produksi');
            var nilaiKonversi = selectedOpt.data('nilai-konversi');

            updateLabelDanPetunjuk(satuanDasar, satuanProduksi, nilaiKonversi);
        });

        function updateLabelDanPetunjuk(dasar, produksi, konversi) {
            var jenisSatuanTerpilih = $('.radio-satuan:checked').val();

            if (jenisSatuanTerpilih === 'satuan') {
                $('.label-satuan-statis').text(dasar);
                $('.dynamic-hint').html(`💡 Input 1 <b>${dasar}</b> otomatis akan menambah stok sebanyak <b>${konversi} ${produksi}</b>.`);
            } else {
                // PERBAIKAN: Diubah dari 'terkecil' menjadi 'produksi' agar tidak undefined
                $('.label-satuan-statis').text(produksi);
                $('.dynamic-hint').html(`💡 Input akan langsung masuk dan dihitung dalam unit <b>${produksi}</b>.`);
            }
        }
    });
</script>
@endpush