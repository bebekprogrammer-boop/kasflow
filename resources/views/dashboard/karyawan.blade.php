@extends('layouts.app')

@section('title', 'Dashboard Karyawan')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard Kasir</h1>
    <div class="btn-toolbar mb-2 mb-md-0">

    </div>
</div>

<!-- Saldo Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card card-dashboard stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Saldo</h6>
                        <h3 class="card-text">Rp {{ number_format($saldoBulanIni['saldo'], 0, ',', '.') }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-wallet fa-2x"></i>
                    </div>
                </div>
                <small class="text-muted">Update: {{ now()->format('d M Y') }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
    <div class="card card-dashboard income-card">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="card-title">Pendapatan</h6>
                    <h3 class="card-text">Rp {{ number_format($saldoHariIni['pendapatan'], 0, ',', '.') }}</h3>
                </div>
                <div class="align-self-center">
                    <i class="fas fa-arrow-up fa-2x text-success"></i>
                </div>
            </div>
            <small class="text-muted">Hari Ini</small>
        </div>
    </div>
</div>
    <div class="col-md-4">
        <div class="card card-dashboard expense-card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Pengeluaran</h6>
                        <h3 class="card-text">Rp {{ number_format($saldoBulanIni['pengeluaran'], 0, ',', '.') }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-arrow-down fa-2x text-danger"></i>
                    </div>
                </div>
                <small class="text-muted">Bulan Ini</small>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-dashboard">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('stokbarang.index') }}" class="btn btn-primary btn-lg w-100 py-3">
                            <i class="fas fa-boxes fa-2x mb-2"></i><br>
                            Kelola Stok
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('menu.index') }}" class="btn btn-success btn-lg w-100 py-3">
                            <i class="fas fa-utensils fa-2x mb-2"></i><br>
                            Kelola Menu
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('meja.index') }}" class="btn btn-info btn-lg w-100 py-3">
                            <i class="fas fa-cash-register fa-2x mb-2"></i><br>
                            Transaksi Baru
                        </a>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
   <!-- Riwayat Transaksi -->
<div class="col-md-8">
    <div class="card card-dashboard">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Riwayat Transaksi Hari Ini</h5>
            <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Waktu</th>
                            <th>Jenis</th>
                            <th>Keterangan</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $transaksiHariIni = \App\Models\Transaksi::with('items.menu')
                                ->hariIni()
                                ->latest()
                                ->take(10) // Limit 10 transaksi terbaru
                                ->get();
                        @endphp

                        @forelse ($transaksiHariIni as $index => $transaksi)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $transaksi->waktu }}</td>
                            <td>
                                <span class="badge bg-{{ $transaksi->jenis == 'pendapatan' ? 'success' : 'danger' }}">
                                    {{ $transaksi->jenis == 'pendapatan' ? 'Penjualan' : 'Pengeluaran' }}
                                </span>
                            </td>
                            <td>
                                @if($transaksi->jenis == 'pendapatan')
                                    @if($transaksi->items->count() > 0)
                                        {{ $transaksi->items->first()->menu->nama_menu }}
                                        @if($transaksi->items->count() > 1)
                                            + {{ $transaksi->items->count() - 1 }} item lainnya
                                        @endif
                                    @else
                                        {{ $transaksi->keterangan ?? 'Penjualan' }}
                                    @endif
                                @else
                                    {{ $transaksi->keterangan ?? 'Pengeluaran' }}
                                @endif
                            </td>
                            <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-success">Sukses</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada transaksi hari ini</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

    <!-- Stok Alert -->
<div class="col-md-4">
    <div class="card card-dashboard">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Stok Bahan</h5>
            <a href="{{ route('stokbarang.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
        <div class="card-body">
            @php
                // Ambil stok barang yang menipis (stok <= 20)
                $stokMenipis = \App\Models\StokBarang::where('stok', '<=', 20)
                    ->orderBy('stok', 'asc')
                    ->take(5) // Limit 5 item saja
                    ->get();
            @endphp

            @forelse ($stokMenipis as $stok)
                <div class="alert {{ $stok->stok <= 10 ? 'alert-danger' : 'alert-warning' }} mb-2">
                    <i class="fas {{ $stok->stok <= 10 ? 'fa-exclamation-circle' : 'fa-exclamation-triangle' }} me-2"></i>
                    <strong>{{ $stok->nama_barang }}</strong><br>
                    <small>Sisa: {{ $stok->stok }} {{ $stok->satuan }}</small>
                </div>
            @empty
                <div class="text-center text-muted">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <p>Semua stok tercukupi</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
</div>
@endsection
