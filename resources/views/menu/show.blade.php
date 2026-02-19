@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Detail Menu: {{ $menu->nama_menu }}</h1>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="card-title">{{ $menu->nama_menu }}</h5>
                    <p class="card-text"><strong>Kategori:</strong> {{ $menu->kategori }}</p>
                    <p class="card-text"><strong>Harga:</strong> Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                    <p class="card-text"><strong>Deskripsi:</strong> {{ $menu->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                    <p class="card-text">
                        <strong>Status:</strong>
                        <span class="badge bg-{{ $menu->tersedia ? 'success' : 'danger' }}">
                            {{ $menu->tersedia ? 'Tersedia' : 'Tidak Tersedia' }}
                        </span>
                    </p>
                </div>
                <div class="col-md-6">
                    <h5>Bahan Baku:</h5>
                    <ul class="list-group">
                        @foreach($menu->bahanBaku as $bahan)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $bahan->nama_barang }}
                            <span class="badge bg-primary rounded-pill">
                                {{ $bahan->pivot->jumlah }} {{ $bahan->pivot->satuan }}
                            </span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('menu.edit', $menu->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('menu.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
        </div>
    </div>
</div>
@endsection
