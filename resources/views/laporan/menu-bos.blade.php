@extends('layouts.app-bos')
@section('title', 'Laporan Menu - Bos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Laporan Penjualan Menu</h1>
    <div>
        <form method="GET" class="d-flex gap-2">
            <select name="periode" class="form-select" onchange="this.form.submit()">
                <option value="hari-ini" {{ $periode == 'hari-ini' ? 'selected' : '' }}>Hari Ini</option>
                <option value="minggu-ini" {{ $periode == 'minggu-ini' ? 'selected' : '' }}>Minggu Ini</option>
                <option value="bulan-ini" {{ $periode == 'bulan-ini' ? 'selected' : '' }}>Bulan Ini</option>
                <option value="bulan-lalu" {{ $periode == 'bulan-lalu' ? 'selected' : '' }}>Bulan Lalu</option>
            </select>
            <button type="button" class="btn btn-success" onclick="window.print()">
                <i class="fa fa-print"></i> Print
            </button>
        </form>
    </div>
</div>

<div class="card card-dashboard">
    <div class="card-header">
        <h5 class="mb-0">Statistik Penjualan Menu</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Terjual</th>
                        <th>Total Pendapatan</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalSemua = $menuTerlaris->sum('total_pendapatan');
                    @endphp
                    @foreach($menuTerlaris as $index => $item)
                    @php
                        $persentase = $totalSemua > 0 ? ($item->total_pendapatan / $totalSemua) * 100 : 0;
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->menu->nama_menu }}</td>
                        <td>{{ $item->menu->kategori }}</td>
                        <td>Rp {{ number_format($item->menu->harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-primary">{{ $item->total_terjual }}</span>
                        </td>
                        <td class="fw-bold">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                        <td>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-success"
                                     style="width: {{ $persentase }}%"
                                     role="progressbar">
                                    {{ number_format($persentase, 1) }}%
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="fw-bold">
                    <tr>
                        <td colspan="4" class="text-end">Total:</td>
                        <td>{{ $menuTerlaris->sum('total_terjual') }}</td>
                        <td>Rp {{ number_format($totalSemua, 0, ',', '.') }}</td>
                        <td>100%</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
