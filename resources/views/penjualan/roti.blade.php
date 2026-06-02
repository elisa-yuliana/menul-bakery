@extends('layouts.app') {{-- Sesuaikan dengan template induk kamu --}}

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 text-dark font-weight-bold">Master Data Varian Roti</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Sukses!</strong> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <!-- TEPAT DI SINI: Form Tambah Roti (Kiri) -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0" style="border-radius: 10px;">
                <div class="card-header bg-white border-0 pt-4">
                    <h5 class="card-title font-weight-bold text-dark m-0">Tambah Varian Baru</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('roti.store') }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="text-muted font-weight-bold small">NAMA ROTI</label>
                            <input type="text" name="nama_roti" class="form-control" placeholder="Contoh: Roti Cokelat Lumer" required style="height: 40px;">
                        </div>
                        <div class="form-group mb-3">
                            <label class="text-muted font-weight-bold small">HARGA JUAL (RP)</label>
                            <input type="text" class="form-control input-harga" 
                                        id="harga_display" 
                                        data-target="harga_jual" 
                                        value="{{ old('harga_jual', 0) }}">

                            <input type="hidden" name="harga_jual" id="harga_jual" value="{{ old('harga_jual', 0) }}">
                        </div>
                        <div class="form-group mb-4">
                            <label class="text-muted font-weight-bold small">KATEGORI (OPSIONAL)</label>
                            <input type="text" name="kategori" class="form-control" placeholder="Contoh: Roti Manis / Tawar" style="height: 40px;">
                        </div>
                        <button type="submit" class="btn btn-success btn-block font-weight-bold" style="height: 40px;">Simpan Roti</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- TEPAT DI SINI: Tabel Daftar Roti (Kanan) -->
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm border-0" style="border-radius: 10px;">
                <div class="card-header bg-white border-0 pt-4">
                    <h5 class="card-title font-weight-bold text-dark m-0">Daftar Menu Menul Bakery</h5>
                </div>
                <div class="search-container">
                            <input type="text" id="cariBahan" class="form-control" placeholder="Ketik nama bahan untuk mencari...">
                            <span class="input-group-text bg-primary text-white">
                                <img src="{{ ('img\icons\search.svg') }}" class=" align-items-center icon-putih">
                            </span>
                        </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover text-center align-middle">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Roti</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rotis as $index => $roti)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td class="text-left font-weight-bold">{{ $roti->nama_roti }}</td>
                                        <td><span class="badge badge-secondary p-2 text-dark">{{ $roti->kategori ?? '-' }}</span></td>
                                        <td class="text-right">Rp {{ number_format($roti->harga_jual, 0, ',', '.') }}</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $roti->id }}">
                                                    Edit
                                                </button>
                                            <form action="{{ route('roti.destroy', $roti->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus varian ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Hapus</button>
                                            </form>
                                        </td>
                                            <!-- Modal Edit -->
                                            <div class="modal fade" id="modalEdit{{ $roti->id }}" tabindex="-1" aria-labelledby="modalEditLabel{{ $roti->id }}" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="modalEditLabel{{ $roti->id }}">Edit Varian Roti</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form action="{{ route('roti.update', $roti->id) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="modal-body">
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
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-muted p-4">Belum ada data roti. Silakan tambah data di kolom sebelah kiri.</td>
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
        <script src="{{ asset('js/search-bahan.js') }}"></script>
        @endpush