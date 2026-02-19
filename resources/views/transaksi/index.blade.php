@extends('layouts.app')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Manajemen Transaksi</h1>
        <div>
            {{-- <a href="{{ route('transaksi.create') }}" class="btn btn-primary">Transaksi Baru</a> --}}
            <a href="{{ route('transaksi.pengeluaran.create') }}" class="btn btn-outline-danger">Catat Pengeluaran</a>
            <a href="{{ route('meja.index') }}" class="btn btn-warning">Kembali</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Card Saldo -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Saldo Hari Ini</h5>
                    <h2 class="card-text">Rp {{ number_format($saldoHariIni['saldo'], 0, ',', '.') }}</h2>
                    <small>Pendapatan: Rp {{ number_format($saldoHariIni['pendapatan'], 0, ',', '.') }}</small><br>
                    <small>Pengeluaran: Rp {{ number_format($saldoHariIni['pengeluaran'], 0, ',', '.') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Saldo Minggu Ini</h5>
                    <h2 class="card-text">Rp {{ number_format($saldoMingguIni['saldo'], 0, ',', '.') }}</h2>
                    <small>Pendapatan: Rp {{ number_format($saldoMingguIni['pendapatan'], 0, ',', '.') }}</small><br>
                    <small>Pengeluaran: Rp {{ number_format($saldoMingguIni['pengeluaran'], 0, ',', '.') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Saldo Bulan Ini</h5>
                    <h2 class="card-text">Rp {{ number_format($saldoBulanIni['saldo'], 0, ',', '.') }}</h2>
                    <small>Pendapatan: Rp {{ number_format($saldoBulanIni['pendapatan'], 0, ',', '.') }}</small><br>
                    <small>Pengeluaran: Rp {{ number_format($saldoBulanIni['pengeluaran'], 0, ',', '.') }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Periode -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Riwayat Transaksi</h5>
    </div>
    <div class="card-body">
        <div class="btn-group mb-3">
            <a href="{{ route('transaksi.index', ['periode' => 'hari-ini']) }}"
               class="btn btn-{{ $periode == 'hari-ini' ? 'primary' : 'outline-primary' }}">Hari Ini</a>
            <a href="{{ route('transaksi.index', ['periode' => 'minggu-ini']) }}"
               class="btn btn-{{ $periode == 'minggu-ini' ? 'primary' : 'outline-primary' }}">Minggu Ini</a>
            <a href="{{ route('transaksi.index', ['periode' => 'bulan-ini']) }}"
               class="btn btn-{{ $periode == 'bulan-ini' ? 'primary' : 'outline-primary' }}">Bulan Ini</a>
        </div>

        <!-- Tab untuk memisahkan pendapatan dan pengeluaran -->
        <ul class="nav nav-tabs mb-3" id="transaksiTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pendapatan-tab" data-bs-toggle="tab" data-bs-target="#pendapatan" type="button" role="tab" aria-controls="pendapatan" aria-selected="true">
                    Pendapatan
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pengeluaran-tab" data-bs-toggle="tab" data-bs-target="#pengeluaran" type="button" role="tab" aria-controls="pengeluaran" aria-selected="false">
                    Pengeluaran
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="semua-tab" data-bs-toggle="tab" data-bs-target="#semua" type="button" role="tab" aria-controls="semua" aria-selected="false">
                    Semua Transaksi
                </button>
            </li>
        </ul>

        <div class="tab-content" id="transaksiTabContent">
            <!-- Tab Pendapatan -->
            <div class="tab-pane fade show active" id="pendapatan" role="tabpanel" aria-labelledby="pendapatan-tab">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Tanggal/Waktu</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $pendapatans = $transaksis->where('jenis', 'pendapatan');
                            @endphp
                            @forelse ($pendapatans as $transaksi)
                            <tr>
                                <td>{{ $transaksi->kode_transaksi }}</td>
                                <td>
                                    {{ $transaksi->tanggal }}<br>
                                    <small class="text-muted">{{ $transaksi->waktu }}</small>
                                </td>
                                <td>
                                    @foreach($transaksi->items as $item)
                                    <span class="badge bg-light text-dark">
                                        {{ $item->menu->nama_menu }} ({{ $item->quantity }})
                                    </span>
                                    @endforeach
                                    @if($transaksi->keterangan)
                                    <br><small>{{ $transaksi->keterangan }}</small>
                                    @endif
                                </td>
                                <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('transaksi.show', $transaksi->id) }}" class="btn btn-info btn-sm">Detail</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada transaksi pendapatan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Pengeluaran -->
            <div class="tab-pane fade" id="pengeluaran" role="tabpanel" aria-labelledby="pengeluaran-tab">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Tanggal/Waktu</th>
                                <th>Keterangan</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $pengeluarans = $transaksis->where('jenis', 'pengeluaran');
                            @endphp
                            @forelse ($pengeluarans as $transaksi)
                            <tr>
                                <td>{{ $transaksi->kode_transaksi }}</td>
                                <td>
                                    {{ $transaksi->tanggal }}<br>
                                    <small class="text-muted">{{ $transaksi->waktu }}</small>
                                </td>
                                <td>
                                    {{ $transaksi->keterangan ?? '-' }}
                                </td>
                                <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('transaksi.show', $transaksi->id) }}" class="btn btn-info btn-sm">Detail</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada transaksi pengeluaran</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Semua Transaksi -->
            <div class="tab-pane fade" id="semua" role="tabpanel" aria-labelledby="semua-tab">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Tanggal/Waktu</th>
                                <th>Jenis</th>
                                <th>Items/Keterangan</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transaksis as $transaksi)
                            <tr>
                                <td>{{ $transaksi->kode_transaksi }}</td>
                                <td>
                                    {{ $transaksi->tanggal }}<br>
                                    <small class="text-muted">{{ $transaksi->waktu }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $transaksi->jenis == 'pendapatan' ? 'success' : 'danger' }}">
                                        {{ ucfirst($transaksi->jenis) }}
                                    </span>
                                </td>
                                <td>
                                    @if($transaksi->jenis == 'pendapatan')
                                        @foreach($transaksi->items as $item)
                                        <span class="badge bg-light text-dark">
                                            {{ $item->menu->nama_menu }} ({{ $item->quantity }})
                                        </span>
                                        @endforeach
                                        @if($transaksi->keterangan)
                                        <br><small>{{ $transaksi->keterangan }}</small>
                                        @endif
                                    @else
                                        {{ $transaksi->keterangan ?? '-' }}
                                    @endif
                                </td>
                                <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('transaksi.show', $transaksi->id) }}" class="btn btn-info btn-sm">Detail</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada transaksi</td>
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
