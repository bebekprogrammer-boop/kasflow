@extends('layouts.app-bos')
@section('title', 'Laporan Bulanan - Bos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Laporan Bulanan</h1>
    <div>
        <form method="GET" class="d-flex gap-2">
            <input type="month" name="bulan" class="form-control" value="{{ $bulan }}" onchange="this.form.submit()">
            <button type="button" class="btn btn-success" onclick="window.print()">
                <i class="fa fa-print"></i> Print
            </button>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-dashboard bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Total Pendapatan</h5>
                <h2 class="card-text">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-dashboard bg-danger text-white">
            <div class="card-body">
                <h5 class="card-title">Total Pengeluaran</h5>
                <h2 class="card-text">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-dashboard bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Total Transaksi</h5>
                <h2 class="card-text">{{ $totalTransaksi }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-dashboard bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">Saldo Bersih</h5>
                <h2 class="card-text">Rp {{ number_format($totalPendapatan - $totalPengeluaran, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Chart Bulanan -->
<div class="card card-dashboard mb-4">
    <div class="card-header">
        <h5 class="mb-0">Grafik Bulanan - {{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->format('F Y') }}</h5>
    </div>
    <div class="card-body">
        <canvas id="bulananChart" height="100"></canvas>
    </div>
</div>

<!-- Detail Transaksi -->
<div class="card card-dashboard">
    <div class="card-header">
        <h5 class="mb-0">Detail Transaksi Bulanan</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kode</th>
                        <th>Jenis</th>
                        <th>Meja</th>
                        <th>Items</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksis as $transaksi)
                    <tr>
                        <td>{{ $transaksi->tanggal }}</td>
                        <td>{{ $transaksi->kode_transaksi }}</td>
                        <td>
                            <span class="badge bg-{{ $transaksi->jenis == 'pendapatan' ? 'success' : 'danger' }}">
                                {{ $transaksi->jenis }}
                            </span>
                        </td>
                        <td>
                            @if($transaksi->meja)
                            Meja {{ $transaksi->meja->nomor_meja }}
                            @else
                            -
                            @endif
                        </td>
                        <td>
                            @foreach($transaksi->items as $item)
                            <span class="badge bg-light text-dark">
                                {{ $item->menu->nama_menu }} ({{ $item->quantity }})
                            </span>
                            @endforeach
                        </td>
                        <td class="fw-bold">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('bulananChart').getContext('2d');
    const chartData = @json($chartData);

    const labels = Object.keys(chartData);
    const pendapatan = labels.map(label => chartData[label].pendapatan || 0);
    const pengeluaran = labels.map(label => chartData[label].pengeluaran || 0);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Pendapatan',
                    data: pendapatan,
                    backgroundColor: '#28a745',
                    borderColor: '#28a745',
                    borderWidth: 1
                },
                {
                    label: 'Pengeluaran',
                    data: pengeluaran,
                    backgroundColor: '#dc3545',
                    borderColor: '#dc3545',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': Rp ' + context.raw.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
