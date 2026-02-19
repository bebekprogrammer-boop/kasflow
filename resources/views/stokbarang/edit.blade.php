@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>Edit Stok Barang
                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('stokbarang.update', $stokBarang->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" class="form-control @error('nama_barang') is-invalid @enderror"
                                   id="nama_barang" name="nama_barang"
                                   value="{{ old('nama_barang', $stokBarang->nama_barang) }}" required>
                            @error('nama_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select class="form-control @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                                <option value="">Pilih Kategori</option>
                                <option value="Minuman" {{ old('kategori', $stokBarang->kategori) == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                <option value="Makanan" {{ old('kategori', $stokBarang->kategori) == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="stok" class="form-label">Jumlah Stok</label>
                            <input type="number" class="form-control @error('stok') is-invalid @enderror"
                                   id="stok" name="stok" min="0"
                                   value="{{ old('stok', $stokBarang->stok) }}" required>
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="satuan" class="form-label">Satuan</label>
                            <select class="form-control @error('satuan') is-invalid @enderror" id="satuan" name="satuan" required>
                                <option value="">Pilih Satuan</option>
                                <option value="pcs" {{ old('satuan', $stokBarang->satuan) == 'pcs' ? 'selected' : '' }}>pcs</option>
                                <option value="satuan" {{ old('satuan', $stokBarang->satuan) == 'satuan' ? 'selected' : '' }}>satuan</option>
                                <option value="kg" {{ old('satuan', $stokBarang->satuan) == 'kg' ? 'selected' : '' }}>kg</option>
                                <option value="liter" {{ old('satuan', $stokBarang->satuan) == 'liter' ? 'selected' : '' }}>liter</option>
                            </select>
                            @error('satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-1"></i>Perbarui
                            </button>
                            <a href="{{ route('stokbarang.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
