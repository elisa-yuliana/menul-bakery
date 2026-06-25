@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header text-danger d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Daftar Bahan Keluar</h3>

        <div class="header-actions d-flex align-items-center py-1 mt-2">
            <form action="{{ route('bahan_keluar.index') }}" method="GET" class="filter-form">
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

                <!-- Tombol Input Manual -->
                <button type="button" class="btn btn-light border-dark btn-sm fw-bold text-dark" data-bs-toggle="modal" data-bs-target="#modalKeluar">
                    Input Bahan Keluar
                </button>

                <!-- TOMBOL INTEGRASI OTOMATIS BARU -->
                <button type="button" class="btn btn-primary btn-sm fw-bold text-white ms-1" data-bs-toggle="modal" data-bs-target="#modalProduksi">
                    ⚡ Catat Produksi Roti
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success m-3">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger m-3">
            {{ session('error') }}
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
                        <th>Jumlah Stok Keluar</th>
                        <th>Stok Sekarang</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $d)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($d->tanggal_keluar)->format('d-m-Y') }}</td>
                        <td>{{ $d->bahan->nama_bahan }}</td>
                        
                        <!-- Perbaikan menggunakan data snapshot database agar akurat -->
                        <td>
                            {{ $d->stok_awal }} 
                            {{ $d->bahan->satuan == 'gram' ? 'g' : $d->bahan->satuan }}
                        </td>
                        <td>
                            {{ $d->jumlah_keluar }}
                            {{ $d->bahan->satuan == 'gram' ? 'g' : $d->bahan->satuan }}
                        </td>
                        <td>
                            {{ $d->stok_sekarang }}
                            {{ $d->bahan->satuan == 'gram' ? 'g' : $d->bahan->satuan }}
                        </td>
                        <td class="text-muted small">{{ $d->keterangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data bahan keluar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ========================================================= -->
<!--          MODAL 1: INPUT MANUAL BAHAN KELUAR               -->
<!-- ========================================================= -->
<div class="modal fade" id="modalKeluar" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Input Bahan Keluar (Manual)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('bahan_keluar.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Cari Bahan</label>
                        <select name="bahan_id" class="form-select js-select2" style="width: 100%" required>
                            <option value="">-- Ketik Nama Bahan --</option>
                            @foreach($bahans as $bahan)
                                <option value="{{ $bahan->id }}">
                                    {{ $bahan->nama_bahan }} (Sisa: {{ $bahan->jumlah_stok }} {{ $bahan->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Keluar</label>
                        <input type="number" name="jumlah_keluar" step="any" class="form-control" placeholder="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal_keluar" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan / Alasan (Opsional)</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Bahan dibuang karena expired">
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

<!-- ========================================================= -->
<!--          MODAL 2: CATAT PRODUKSI ROTI (OTOMATIS)          -->
<!-- ========================================================= -->
<div class="modal fade" id="modalProduksi" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white">⚡ Catat Produksi Roti</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('bahan_keluar.produksi') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Pilih Varian Roti Menul Bakery</label>
                        <select name="roti_id" class="form-select js-select2-produksi" style="width: 100%" required>
                            <option value="">-- Cari Varian Roti --</option>
                            @foreach($rotis as $roti)
                                <option value="{{ $roti->id }}">{{ $roti->nama_roti }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Sistem akan menghitung penggunaan bahan baku berdasarkan rumus resep.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Jumlah Roti yang Diproduksi (pcs)</label>
                        <input type="number" name="jumlah_produksi" class="form-control" placeholder="Masukkan total pcs, contoh: 60" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Tanggal Produksi / Pengeluaran</label>
                        <input type="date" name="tanggal_keluar" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Keterangan / Catatan (Opsional)</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Masukkan keterangan atau catatan (opsional)">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Proses & Potong Stok</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/select2.min.js') }}"></script>
<script>
    $(document).ready(function() {
        // Select2 untuk Modal Input Manual
        $('.js-select2').select2({
            dropdownParent: $('#modalKeluar'),
            placeholder: "Pilih Bahan",
            allowClear: true
        });

        // Select2 untuk Modal Catat Produksi Otomatis
        $('.js-select2-produksi').select2({
            dropdownParent: $('#modalProduksi'),
            placeholder: "Cari Varian Roti",
            allowClear: true
        });
    });
</script>
@endpush