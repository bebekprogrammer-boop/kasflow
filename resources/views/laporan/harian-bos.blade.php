@extends('layouts.app-bos')
@section('title', 'Laporan Harian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1"><i class="fas fa-calendar-day me-2"></i>Laporan Harian</h2>
        <p class="text-muted mb-0">Detail transaksi harian restoran</p>
    </div>
    <div class="d-flex gap-2">
        <form method="GET" class="d-flex gap-2">
            <input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}" onchange="this.form.submit()">
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <i class="fas fa-print me-2"></i>Print
            </button>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card success h-100">
            <div class="card-body text-center">
                <div class="stat-icon text-success mb-3">
                    <i class="fas fa-money-bill-wave fa-2x"></i>
                </div>
                <div class="stat-label">PENDAPATAN</div>
                <div class="stat-value text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card danger h-100">
            <div class="card-body text-center">
                <div class="stat-icon text-danger mb-3">
                    <i class="fas fa-credit-card fa-2x"></i>
                </div>
                <div class="stat-label">PENGELUARAN</div>
                <div class="stat-value text-danger">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card info h-100">
            <div class="card-body text-center">
                <div class="stat-icon text-info mb-3">
                    <i class="fas fa-shopping-cart fa-2x"></i>
                </div>
                <div class="stat-label">TRANSAKSI</div>
                <div class="stat-value text-info">{{ $totalTransaksi }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Transactions Table -->
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-list me-2"></i>
            Detail Transaksi - {{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Waktu</th>
                        <th>Jenis</th>
                        <th>Meja</th>
                        <th>Items</th>
                        <th>Keterangan</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksis as $transaksi)
                    <tr>
                        <td><strong>{{ $transaksi->kode_transaksi }}</strong></td>
                        <td>{{ $transaksi->waktu }}</td>
                        <td>
                            <span class="badge bg-{{ $transaksi->jenis == 'pendapatan' ? 'success' : 'danger' }}">
                                {{ $transaksi->jenis }}
                            </span>
                        </td>
                        <td>
                            @if($transaksi->meja)
                            <span class="badge bg-primary">Meja {{ $transaksi->meja->nomor_meja }}</span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @foreach($transaksi->items as $item)
                            <small class="d-block text-muted">
                                {{ $item->menu->nama_menu }} ({{ $item->quantity }}x)
                            </small>
                            @endforeach
                        </td>
                        <td>{{ $transaksi->keterangan ?? '-' }}</td>
                        <td class="fw-bold text-{{ $transaksi->jenis == 'pendapatan' ? 'success' : 'danger' }}">
                            Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="fw-bold">
                    <tr>
                        <td colspan="6" class="text-end">Total Pendapatan:</td>
                        <td class="text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="6" class="text-end">Total Pengeluaran:</td>
                        <td class="text-danger">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="6" class="text-end">Saldo Bersih:</td>
                        <td class="text-primary">Rp {{ number_format($totalPendapatan - $totalPengeluaran, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
