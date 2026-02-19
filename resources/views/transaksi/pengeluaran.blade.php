@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Catat Pengeluaran</h1>

    <form action="{{ route('transaksi.pengeluaran.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan Pengeluaran</label>
                    <input type="text" class="form-control" id="keterangan" name="keterangan"
                           placeholder="Contoh: Beli es batu, Bayar listrik, Gaji karyawan" required>
                </div>
                <div class="mb-3">
                    <label for="total_harga" class="form-label">Jumlah Pengeluaran</label>
                    <input type="number" class="form-control" id="total_harga" name="total_harga"
                           min="0" step="100" placeholder="0" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-danger">Simpan Pengeluaran</button>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary mt-2">Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
