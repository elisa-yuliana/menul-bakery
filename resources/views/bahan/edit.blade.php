@extends('layouts.app')

@section('content')
<main class="col-md-15 ms-sm-auto px-md-4 py-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Identitas Master Bahan</h5>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('bahan.update', $bahan->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="nama_bahan" class="form-label">Nama Bahan</label>
                    <input type="text" class="form-control" id="nama_bahan" name="nama_bahan" value="{{ $bahan->nama_bahan }}" required>
                </div>
                
                <div class="mb-3">
                    <label for="nama_merek" class="form-label">Nama Merek</label>
                    <input type="text" class="form-control" id="nama_merek" name="nama_merek" value="{{ $bahan->nama_merek }}">
                </div>
                
                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <select class="form-control" id="kategori" name="kategori" required>
                        <option value="Tepung" {{ $bahan->kategori == 'Tepung' ? 'selected' : '' }}>Tepung</option>
                        <option value="Filling" {{ $bahan->kategori == 'Filling' ? 'selected' : '' }}>Filling</option>
                        <option value="Mentega" {{ $bahan->kategori == 'Mentega' ? 'selected' : '' }}>Mentega</option>
                        <option value="Pelengkap" {{ $bahan->kategori == 'Pelengkap' ? 'selected' : '' }}>Pelengkap</option>
                        <option value="Topping" {{ $bahan->kategori == 'Topping' ? 'selected' : '' }}>Topping</option>
                        <option value="Kemasan" {{ strtolower($bahan->kategori) == 'kemasan' ? 'selected' : '' }}>Kemasan</option>
                        <option value="Susu" {{ $bahan->kategori == 'Susu' ? 'selected' : '' }}>Susu</option>
                        <option value="Lainnya" {{ $bahan->kategori == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="alert alert-warning py-2 mb-3 small">
                    <i class="bi bi-exclamation-triangle"></i> Kuantitas <strong>Total Stok Saat Ini</strong> hanya dapat berubah otomatis secara akurat melalui alur mutasi menu <strong>Bahan Masuk</strong> dan <strong>Bahan Keluar</strong> demi menjaga integritas antrean bahan.
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">Total Stok Saat Ini (Akumulasi Semua Batch)</label>
                    <div class="input-group">
                        <input type="text" class="form-control bg-light" value="{{ number_format($bahan->jumlah_stok, 0, ',', '.') }}" disabled>
                        <span class="input-group-text bg-light text-muted">{{ $bahan->satuanProduksi->nama_satuan ?? 'pcs' }}</span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Satuan Pembelian (Satuan Besar)</label>
                    <select name="satuan_pembelian_id" class="form-select" required>
                        <option value="">-- Pilih Satuan Pembelian --</option>
                        @foreach($daftarSatuan as $satuan)
                            <option value="{{ $satuan->id }}" {{ $bahan->satuan_pembelian_id == $satuan->id ? 'selected' : '' }}>
                                {{ $satuan->nama_satuan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Satuan Produksi /kecil (Acuan Resep Dapur)</label>
                    <select name="satuan_produksi_id" class="form-select" required>
                        <option value="">-- Pilih Satuan Produksi --</option>
                        @foreach($daftarSatuan as $satuan)
                            <option value="{{ $satuan->id }}" {{ $bahan->satuan_produksi_id == $satuan->id ? 'selected' : '' }}>
                                {{ $satuan->nama_satuan }}
                            </option>
                        @endforeach
                    </select>                    
                </div>

                <div class="mb-3">
                    <label for="konversi_nilai" class="form-label">Nilai Konversi (1 Satuan Besar = Berapa Satuan kecil?)</label>
                    <input type="number" class="form-control" id="konversi_nilai" name="konversi_nilai" value="{{ $bahan->konversi_nilai ?? 1 }}" min="1" required>
                </div>

                <div class="mb-3">
                    <label for="stok_minimum" class="form-label">Stok Minimum Warning (Dalam Satuan kecil/produksi)</label>
                    <div class="input-group">
                        <input type="number" class="form-control" id="stok_minimum" name="stok_minimum" value="{{ $bahan->stok_minimum }}" required>
                        <span class="input-group-text bg-light text-muted">{{ $bahan->satuanProduksi->nama_satuan ?? 'pcs' }}</span>
                    </div>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary me-2">Update Data</button>
                    <a href="{{ route('bahan.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/format-rupiah.js') }}"></script>
<script>
    function toggleJatuhTempo(val) {
        const inputTempo = document.getElementById('tanggal_jatuh_tempo');
        if (val === 'cash') {
            inputTempo.value = '';
            inputTempo.disabled = true;
        } else {
            inputTempo.disabled = false;
        }
    }

    // Jalankan pengecekan pertama kali saat halaman dimuat
    document.addEventListener("DOMContentLoaded", function() {
        toggleJatuhTempo(document.getElementById('metode_pembayaran').value);
    });
</script>
@endpush