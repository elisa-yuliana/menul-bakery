@extends('layouts.app')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 text-dark font-weight-bold">Input Penjualan Roti</h1>
        <p class="text-muted">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
    </div>

    <!-- Notifikasi Sukses -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Sukses!</strong> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <!-- Kolom Kiri: Form Input Transaksi -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0" style="border-radius: 10px;">
                <div class="card-header bg-white border-0 pt-4">
                    <h5 class="card-title font-weight-bold text-dark m-0">Catat Roti Terjual</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('penjualan.store') }}" method="POST">
                        @csrf
                        
                        <!-- Pilihan Roti -->
                        <div class="form-group mb-3">
                            <label class="form-label">Cari Roti</label>
                                <select name="roti_id" id="roti_id" class="form-select js-select2" style="width: 100%" required>
                                    <option value="">-- Ketik Nama Roti --</option>
                                        @foreach($rotis as $roti)
                                            <option value="{{ $roti->id }}">{{ $roti->nama_roti }}</option>
                                        @endforeach
                                </select>
                        </div>

                        <!-- Jumlah Terjual -->
                        <div class="form-group mb-4">
                            <label for="jumlah" class="text-muted font-weight-bold small">JUMLAH TERJUAL (PCS)</label>
                            <input type="number" name="jumlah" id="jumlah" min="1" class="form-control @error('jumlah') is-invalid @enderror" placeholder="Contoh: 10" style="height: 45px; border-radius: 5px;" required>
                        </div>
                        <!-- tanggal terjual -->
                        <div class="form-group mb-4">
                            <label for="tanggal_terjual" class="text-muted font-weight-bold small">TANGGAL TERJUAL</label>
                            <input type="date" name="tanggal_terjual" id="tanggal_terjual" class="form-control @error('tanggal_terjual') is-invalid @enderror" value="{{ date('Y-m-d') }}"style="height: 45px; border-radius: 5px;" required>
                        </div>

                        <!-- Tombol Simpan -->
                        <button type="submit" class="btn btn-primary btn-block text-white font-weight-bold" style="background-color: #4e73df; border: none; height: 45px; border-radius: 5px;">
                            Simpan Transaksi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Tabel Riwayat Penjualan Hari Ini -->
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm border-0" style="border-radius: 10px;">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="card-title font-weight-bold text-dark mb-3">Riwayat Penjualan Roti</h5>
                    
                    <form action="{{ route('penjualan.index') }}" method="GET" class="row g-2 align-items-end">
                        <div class="col-sm-4 mb-2">
                            <label class="small font-weight-bold text-muted">DARI TANGGAL</label>
                            <input type="date" name="dari_tanggal" class="form-control form-control-sm" value="{{ $dari_tanggal }}">
                        </div>

                        <div class="col-sm-4 mb-2">
                            <label class="small font-weight-bold text-muted">SAMPAI TANGGAL</label>
                            <input type="date" name="sampai_tanggal" class="form-control form-control-sm" value="{{ $sampai_tanggal }}">
                        </div>
                        
                        <div class="col-sm-4 mb-2 d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-primary flex-fill font-weight-bold text-white">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <button type="submit" name="hari_ini" value="true" class="btn btn-sm btn-success flex-fill font-weight-bold text-white">
                                Hari Ini
                            </button>
                        </div>
                    </form>
                </div>
                <hr class="mx-4 my-2">

                <div class="card-body pt-2">
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-hover text-center align-middle m-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Tanggal Terjual</th>
                                    <th>Nama Roti</th>
                                    <th>Qty</th>
                                    <th>Harga Satuan</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayatPenjualan as $riwayat)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($riwayat->tanggal_terjual)->translatedFormat('d F Y') }}</td>
                                        
                                        <td class="text-left font-weight-bold">{{ $riwayat->roti->nama_roti }}</td>
                                        <td>{{ $riwayat->jumlah }} pcs</td>
                                        <td class="text-right">Rp {{ number_format($riwayat->harga_satuan, 0, ',', '.') }}</td>
                                        <td class="text-right font-weight-bold text-success">Rp {{ number_format($riwayat->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-muted p-4">Tidak ada data transaksi penjualan pada periode ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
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
    // Pastikan script baru berjalan setelah seluruh dokumen HTML selesai dimuat
    $(document).ready(function() {
        $('#roti_id').select2({
            placeholder: "-- Pilih Roti --",
            allowClear: true,
            // Memaksa dropdown Select2 merujuk pada container formnya langsung
            dropdownParent: $('#roti_id').parent()
        });
    });
</script>
            @endpush