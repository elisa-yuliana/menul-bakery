@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-end p-1" style="border-bottom: 2px solid #e3e6f0;">
    <div class="text-end me-3">
        <p class="mb-0 small font-weight-bold text-dark">{{ $user->name }}</p>
        <small class="text-muted" style="font-size: 10px;">{{ strtoupper($user->role) }}</small>
    </div>
    <div class="profile-picture">
        <img src="{{ asset('img/icons/person-circle.svg') }}" width="35" height="35" class="rounded-circle">
    </div>
</div>
    <div class="container mt-4">
    <h3 class="mb-4">Dashboard</h3>

    <div class="row mb-4">
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card h-100 shadow border-0 border-start border-success border-4 bg-light card-custom text-dark" style="border-radius: 8px;">
                <div class="card-body d-flex align-items-center justify-content-between p-3 position-relative">
                    <div>
                        <h6 class="text-muted text-uppercase font-weight-bold" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            Bahan Masuk (Hari Ini)
                        </h6>
                        <div class="d-flex align-items-baseline mt-1">
                            <h3 class="fw-bold text-success mb-0">{{ $bahanMasukCount }}</h3>
                            <span class="ms-2 small text-muted">Jenis</span>
                        </div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background-color: rgba(25, 135, 84, 0.1);">
                        <img src="{{ asset('img/icons/inbox-fill.svg') }}" style="width: 22px; height: 22px;">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card h-100 shadow border-0 border-start border-danger border-4 bg-light card-custom text-dark" style="border-radius: 8px;">
                <div class="card-body d-flex align-items-center justify-content-between p-3 position-relative">
                    <div>
                        <h6 class="text-muted text-uppercase font-weight-bold" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            Bahan Keluar (Hari Ini)
                        </h6>
                        <div class="d-flex align-items-baseline mt-1">
                            <h3 class="fw-bold text-danger mb-0">{{ $bahanKeluarCount }}</h3>
                            <span class="ms-2 small text-muted">Jenis</span>
                        </div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background-color: rgba(220, 53, 69, 0.1);">
                        <img src="{{ asset('img/icons/dropbox.svg') }}" style="width: 22px; height: 22px;">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card h-100 shadow border-0 border-start border-primary border-4 bg-light card-custom text-dark" style="border-radius: 8px;">
                <div class="card-body d-flex align-items-center justify-content-between p-3 position-relative">
                    <div>
                        <h6 class="text-muted text-uppercase font-weight-bold" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            Total Belanja (Bulan Ini)
                        </h6>
                        <div class="d-flex align-items-baseline mt-1">
                            <h4 class="fw-bold text-primary mb-0" style="font-size: 1.25rem;">
                                Rp {{ number_format($totalBelanjaBulanIni, 0, ',', '.') }}
                            </h4>
                        </div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background-color: rgba(13, 110, 253, 0.1);">
                        <img src="{{ asset('img/icons/box-seam-fill.svg') }}" style="width: 22px; height: 22px;">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card h-100 shadow border-0 border-start border-warning border-4 bg-light card-custom text-dark" style="border-radius: 8px;">
                <div class="card-body d-flex align-items-center justify-content-between p-3 position-relative">
                    <div>
                        <h6 class="text-muted text-uppercase font-weight-bold" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            Harga Jatuh Tempo
                        </h6>
                        <div class="d-flex align-items-baseline mt-1">
                            <h4 class="fw-bold text-warning mb-0" style="font-size: 1.25rem;">
                                Rp {{ number_format($totalUtangBelumLunas, 0, ',', '.') }}
                            </h4>
                        </div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background-color: rgba(255, 193, 7, 0.15);">
                        <img src="{{ asset('img/icons/hourglass-split.svg') }}" style="width: 22px; height: 22px;">
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row mb-4">
        
        <div class="col-md-6 mb-3">
            <div class="card shadow border-0" style="border-radius: 8px;">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="m-0 font-weight-bold text-success fw-bold">
                         5 Bahan Stok Terbanyak 
                    </h6>
                </div>
                <div class="table-responsive px-3 pb-3">
                    <table class="table table-hover table-striped align-middle mb-0" style="font-size: 0.9rem;">
                        <thead class="table-light">
                            <tr>
                                <th>Bahan Baku</th>
                                <th>Merek</th>
                                <th class="text-end">Sisa Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tabelStokTerbanyak as $b)
                                <tr>
                                    <td class="text-capitalize fw-bold text-dark">{{ $b->nama_bahan }}</td>
                                    <td class="text-muted">{{ $b->nama_merek ?? '-' }}</td>
                                    <td class="text-end fw-bold text-success">
                                        {{ number_format($b->jumlah_stok, 0, ',', '.') }} {{ $b->satuanProduksi->nama_satuan ?? 'pcs' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Belum ada data bahan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow border-0" style="border-radius: 8px;">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="m-0 font-weight-bold text-danger fw-bold">
                         Peringatan Masa Kedaluwarsa Bahan (60 hari)
                    </h6>
                </div>
                <div class="table-responsive px-3 pb-3">
                    <table class="table table-hover table-striped align-middle mb-0" style="font-size: 0.9rem;">
                        <thead class="table-light">
                            <tr>
                                <th>Bahan (Batch)</th>
                                <th>Tgl Expired</th>
                                <th class="text-center">Sisa Hari</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tabelAkanExpired as $batch)
                                @php
                                    $tglExp = \Carbon\Carbon::parse($batch->tanggal_expired);
                                    $sisaHari = \Carbon\Carbon::today()->diffInDays($tglExp, false);
                                @endphp
                                <tr>
                                    <td>
                                        <span class="text-capitalize fw-bold text-dark">{{ $batch->bahan->nama_bahan }}</span>
                                    </td>
                                    <td class="text-danger fw-bold">
                                        {{ \Carbon\Carbon::parse($batch->tanggal_expired)->format('d/m/Y') }}
                                    </td>
                                    <td class="text-center">
                                        @if($sisaHari < 0)
                                            <span class="badge bg-danger text-white">Expired ({{ abs($sisaHari) }} Hari Lalu)</span>
                                        @elseif($sisaHari == 0)
                                            <span class="badge bg-warning text-dark">Hari Ini!</span>
                                        @else
                                            <span class="badge bg-secondary text-white">{{ $sisaHari }} Hari Lagi</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Tidak ada bahan yang mendekati expired.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    
    </div>

    <div class="container mt-4">
        <div class="row g-4">

                <div class="col-md-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header text-center fw-bold text-white bg-warning mb-0">
                            Bahan Jatuh Tempo (Seminggu)
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm table-striped mb-0">
                                <thead class="bg-light">
                                    <tr class="text-muted" style="font-size: 0.85rem;">
                                        <th class="ps-3">Bahan</th>
                                        <th class="text-center">Harga</th>
                                        <th class="text-center">Tanggal</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($datajatuhtempo as $item)
                                    <tr style="font-size: 0.9rem;">
                                        <td class="ps-3 align-middle">
                                            {{ $item->bahan->nama_bahan }} 
                                            <small class="text-muted d-block" style="font-size: 0.75rem;">Batch: {{ $item->nomor_batch }}</small>
                                        </td>
                                        <td class="text-center align-middle">
                                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center align-middle">
                                            @php
                                                $tglTempo = \Carbon\Carbon::parse($item->tanggal_jatuh_tempo);
                                                $isTelat = $tglTempo->isPast() && !$tglTempo->isToday();
                                            @endphp
                                            
                                            <span class="badge {{ $isTelat ? 'bg-danger' : 'bg-warning text-dark' }}">
                                                {{ $tglTempo->format('d-m-Y') }}
                                                @if($isTelat)
                                                    <strong>(TELAT)</strong>
                                                @endif
                                            </span>
                                        </td>
                                        <td class="text-center align-middle">
                                            <button type="button" class="btn btn-success btn-sm p-0 px-2" data-bs-toggle="modal" data-bs-target="#modalLunas{{ $item->id }}">
                                                <img src="{{ asset('img/icons/check-lg.svg') }}" class="align-items-center icon-putih" alt="Check">
                                            </button>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="modalLunas{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Konfirmasi Pelunasan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('bahan.lunas', $item->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-body text-center">
                                                        <p>Apakah Anda yakin ingin menandai bahan <strong>{{ $item->bahan->nama_bahan }}</strong> pada nomor batch <strong>{{ $item->nomor_batch }}</strong> sebagai lunas?</p>
                                                        <p class="text-muted small mb-0">Status pembayaran batch ini akan diperbarui menjadi cash secara permanen.</p>
                                                    </div>
                                                    <div class="modal-footer justify-content-center">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-success">Ya, Tandai Lunas</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">Tidak ada notifikasi terbaru</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header text-center fw-bold text-white bg-danger mb-0">
                            Bahan Limit
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm table-striped mb-0">
                                <thead class="bg-light">
                                    <tr class="text-muted" style="font-size: 0.85rem;">
                                        <th class="ps-3">Bahan</th>
                                        <th class="text-center">Stok</th>
                                        <th class="text-center">Stok Minimum</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($stoklimit as $item)
                                        <tr style="font-size: 0.9rem;">
                                        <td class="ps-3 align-middle">{{ $item->nama_bahan }}</td>
                                            <td class="text-center align-middle">
                                                <span class="badge bg-danger">{{ $item->jumlah_stok }} 
                                                        {{ 
                                                            $item->satuan == 'gram' ? 'g' : 
                                                            ($item->satuan) 
                                                        }}
                                                </span>
                                            </td>
                                        <td>{{ $item->stok_minimum }}</td>
                                            <td class="text-center">
                                            <button type="button" class="btn btn-success btn-sm p-0 px-2" data-bs-toggle="modal" data-bs-target="#modalTambahBahan{{ $item->id }}">
                                                <img src="{{ asset('img/icons/check-lg.svg') }}" class="align-items-center icon-putih">
                                            </button>
                                        </td>
                                            <div class="modal fade" id="modalTambahBahan{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Stok Bahan: {{ $item->nama_bahan }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            @if ($errors->any())
                <div class="alert alert-danger m-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('bahan_masuk.store', $item->id) }}" method="POST">
                @csrf
                <input type="hidden" name="bahan_id" value="{{ $item->id }}">
                
                <div class="modal-body text-start">
                    
                    <div class="mb-3 p-2 bg-light rounded" id="containerPilihanSatuan{{ $item->id }}">
    <label class="form-label font-weight-bold text-secondary small d-block mb-1">PILIH ACUAN SATUAN INPUT</label>
    <div class="d-flex gap-3">
        <div class="form-check">
            <input class="form-check-input radio-satuan" type="radio" name="jenis_satuan" id="radioSatuanUtama{{ $item->id }}" value="satuan" data-satuan="{{ $item->satuan_pembelian }}" checked>
            <label class="form-check-label" for="radioSatuanUtama{{ $item->id }}">
                Satuan Besar (<span>{{ $item->satuanPembelian->nama_satuan ??'kg' }}</span>)
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input radio-satuan" type="radio" name="jenis_satuan" id="radioProduksi{{ $item->id }}" value="terkecil" data-satuan="{{ $item->satuan_produksi }}">
            <label class="form-check-label" for="radioProduksi{{ $item->id }}">
                Satuan Terkecil (<span>{{ $item->satuanProduksi->nama_satuan ??'g' }}</span>)
            </label>
        </div>
    </div>
</div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Jumlah Masuk</label>
                        <div class="input-group">
                            <input type="number" name="jumlah_masuk" step="any" class="form-control" placeholder="0" required>
                            <span class="input-group-text bg-light text-dark label-satuan-statis" style="min-width: 80px; text-align: center;">-</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Harga Beli Total Nota (Rp)</label>
                        <input type="number" name="harga" class="form-control" placeholder="Rp 0" min="0" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label small">Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Tanggal Expired</label>
                            <input type="date" name="tanggal_expired" class="form-control" value="{{ date('Y-m-d', strtotime('+3 months')) }}" required>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select" onchange="toggleJatuhTempoModal(this.value, '{{ $item->id }}')" required>
                            <option value="cash">Cash / Tunai</option>
                            <option value="tempo">Tempo / Kredit</option>
                        </select>
                    </div>

                    <div id="kolomTempo{{ $item->id }}" class="d-none border p-3 rounded bg-light">
                        <div class="mb-3">
                            <label class="form-label small font-weight-bold">Jenis / Keterangan Tempo</label>
                            <input type="text" name="jenis_tempo" class="form-control" placeholder="Misal: Nota Toko, Supplier Tepung">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small font-weight-bold text-danger">Tanggal Jatuh Tempo</label>
                            <input type="date" name="tanggal_jatuh_tempo" class="form-control">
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
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-3">Tidak ada stok limit</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
        </div>
    </div>

      @push('scripts')
<script src="{{ asset('js/format-rupiah.js') }}"></script>
<script src="{{ asset('js/Chart.min.js') }}"></script> 
<script src="{{ asset('js/dashboard-chart.js') }}?v={{ time() }}"></script>

<script>
    $(document).ready(function() {
        /**
         * 1. TRIGGER SAAT MODAL SPESIFIK DIBUKA
         * PERBAIKAN: Menggunakan `e.target` agar yang di-trigger HANYA radio button 
         * milik modal bahan yang sedang diklik user.
         */
        $(document).on('shown.bs.modal', '.modal', function (e) {
            // Cari radio button yang sedang tercentang di dalam modal yang aktif ini saja
            $(e.target).find('.radio-satuan:checked').trigger('change');
        });

        /**
         * 2. LOGIKA PERUBAHAN RADIO BUTTON SATUAN
         */
        $(document).on('change', '.radio-satuan', function() {
            var $modalBody = $(this).closest('.modal-body');
            
            // Ambil data-satuan dari radio button yang memicu event ini
            var satuanTerpilih = $(this).attr('data-satuan') || $(this).data('satuan'); 
            var jenisSatuan = $(this).val(); 

            var $labelStatis = $modalBody.find('.label-satuan-statis');
            var $dynamicHint = $modalBody.find('.dynamic-hint');

            // Membuat container hint otomatis jika belum ada di HTML
            if ($dynamicHint.length === 0) {
                $modalBody.find('.d-flex.gap-3').after('<small class="text-muted d-block mt-2 dynamic-hint"></small>');
                $dynamicHint = $modalBody.find('.dynamic-hint');
            }

            // Jika satuanTerpilih tidak terdefinisi atau kosong, berikan fallback aman
            if (!satuanTerpilih || satuanTerpilih.trim() === "") {
                satuanTerpilih = (jenisSatuan === 'satuan') ? 'sisir' : 'pcs';
            }

            // Ubah teks label di sebelah kolom input angka secara real-time
            $labelStatis.text(satuanTerpilih);

            if (jenisSatuan === 'satuan') {
                $dynamicHint.html(`💡 Menginput dalam skala satuan besar (<b>${satuanTerpilih}</b>). Sistem akan otomatis mengonversi saat disimpan.`);
            } else {
                $dynamicHint.html(`💡 Input akan langsung masuk dalam hitungan unit terkecil (<b>${satuanTerpilih}</b>).`);
            }
        });
    });

    /**
     * 3. FUNGSI TOGGLE JATUH TEMPO
     */
    function toggleJatuhTempoModal(nilai, idItem) {
        const kolomTempo = document.getElementById('kolomTempo' + idItem);
        if (!kolomTempo) return;
        
        const inputJatuhTempo = kolomTempo.querySelector('input[name="tanggal_jatuh_tempo"]');

        if (nilai === 'tempo') {
            kolomTempo.classList.remove('d-none');
            if(inputJatuhTempo) inputJatuhTempo.setAttribute('required', 'required');
        } else {
            kolomTempo.classList.add('d-none');
            if(inputJatuhTempo) {
                inputJatuhTempo.removeAttribute('required');
                inputJatuhTempo.value = '';
            }
        }
    }
</script>
@endpush

@endsection