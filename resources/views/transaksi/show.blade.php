@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Detail Transaksi: {{ $transaksi->kode_transaksi }}</h1>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Tanggal:</strong> {{ $transaksi->tanggal }}</p>
                    <p><strong>Waktu:</strong> {{ $transaksi->waktu }}</p>
                    <p><strong>Jenis:</strong>
                        <span class="badge bg-{{ $transaksi->jenis == 'pendapatan' ? 'success' : 'danger' }}">
                            {{ ucfirst($transaksi->jenis) }}
                        </span>
                    </p>
                    @if($transaksi->keterangan)
                    <p><strong>Keterangan:</strong> {{ $transaksi->keterangan }}</p>
                    @endif
                </div>
                <div class="col-md-6 text-end">
                    <h3 class="text-{{ $transaksi->jenis == 'pendapatan' ? 'success' : 'danger' }}">
                        Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                    </h3>
                </div>
            </div>

            <hr>

            <h5>Items:</h5>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Quantity</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksi->items as $item)
                        <tr>
                            <td>{{ $item->menu->nama_menu }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
