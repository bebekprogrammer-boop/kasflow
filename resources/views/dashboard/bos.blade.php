@extends('layouts.app-bos')
@section('title', 'Dashboard Utama')

@section('content')
<!-- Filter Section -->
<div class="card">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="card-title mb-2"><i class="fas fa-filter me-2"></i>Filter Periode Laporan</h5>
                <p class="text-muted mb-0">Pilih periode untuk melihat data statistik</p>
            </div>
            <div class="col-md-4">
                <form method="GET">
                    <div class="input-group">
                        <select name="periode" class="form-select" onchange="this.form.submit()">
                            <option value="hari-ini" {{ $periode == 'hari-ini' ? 'selected' : '' }}>📊 Hari Ini</option>
                            <option value="minggu-ini" {{ $periode == 'minggu-ini' ? 'selected' : '' }}>📈 Minggu Ini</option>
                            <option value="bulan-ini" {{ $periode == 'bulan-ini' ? 'selected' : '' }}>📅 Bulan Ini</option>
                            <option value="bulan-lalu" {{ $periode == 'bulan-lalu' ? 'selected' : '' }}>📆 Bulan Lalu</option>
                            <option value="custom-bulan">🗓️ Pilih Bulan</option>
                        </select>
                        @if($periode == 'custom-bulan')
                        <input type="month" name="bulan" class="form-control" value="{{ $filterBulan }}" onchange="this.form.submit()">
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Grid -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card success h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stat-label">TOTAL PENDAPATAN</div>
                        <div class="stat-value text-success">Rp {{ number_format($summary['total_pendapatan'], 0, ',', '.') }}</div>
                        <small class="text-muted">Periode terpilih</small>
                    </div>
                    <div class="stat-icon text-success">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card danger h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stat-label">TOTAL PENGELUARAN</div>
                        <div class="stat-value text-danger">Rp {{ number_format($summary['total_pengeluaran'], 0, ',', '.') }}</div>
                        <small class="text-muted">Periode terpilih</small>
                    </div>
                    <div class="stat-icon text-danger">
                        <i class="fas fa-credit-card"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card info h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stat-label">TOTAL TRANSAKSI</div>
                        <div class="stat-value text-info">{{ $summary['total_transaksi'] }}</div>
                        <small class="text-muted">{{ $summary['meja_terpakai'] }}/{{ $summary['total_meja'] }} meja aktif</small>
                    </div>
                    <div class="stat-icon text-info">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card primary h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stat-label">RATA-RATA TRANSAKSI</div>
                        <div class="stat-value text-primary">Rp {{ number_format($summary['rata_rata_transaksi'], 0, ',', '.') }}</div>
                        <small class="text-muted">Per transaksi</small>
                    </div>
                    <div class="stat-icon text-primary">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts & Analytics -->
<div class="row g-3">
    <!-- Main Chart -->
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-area me-2"></i>Trend Pendapatan vs Pengeluaran
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="pendapatanChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Stats -->
    <div class="col-xl-4">
        <!-- Top Menu -->
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-fire me-2"></i>Menu Terlaris
                </h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @foreach($menuTerlaris as $index => $item)
                    <div class="list-group-item px-0 py-2 border-0">
                        <div class="d-flex align-items-center">
                            <span class="badge bg-primary me-3">{{ $index + 1 }}</span>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">{{ $item->menu->nama_menu }}</h6>
                                <small class="text-muted">{{ $item->menu->kategori }}</small>
                            </div>
                            <span class="badge bg-success">{{ $item->total_terjual }}x</span>
                        </div>
                    </div>
                    @endforeach
                    @if($menuTerlaris->isEmpty())
                    <div class="text-center py-3">
                        <i class="fas fa-utensils text-muted fa-2x mb-2"></i>
                        <p class="text-muted mb-0">Belum ada data penjualan</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Low Stock Alert -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0 text-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>Stok Menipis
                </h5>
            </div>
            <div class="card-body">
                @if($stokMenipis->isEmpty())
                <div class="text-center py-2">
                    <i class="fas fa-check-circle text-success fa-2x mb-2"></i>
                    <p class="text-muted mb-0">Semua stok aman</p>
                </div>
                @else
                <div class="list-group list-group-flush">
                    @foreach($stokMenipis as $stok)
                    <div class="list-group-item px-0 py-2 border-0">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small">{{ $stok->nama_barang }}</span>
                            <span class="badge bg-{{ $stok->stok < 5 ? 'danger' : 'warning' }}">
                                {{ $stok->stok }} {{ $stok->satuan }}
                            </span>
                        </div>
                        <div class="progress" style="height: 4px;">
                            <div class="progress-bar bg-{{ $stok->stok < 5 ? 'danger' : 'warning' }}"
                                 style="width: {{ min(($stok->stok / 10) * 100, 100) }}%">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-history me-2"></i>Transaksi Terbaru
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Waktu</th>
                        <th>Jenis</th>
                        <th>Meja</th>
                        <th>Items</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksiTerbaru as $transaksi)
                    <tr>
                        <td><strong>{{ $transaksi->kode_transaksi }}</strong></td>
                        <td>{{ $transaksi->waktu }}</td>
                        <td>
                            <span class="badge bg-{{ $transaksi->jenis == 'pendapatan' ? 'success' : 'danger' }}">
                                <i class="fas fa-{{ $transaksi->jenis == 'pendapatan' ? 'arrow-up' : 'arrow-down' }} me-1"></i>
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
                            <small class="badge bg-light text-dark me-1">
                                {{ $item->menu->nama_menu }} ({{ $item->quantity }})
                            </small>
                            @endforeach
                        </td>
                        <td class="fw-bold text-{{ $transaksi->jenis == 'pendapatan' ? 'success' : 'danger' }}">
                            Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                    @if($transaksiTerbaru->isEmpty())
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class="fas fa-receipt text-muted fa-2x mb-2"></i>
                            <p class="text-muted mb-0">Belum ada transaksi</p>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart Configuration
    const ctx = document.getElementById('pendapatanChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartData['dates']),
            datasets: [
                {
                    label: 'Pendapatan',
                    data: @json($chartData['pendapatan']),
                    borderColor: '#00b894',
                    backgroundColor: 'rgba(0, 184, 148, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#00b894',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4
                },
                {
                    label: 'Pengeluaran',
                    data: @json($chartData['pengeluaran']),
                    borderColor: '#d63031',
                    backgroundColor: 'rgba(214, 48, 49, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#d63031',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(255, 255, 255, 0.95)',
                    titleColor: '#2d3436',
                    bodyColor: '#2d3436',
                    borderColor: '#eef2f7',
                    borderWidth: 1,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': Rp ' + context.raw.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        drawBorder: false,
                        color: '#f1f3f4'
                    },
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        },
                        font: {
                            size: 11
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 11
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
