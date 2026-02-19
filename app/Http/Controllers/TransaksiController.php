<?php
namespace App\Http\Controllers;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use App\Models\Menu;
use App\Models\StokBarang;
use App\Models\Saldo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $periode = $request->get('periode', 'hari-ini');

        $query = Transaksi::with('items.menu');

        switch ($periode) {
            case 'minggu-ini':
                $transaksis = $query->mingguIni()->latest()->get();
                break;
            case 'bulan-ini':
                $transaksis = $query->bulanIni()->latest()->get();
                break;
            default:
                $transaksis = $query->hariIni()->latest()->get();
                break;
        }

        $saldoHariIni = Saldo::getSaldoHariIni();
        $saldoMingguIni = Saldo::getSaldoMingguIni();
        $saldoBulanIni = Saldo::getSaldoBulanIni();

        return view('transaksi.index', compact('transaksis', 'periode', 'saldoHariIni', 'saldoMingguIni', 'saldoBulanIni'));
    }

    public function create(): View
    {
        $menus = Menu::with('bahanBaku')->where('tersedia', true)->get();
        return view('transaksi.create', compact('menus'));
    }

    public function store(Request $request): RedirectResponse
{
    $request->validate([
        'items' => 'required|array|min:1',
        'items.*.menu_id' => 'required|exists:menus,id',
        'items.*.quantity' => 'required|integer|min:1',
        'jenis' => 'required|in:pendapatan,pengeluaran',
        'keterangan' => 'nullable|string|max:255',
        'meja_id' => 'nullable|exists:mejas,id',
    ]);

    // Hitung total harga
    $totalHarga = 0;
    foreach ($request->items as $item) {
        $menu = Menu::find($item['menu_id']);
        $totalHarga += $menu->harga * $item['quantity'];
    }

    // Buat transaksi
    $transaksi = Transaksi::create([
        'kode_transaksi' => Transaksi::generateKodeTransaksi(),
        'tanggal' => now()->toDateString(),
        'waktu' => now()->toTimeString(),
        'total_harga' => $totalHarga,
        'jenis' => $request->jenis,
        'keterangan' => $request->keterangan,
        'meja_id' => $request->meja_id,
    ]);

    // Simpan items transaksi dan kurangi stok
    foreach ($request->items as $item) {
        $menu = Menu::find($item['menu_id']);

        // Simpan item transaksi
        TransaksiItem::create([
            'transaksi_id' => $transaksi->id,
            'menu_id' => $item['menu_id'],
            'quantity' => $item['quantity'],
            'harga_satuan' => $menu->harga,
            'subtotal' => $menu->harga * $item['quantity'],
        ]);

        // Kurangi stok bahan baku jika transaksi pendapatan (penjualan)
        if ($request->jenis === 'pendapatan') {
            $this->kurangiStokBahan($menu, $item['quantity']);
        }
    }

    // Update saldo
    Saldo::updateSaldo($totalHarga, $request->jenis);

    return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan.');
}

    public function show(Transaksi $transaksi): View
    {
        $transaksi->load('items.menu');
        return view('transaksi.show', compact('transaksi'));
    }

    public function createPengeluaran(): View
    {
        return view('transaksi.pengeluaran');
    }

    public function storePengeluaran(Request $request): RedirectResponse
    {
        $request->validate([
            'keterangan' => 'required|string|max:255',
            'total_harga' => 'required|numeric|min:0',
        ]);

        $transaksi = Transaksi::create([
            'kode_transaksi' => Transaksi::generateKodeTransaksi(),
            'tanggal' => now()->toDateString(),
            'waktu' => now()->toTimeString(),
            'total_harga' => $request->total_harga,
            'jenis' => 'pengeluaran',
            'keterangan' => $request->keterangan,
        ]);

        // Update saldo
        Saldo::updateSaldo($request->total_harga, 'pengeluaran');

        return redirect()->route('transaksi.index')->with('success', 'Pengeluaran berhasil dicatat.');
    }

    private function kurangiStokBahan(Menu $menu, $quantity): void
    {
        foreach ($menu->bahanBaku as $bahan) {
            $stokBarang = StokBarang::find($bahan->id);
            $jumlahDikurangi = $bahan->pivot->jumlah * $quantity;

            if ($stokBarang->stok >= $jumlahDikurangi) {
                $stokBarang->stok -= $jumlahDikurangi;
                $stokBarang->save();
            } else {
                // Handle stok tidak cukup (bisa throw exception atau log warning)
                \Log::warning("Stok {$stokBarang->nama_barang} tidak cukup");
            }
        }
    }
}
