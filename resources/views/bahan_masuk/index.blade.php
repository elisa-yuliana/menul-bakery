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
        <td>{{ $d->bahan->nama_bahan }}</td>
        
        <!-- 1. Perbaikan Stok Awal: Langsung mengambil data historis stok_awal -->
        <td>
            {{ $d->stok_awal }}
            {{ $d->bahan->satuan_terkecil == 'gram' ? 'g' : $d->bahan->satuan_terkecil }}
        </td>

        <!-- 2. Perbaikan Jumlah Stok Tambah: Menggunakan properti jumlah_masuk asli -->
        <td>
            {{ $d->jumlah_masuk }} 
            {{ $d->bahan->satuan_terkecil == 'gram' ? 'g' : $d->bahan->satuan_terkecil }}
        </td>

        <!-- 3. Perbaikan Jumlah Total: Menggunakan data historis stok_sekarang -->
        <td>
            {{ $d->stok_sekarang }} 
            {{ $d->bahan->satuan_terkecil == 'gram' ? 'g' : $d->bahan->satuan_terkecil }}
        </td>
        
        <td>{{ \Carbon\Carbon::parse($d->tanggal_expired)->format('d-m-Y') }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="7" class="text-center">Tidak ada data bahan masuk.</td>
    </tr>
    @endforelse
</tbody>
            </table>
        </div>
    </div>
</div>
                
<!-- ========================================================= -->
<!--          MODAL INPUT BAHAN MASUK                           -->
<!-- ========================================================= -->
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
                            <option value="">-- Ketik Nama Bahan --</option>
                            @foreach($bahans as $bahan)
                                <option value="{{ $bahan->id }}"
                                        data-satuan="{{ $bahan->satuan ?? 'pax' }}" 
                                        data-satuan-terkecil="{{ $bahan->satuan_terkecil ?? 'gram' }}"
                                        data-nilai-konversi="{{ $bahan->konversi_nilai ?? 1 }}">
                                    {{ $bahan->nama_bahan }} (Sisa: {{ $bahan->jumlah_stok }} {{ $bahan->satuan_terkecil ?? 'gram' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                   <!-- PILIHAN ACUAN SATUAN INPUT -->
<div class="mb-3 d-none" id="containerPilihanSatuan">
    <label class="form-label font-weight-bold text-secondary small">PILIH ACUAN SATUAN INPUT</label>
    <div class="d-flex gap-3">
        <!-- Opsi 1: Satuan Terkecil -->
        <div class="form-check">
            <input class="form-check-input radio-satuan" type="radio" name="jenis_satuan" id="radioTerkecil" value="terkecil">
            <label class="form-check-label" for="radioTerkecil">
                Satuan Terkecil (<span id="txtSatuanTerkecil">-</span>)
            </label>
        </div>
        <!-- Opsi 2: Satuan Utama / Ganti value ke "satuan" -->
        <div class="form-check">
            <input class="form-check-input radio-satuan" type="radio" name="jenis_satuan" id="radioSatuanUtama" value="satuan" checked>
            <label class="form-check-label" for="radioSatuanUtama">
                Satuan (<span id="txtSatuanBiasa">-</span>)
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
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal_masuk" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Expired</label>
                        <input type="date" name="tanggal_expired" class="form-control" value="{{ date('Y-m-d', strtotime('+3 months')) }}" required>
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
<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/select2.min.js') }}"></script>
<script>
    $(document).ready(function() {
        // Init Select2
        $('.js-select2').select2({
            dropdownParent: $('#modalTambahBahan'),
            placeholder: "Pilih Bahan",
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
            var satuanTerkecil = selectedOpt.data('satuan-terkecil');
            var nilaiKonversi = selectedOpt.data('nilai-konversi');

            // Set teks pada label opsi radio button
            $('#txtSatuanBiasa').text(satuanDasar);
            $('#txtSatuanTerkecil').text(satuanTerkecil);
            
            // Tampilkan container radio button
            $('#containerPilihanSatuan').removeClass('d-none');

            // Update label input utama
            updateLabelDanPetunjuk(satuanDasar, satuanTerkecil, nilaiKonversi);
        });

        // Deteksi perubahan radio button
        $('.radio-satuan').on('change', function() {
            var selectedOpt = $('#selectBahanMasuk').find(':selected');
            var satuanDasar = selectedOpt.data('satuan');
            var satuanTerkecil = selectedOpt.data('satuan-terkecil');
            var nilaiKonversi = selectedOpt.data('nilai-konversi');

            updateLabelDanPetunjuk(satuanDasar, satuanTerkecil, nilaiKonversi);
        });

        function updateLabelDanPetunjuk(dasar, terkecil, konversi) {
    var jenisSatuanTerpilih = $('.radio-satuan:checked').val();

    if (jenisSatuanTerpilih === 'satuan') { // <-- Diubah dari 'biasa' menjadi 'satuan'
        $('.label-satuan-statis').text(dasar);
        $('.dynamic-hint').html(`💡 Input 1 <b>${dasar}</b> otomatis akan menambah stok sebanyak <b>${konversi} ${terkecil}</b>.`);
    } else {
        $('.label-satuan-statis').text(terkecil);
        $('.dynamic-hint').html(`💡 Input akan langsung masuk dan dihitung dalam unit <b>${terkecil}</b>.`);
    }
}
    });
</script>
@endpush