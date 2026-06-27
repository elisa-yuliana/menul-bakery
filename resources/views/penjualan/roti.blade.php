@extends('layouts.app')

@section('content')
<div class="container-fluid p-4">
    <!-- Header dengan Tombol Tambah Roti Baru -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 text-dark font-weight-bold">Master Data Varian Roti</h1>
        <button type="button" class="btn btn-success font-weight-bold" data-bs-toggle="modal" data-bs-target="#modalTambahRoti">
            + Tambah Varian Baru
        </button>
    </div>

    {{-- ALERT SYSTEM --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show text-dark" role="alert">
            <strong>Sukses!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show text-dark" role="alert">
            <strong>Gagal!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Tabel Daftar Roti -->
        <div class="col-md-12 mb-4">
            <div class="card shadow-sm border-0" style="border-radius: 10px;">
                <div class="card-header bg-white border-0 pt-4">
                    <h5 class="card-title font-weight-bold text-dark m-0">Daftar Menu Menul Bakery</h5>
                </div>
                
                {{-- SEARCH CONTAINER --}}
                <div class="search-container px-4 mb-3">
                    <div class="input-group">
                        <input type="text" id="cariRoti" class="form-control" placeholder="Ketik nama varian roti untuk mencari...">
                        <span class="input-group-text bg-primary text-white border-0">
                            <img src="{{ asset('img/icons/search.svg') }}" class="align-items-center icon-putih" style="width: 16px;">
                        </span>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover text-center align-middle" id="tabelDaftarRoti">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Roti</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th style="width: 250px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rotis as $index => $roti)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td class="text-left font-weight-bold nama-roti-row">{{ $roti->nama_roti }}</td>
                                        <td><span class="badge badge-secondary p-2 text-dark">{{ $roti->kategori ?? '-' }}</span></td>
                                        <td class="text-right">Rp {{ number_format($roti->harga_jual, 0, ',', '.') }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-1">
                                                <button type="button" class="btn btn-sm btn-warning text-white font-weight-bold mr-1" data-bs-toggle="modal" data-bs-target="#modalResep{{ $roti->id }}">
                                                    Resep
                                                </button>

                                                <button type="button" class="btn btn-sm btn-info text-white mr-1" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $roti->id }}">
                                                    Edit
                                                </button>
                                                
                                                <form action="{{ route('roti.destroy', $roti->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus varian ini?')" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-muted p-4">Belum ada data roti. Silakan klik tombol "Tambah Varian Baru" di atas.</td>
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

<!-- ========================================================= -->
<!--        KUMPULAN MODAL (DI LUAR COMPONENT TABEL)           -->
<!-- ========================================================= -->

<!-- 1. MODAL TAMBAH ROTI BARU -->
<div class="modal fade" id="modalTambahRoti" tabindex="-1" aria-labelledby="modalTambahRotiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold text-dark" id="modalTambahRotiLabel">Tambah Varian Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('roti.store') }}" method="POST">
                @csrf
                <div class="modal-body text-left">
                    <div class="form-group mb-3">
                        <label class="text-muted font-weight-bold small">NAMA ROTI</label>
                        <input type="text" name="nama_roti" class="form-control" placeholder="Contoh: Roti Cokelat Lumer" required style="height: 40px;">
                    </div>
                    <div class="form-group mb-3">
                        <label class="text-muted font-weight-bold small">HARGA JUAL (RP)</label>
                        <input type="text" class="form-control input-harga" id="harga_display" data-target="harga_jual" value="{{ old('harga_jual', 0) }}">
                        <input type="hidden" name="harga_jual" id="harga_jual" value="{{ old('harga_jual', 0) }}">
                    </div>
                    <div class="form-group mb-4">
                        <label class="text-muted font-weight-bold small">KATEGORI (OPSIONAL)</label>
                        <input type="text" name="kategori" class="form-control" placeholder="Contoh: Roti Manis / Tawar" style="height: 40px;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success font-weight-bold">Simpan Roti</button>
                </div>
            </form>
        </div>
    </div>
</div>

@foreach($rotis as $roti)
    <!-- 2. MODAL KELOLA RESEP PER ROTI -->
    <div class="modal fade" id="modalResep{{ $roti->id }}" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalResepLabel{{ $roti->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border-radius: 12px; border: none;">
                <div class="modal-header bg-dark text-white" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                    <h5 class="modal-title" id="modalResepLabel{{ $roti->id }}">
                        Kelola Komposisi Resep: <strong>{{ $roti->nama_roti }}</strong>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('roti.resep.store', $roti->id) }}" method="POST">
                    @csrf
                    <div class="modal-body text-left p-4">
                        
                        <!-- Yield / Porsi Standar -->
                        <div class="card mb-4 border-0 shadow-sm" style="border-left: 5px solid #ffc107 !important; background-color: #fffdf5; border-radius: 8px;">
                            <div class="card-body">
                                <label class="form-label font-weight-bold text-dark mb-1">Porsi Standar Adonan (Yield)</label>
                                <div class="input-group" style="max-width: 300px;">
                                    <input type="number" name="porsi_resep" class="form-control text-center font-weight-bold" 
                                           value="{{ $roti->bahans->first()->pivot->porsi_resep ?? 12 }}" 
                                           placeholder="Contoh: 12" min="1" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text bg-white text-muted small">pcs roti / adonan</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- KOTAK INFORMASI KONVERSI -->
                        <div class="alert alert-warning py-2 mb-3 small">
                            <i class="bi bi-exclamation-triangle-fill"></i> <strong>Perhatian:</strong> Masukkan jumlah takaran berdasarkan <strong>Satuan Produksi / Terkecil</strong> bahan baku (misal: gram, ml, atau pcs) agar kalkulasi pengurangan stok otomatis berjalan akurat.
                        </div>

                        <h6 class="font-weight-bold text-secondary mb-3">Daftar Takaran Bahan Baku</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle text-center" id="tabelBahan{{ $roti->id }}">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Pilih Bahan Baku</th>
                                        <th style="width: 250px;">Takaran / Jumlah Dibutuhkan</th>
                                        <th style="width: 70px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($roti->bahans as $bhn)
                                    <tr>
                                        <td>
                                            <select name="bahan_id[]" class="form-control select-bahan" required>
                                                @foreach(\App\Models\Bahan::all() as $masterBahan)
                                                    <!-- Mengubah data-satuan menjadi $masterBahan->satuan_produksi -->
                                                    <option value="{{ $masterBahan->id }}" 
                                                            data-satuan="{{ $masterBahan->satuanProduksi->nama_satuan ?? 'gram' }}"
                                                            {{ $masterBahan->id == $bhn->id ? 'selected' : '' }}>
                                                        {{ $masterBahan->nama_bahan }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input type="number" name="jumlah_dibutuhkan[]" step="any" class="form-control text-center font-weight-bold" value="{{ $bhn->pivot->jumlah_dibutuhkan }}" required min="0.001">
                                                <!-- Mengubah label inisial dari data tersimpan menggunakan $bhn->satuan_produksi -->
                                                <span class="input-group-text bg-light text-muted satuan-label" style="min-width: 70px;">{{ $bhn->satuanProduksi->nama_satuan ?? 'gram' }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm hapus-baris">Hapus</button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td>
                                            <select name="bahan_id[]" class="form-control select-bahan" required>
                                                <option value="" disabled selected>-- Pilih Bahan Baku --</option>
                                                @foreach(\App\Models\Bahan::all() as $masterBahan)
                                                    <!-- Mengubah data-satuan menjadi $masterBahan->satuan_produksi -->
                                                    <option value="{{ $masterBahan->id }}" data-satuan="{{ $masterBahan->satuanProduksi->nama_satuan ?? 'gram' }}">{{ $masterBahan->nama_bahan }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input type="number" name="jumlah_dibutuhkan[]" step="any" class="form-control text-center" placeholder="Takaran" required min="0.001">
                                                <span class="input-group-text bg-light text-muted satuan-label" style="min-width: 70px;">-</span>
                                            </div>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm hapus-baris">Hapus</button>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <button type="button" class="btn btn-primary btn-sm font-weight-bold mt-2 tambah-bahan-btn" data-id="{{ $roti->id }}">
                            + Tambah Baris Bahan
                        </button>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary font-weight-bold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-dark font-weight-bold text-warning">Simpan Resep</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 3. MODAL EDIT ROTI PER ROTI -->
    <div class="modal fade" id="modalEdit{{ $roti->id }}" tabindex="-1" aria-labelledby="modalEditLabel{{ $roti->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditLabel{{ $roti->id }}">Edit Varian Roti</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('roti.update', $roti->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body text-left">
                        <div class="form-group mb-3">
                            <label class="text-muted font-weight-bold small">NAMA ROTI</label>
                            <input type="text" name="nama_roti" class="form-control" value="{{ $roti->nama_roti }}" required style="height: 40px;">
                        </div>
                        <div class="form-group mb-3">
                            <label class="text-muted font-weight-bold small">HARGA JUAL (RP)</label>
                            <input type="text" class="form-control input-harga" 
                                   id="harga_display_edit_{{ $roti->id }}" 
                                   data-target="harga_jual_edit_{{ $roti->id }}" 
                                   value="{{ number_format($roti->harga_jual, 0, ',', '.') }}">
                            <input type="hidden" name="harga_jual" id="harga_jual_edit_{{ $roti->id }}" value="{{ $roti->harga_jual }}">
                        </div>
                        <div class="form-group mb-4">
                            <label class="text-muted font-weight-bold small">KATEGORI (OPSIONAL)</label>
                            <input type="text" name="kategori" class="form-control" value="{{ $roti->kategori }}" style="height: 40px;">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection

@push('scripts')
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/format-rupiah.js') }}"></script>
    <script src="{{ asset('js/search-bahan.js') }}"></script>
    
    <script>
        $(document).ready(function() {
            // Handler perubahan dropdown bahan untuk mengganti label teks satuan secara dinamis
            $(document).on('change', '.select-bahan', function() {
                var opsiTerpilih = $(this).find(':selected');
                var satuanProduksi = opsiTerpilih.data('satuan') || 'gram';
                
                // Cari elemen label satuan di dalam baris yang sama, lalu ubah teksnya
                $(this).closest('tr').find('.satuan-label').text(satuanProduksi);
            });

            // Tambah baris resep dinamis
            $('.tambah-bahan-btn').click(function() {
                var rotiId = $(this).data('id');
                var tabelBody = $('#tabelBahan' + rotiId + ' tbody');
                
                var barisBaru = `
                    <tr>
                        <td>
                            <select name="bahan_id[]" class="form-control select-bahan" required>
                                <option value="" disabled selected>-- Pilih Bahan Baku --</option>
                                @foreach(\App\Models\Bahan::all() as $masterBahan)
                                    <!-- Mengubah data-satuan menjadi $masterBahan->satuan -->
                                    <option value="{{ $masterBahan->id }}" data-satuan="{{ $masterBahan->satuanProduksi->nama_satuan ?? 'gram' }}">{{ $masterBahan->nama_bahan }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <div class="input-group">
                                <input type="number" name="jumlah_dibutuhkan[]" step="any" class="form-control text-center" placeholder="Takaran" required min="0.001">
                                <!-- Default awal baris baru menggunakan strip (-) sebelum dipilih -->
                                <span class="input-group-text bg-light text-muted satuan-label" style="min-width: 70px;">-</span>
                            </div>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm hapus-baris">Hapus</button>
                        </td>
                    </tr>
                `;
                tabelBody.append(barisBaru);
            });

            // Hapus baris resep (min 1)
            $(document).on('click', '.hapus-baris', function() {
                var tbody = $(this).closest('tbody');
                if (tbody.find('tr').length > 1) {
                    $(this).closest('tr').remove();
                } else {
                    alert('Form resep adonan minimal harus memiliki 1 jenis bahan baku!');
                }
            });

            // Fitur pencarian lokal varian roti
            $('#cariRoti').on('keyup', function() {
                var value = $(this).val().toLowerCase();
                $("#tabelDaftarRoti tbody tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>
@endpush