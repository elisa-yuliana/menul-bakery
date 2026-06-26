@extends('layouts.app')

@section('content')
<main class="col-md-15 ms-sm-auto px-md-4 py-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Bahan</h5>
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
                    <input type="text" class="form-control" id="nama_merek" name="nama_merek" value="{{ $bahan->nama_merek }}" required>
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

                <!-- INFO PENTING DI ATAS INPUT STOK -->
                <div class="alert alert-info py-2 mb-3 small">
                    <i class="bi bi-info-circle"></i> Catatan: Pengeditan nilai <strong>Stok Saat Ini</strong> dan <strong>Stok Minimum</strong> di bawah langsung menggunakan nilai <strong>Satuan Terkecil/Produksi</strong> yang tersimpan di sistem.
                </div>

                <div class="mb-3">
                    <label for="jumlah_stok" class="form-label">Stok Saat Ini (Dalam Satuan Terkecil)</label>
                    <div class="input-group">
                        <input type="number" class="form-control" id="jumlah_stok" name="jumlah_stok" value="{{ $bahan->jumlah_stok }}" required>
                        <span class="input-group-text bg-light text-muted">{{ $bahan->satuan_terkecil ?? 'gram' }}</span>
                    </div>
                </div>

                <!-- 1. Edit Satuan Pembelian (Satuan Besar) -->
                <div class="mb-3">
                    <label for="satuan" class="form-label">Satuan Pembelian (Satuan Besar)</label>
                    <select class="form-control" id="satuan" name="satuan" required>
                        <option value="Karung" {{ $bahan->satuan == 'Karung' ? 'selected' : '' }}>Karung</option>
                        <option value="pcs" {{ $bahan->satuan == 'pcs' ? 'selected' : '' }}>pcs</option>
                        <option value="Sak" {{ $bahan->satuan == 'Sak' ? 'selected' : '' }}>Sak</option>
                        <option value="Dus" {{ $bahan->satuan == 'Dus' ? 'selected' : '' }}>Dus</option>
                        <option value="Bungkus" {{ $bahan->satuan == 'Bungkus' ? 'selected' : '' }}>Bungkus</option>
                        <option value="kg" {{ $bahan->satuan == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                        <option value="liter" {{ $bahan->satuan == 'liter' ? 'selected' : '' }}>Liter</option>
                        <option value="Botol" {{ $bahan->satuan == 'Botol' ? 'selected' : '' }}>Botol</option>
                        <option value="Pouch" {{ $bahan->satuan == 'Pouch' ? 'selected' : '' }}>Pouch</option>
                    </select>
                </div>

                <!-- 2. TAMBAHAN: Edit Satuan Terkecil / Produksi -->
                <div class="mb-3">
                    <label for="satuan_terkecil" class="form-label">Satuan Produksi / Terkecil (Acuan Resep)</label>
                    <select class="form-control" id="satuan_terkecil" name="satuan_terkecil" required>
                        <option value="gram" {{ $bahan->satuan_terkecil == 'gram' ? 'selected' : '' }}>gram (g)</option>
                        <option value="ml" {{ $bahan->satuan_terkecil == 'ml' ? 'selected' : '' }}>ml (mililiter)</option>
                        <option value="pcs" {{ $bahan->satuan_terkecil == 'pcs' ? 'selected' : '' }}>pcs / lembar</option>
                    </select>
                </div>

                <!-- 3. TAMBAHAN: Edit Nilai Konversi -->
                <div class="mb-3">
                    <label for="konversi_nilai" class="form-label">Nilai Konversi (1 Satuan Besar = Berapa Satuan Terkecil?)</label>
                    <input type="number" class="form-control" id="konversi_nilai" name="konversi_nilai" value="{{ $bahan->konversi_nilai ?? 1 }}" min="1" required>
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label">Harga Beli Per Satuan Besar</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="text" class="form-control input-harga" 
                               id="harga_display" 
                               data-target="harga" 
                               value="{{ number_format($bahan->harga, 0, ',', '.') }}">
                        <input type="hidden" name="harga" id="harga" value="{{ $bahan->harga }}">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="tanggal_expired" class="form-label">Tanggal Expired</label>
                    <input type="date" class="form-control" id="tanggal_expired" name="tanggal_expired" value="{{ $bahan->tanggal_expired ? \Carbon\Carbon::parse($bahan->tanggal_expired)->format('Y-m-d') : '' }}">
                </div>
                
                <div class="mb-3">
                    <label for="stok_minimum" class="form-label">Stok Minimum Warning (Dalam Satuan Terkecil)</label>
                    <div class="input-group">
                        <input type="number" class="form-control" id="stok_minimum" name="stok_minimum" value="{{ $bahan->stok_minimum }}" required>
                        <span class="input-group-text bg-light text-muted">{{ $bahan->satuan_terkecil ?? 'gram' }}</span>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                    <select class="form-control" id="metode_pembayaran" name="metode_pembayaran" onchange="toggleJatuhTempo(this.value)" required>
                        <option value="cash" {{ $bahan->metode_pembayaran == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="tempo" {{ $bahan->metode_pembayaran == 'tempo' ? 'selected' : '' }}>Tempo</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="tanggal_jatuh_tempo" class="form-label">Jatuh Tempo</label>
                    <input type="date" class="form-control" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" value="{{ $bahan->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($bahan->tanggal_jatuh_tempo)->format('Y-m-d') : '' }}">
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