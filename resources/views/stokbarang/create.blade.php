@extends('layouts.app')
@section('content')
<h1>Tambah Stok Barang Baru</h1>
<form action="{{ route('stokbarang.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="nama_barang" class="form-label">Nama Barang</label>
        <input type="text" class="form-control" id="nama_barang" name="nama_barang" required>
    </div>
    <div class="mb-3">
        <label for="kategori" class="form-label">Kategori</label>
        <select class="form-control" id="kategori" name="kategori" required>
            <option value="">Pilih Kategori</option>
            <option value="Minuman">Minuman</option>
            <option value="Makanan">Makanan</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="stok" class="form-label">Jumlah Stok</label>
        <input type="number" class="form-control" id="stok" name="stok" min="0" required>
    </div>
    <div class="mb-3">
        <label for="satuan" class="form-label">Satuan</label>
        <select class="form-control" id="satuan" name="satuan" required>
            <option value="">Pilih Satuan</option>
            <option value="pcs">pcs</option>
            <option value="satuan">satuan</option>
            <option value="kg">kg</option>
            <option value="liter">liter</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('stokbarang.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
