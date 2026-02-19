<?php
namespace App\Http\Controllers;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use App\Models\Menu;
use App\Models\StokBarang;
use App\Models\Meja;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;

class DashboardBosController extends Controller
{
    public function bosDashboard(Request $request): View
    {
        $periode = $request->get('periode', 'hari-ini');
        $filterBulan = $request->get('bulan', now()->format('Y-m'));

        // Data untuk card summary
        $summary = $this->getSummaryData($periode, $filterBulan);

        // Data untuk chart pendapatan vs pengeluaran
        $chartData = $this->getChartData($periode, $filterBulan);

        // Data menu terlaris
        $menuTerlaris = $this->getMenuTerlaris($periode, $filterBulan);

        // Data stok menipis
        $stokMenipis = $this->getStokMenipis();

        // Data transaksi terbaru
        $transaksiTerbaru = $this->getTransaksiTerbaru();

        return view('dashboard.bos', compact(
            'summary',
            'chartData',
            'menuTerlaris',
            'stokMenipis',
            'transaksiTerbaru',
            'periode',
            'filterBulan'
        ));
    }

    public function laporanHarian(Request $request): View
    {
        $tanggal = $request->get('tanggal', now()->format('Y-m-d'));

        $transaksis = Transaksi::with(['items.menu', 'meja'])
            ->whereDate('tanggal', $tanggal)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalPendapatan = $transaksis->where('jenis', 'pendapatan')->sum('total_harga');
        $totalPengeluaran = $transaksis->where('jenis', 'pengeluaran')->sum('total_harga');
        $totalTransaksi = $transaksis->count();

        return view('laporan.harian-bos', compact(
            'transaksis',
            'totalPendapatan',
            'totalPengeluaran',
            'totalTransaksi',
            'tanggal'
        ));
    }

    public function laporanBulanan(Request $request): View
    {
        $bulan = $request->get('bulan', now()->format('Y-m'));

        $transaksis = Transaksi::with(['items.menu', 'meja'])
            ->whereYear('tanggal', substr($bulan, 0, 4))
            ->whereMonth('tanggal', substr($bulan, 5, 2))
            ->orderBy('tanggal', 'desc')
            ->get();

        // Group by tanggal untuk chart
        $chartData = $transaksis->groupBy('tanggal')->map(function ($items) {
            return [
                'pendapatan' => $items->where('jenis', 'pendapatan')->sum('total_harga'),
                'pengeluaran' => $items->where('jenis', 'pengeluaran')->sum('total_harga'),
            ];
        });

        $totalPendapatan = $transaksis->where('jenis', 'pendapatan')->sum('total_harga');
        $totalPengeluaran = $transaksis->where('jenis', 'pengeluaran')->sum('total_harga');
        $totalTransaksi = $transaksis->count();

        return view('laporan.bulanan-bos', compact(
            'transaksis',
            'chartData',
            'totalPendapatan',
            'totalPengeluaran',
            'totalTransaksi',
            'bulan'
        ));
    }

    public function laporanMenu(Request $request): View
    {
        $periode = $request->get('periode', 'bulan-ini');
        $startDate = $this->getStartDate($periode);

        $menuTerlaris = TransaksiItem::with('menu')
            ->whereHas('transaksi', function($query) use ($startDate) {
                $query->where('jenis', 'pendapatan')
                      ->where('created_at', '>=', $startDate);
            })
            ->selectRaw('menu_id, SUM(quantity) as total_terjual, SUM(subtotal) as total_pendapatan')
            ->groupBy('menu_id')
            ->orderBy('total_terjual', 'desc')
            ->get();

        return view('laporan.menu-bos', compact('menuTerlaris', 'periode'));
    }

    private function getSummaryData($periode, $filterBulan)
    {
        $startDate = $this->getStartDate($periode, $filterBulan);
        $endDate = $this->getEndDate($periode, $filterBulan);

        // Query untuk semua transaksi dalam periode
        $query = Transaksi::whereBetween('created_at', [$startDate, $endDate]);

        // Query terpisah untuk pendapatan dan pengeluaran
        $pendapatanQuery = Transaksi::where('jenis', 'pendapatan')
            ->whereBetween('created_at', [$startDate, $endDate]);

        $pengeluaranQuery = Transaksi::where('jenis', 'pengeluaran')
            ->whereBetween('created_at', [$startDate, $endDate]);

        $totalPendapatan = $pendapatanQuery->sum('total_harga');
        $totalPengeluaran = $pengeluaranQuery->sum('total_harga');
        $totalTransaksi = $query->count();

        // Rata-rata transaksi hanya untuk pendapatan
        $rataRata = $totalTransaksi > 0 ? $totalPendapatan / $totalTransaksi : 0;

        return [
            'total_pendapatan' => $totalPendapatan,
            'total_pengeluaran' => $totalPengeluaran,
            'total_transaksi' => $totalTransaksi,
            'rata_rata_transaksi' => $rataRata,
            'meja_terpakai' => Meja::where('status', 'terpakai')->count(),
            'total_meja' => Meja::count(),
        ];
    }

    private function getChartData($periode, $filterBulan)
    {
        $startDate = $this->getStartDate($periode, $filterBulan);
        $endDate = $this->getEndDate($periode, $filterBulan);

        $dates = [];
        $pendapatan = [];
        $pengeluaran = [];

        if ($periode === 'hari-ini') {
            // Per jam
            for ($i = 0; $i < 24; $i++) {
                $hour = str_pad($i, 2, '0', STR_PAD_LEFT);
                $dates[] = $hour . ':00';

                $currentHourStart = $startDate->copy()->addHours($i);
                $currentHourEnd = $currentHourStart->copy()->addHour();

                $pendapatan[] = Transaksi::where('jenis', 'pendapatan')
                    ->whereBetween('created_at', [$currentHourStart, $currentHourEnd])
                    ->sum('total_harga');

                $pengeluaran[] = Transaksi::where('jenis', 'pengeluaran')
                    ->whereBetween('created_at', [$currentHourStart, $currentHourEnd])
                    ->sum('total_harga');
            }
        } else {
            // Per hari
            $current = $startDate->copy();
            while ($current <= $endDate) {
                $dates[] = $current->format('d M');

                $dayStart = $current->copy()->startOfDay();
                $dayEnd = $current->copy()->endOfDay();

                $pendapatan[] = Transaksi::where('jenis', 'pendapatan')
                    ->whereBetween('created_at', [$dayStart, $dayEnd])
                    ->sum('total_harga');

                $pengeluaran[] = Transaksi::where('jenis', 'pengeluaran')
                    ->whereBetween('created_at', [$dayStart, $dayEnd])
                    ->sum('total_harga');

                $current->addDay();
            }
        }

        return [
            'dates' => $dates,
            'pendapatan' => $pendapatan,
            'pengeluaran' => $pengeluaran,
        ];
    }

    private function getMenuTerlaris($periode, $filterBulan)
    {
        $startDate = $this->getStartDate($periode, $filterBulan);
        $endDate = $this->getEndDate($periode, $filterBulan);

        return TransaksiItem::with('menu')
            ->whereHas('transaksi', function($query) use ($startDate, $endDate) {
                $query->where('jenis', 'pendapatan')
                      ->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->selectRaw('menu_id, SUM(quantity) as total_terjual')
            ->groupBy('menu_id')
            ->orderBy('total_terjual', 'desc')
            ->limit(10)
            ->get();
    }

    private function getStokMenipis()
    {
        return StokBarang::where('stok', '<', 10)->orderBy('stok')->limit(10)->get();
    }

    private function getTransaksiTerbaru()
    {
        return Transaksi::with(['items.menu', 'meja'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    private function getStartDate($periode, $filterBulan = null)
    {
        switch ($periode) {
            case 'minggu-ini':
                return now()->startOfWeek();
            case 'bulan-ini':
                return now()->startOfMonth();
            case 'bulan-lalu':
                return now()->subMonth()->startOfMonth();
            case 'custom-bulan':
                return Carbon::createFromFormat('Y-m', $filterBulan)->startOfMonth();
            default: // hari-ini
                return now()->startOfDay();
        }
    }

    private function getEndDate($periode, $filterBulan = null)
    {
        switch ($periode) {
            case 'minggu-ini':
                return now()->endOfWeek();
            case 'bulan-ini':
                return now()->endOfMonth();
            case 'bulan-lalu':
                return now()->subMonth()->endOfMonth();
            case 'custom-bulan':
                return Carbon::createFromFormat('Y-m', $filterBulan)->endOfMonth();
            default: // hari-ini
                return now()->endOfDay();
        }
    }
}
