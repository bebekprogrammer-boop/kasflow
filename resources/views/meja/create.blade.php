@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Tambah Meja Baru</h1>

    <form action="{{ route('meja.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <label for="nomor_meja" class="form-label">Nomor Meja</label>
                    <input type="text" class="form-control" id="nomor_meja" name="nomor_meja"
                           placeholder="Contoh: 1, A1, VIP-1" required>
                </div>
                <div class="mb-3">
                    <label for="kapasitas" class="form-label">Kapasitas</label>
                    <input type="number" class="form-control" id="kapasitas" name="kapasitas"
                           min="1" value="2" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-success">Simpan Meja</button>
                    <a href="{{ route('meja.index') }}" class="btn btn-secondary mt-2">Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
