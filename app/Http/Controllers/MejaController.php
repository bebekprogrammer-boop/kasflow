<?php
namespace App\Http\Controllers;
use App\Models\Meja;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MejaController extends Controller
{
    public function index(): View
    {
        $mejas = Meja::orderBy('nomor_meja')->get();
        $menus = Menu::with('bahanBaku')->where('tersedia', true)->get();
        return view('meja.index', compact('mejas', 'menus'));
    }

    public function create(): View
    {
        return view('meja.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nomor_meja' => 'required|string|unique:mejas,nomor_meja',
            'kapasitas' => 'required|integer|min:1',
        ]);

        Meja::create($request->all());
        return redirect()->route('meja.index')->with('success', 'Meja berhasil ditambahkan.');
    }

    public function tambahPesanan(Request $request, Meja $meja): JsonResponse
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $menu = Menu::find($request->menu_id);
        $meja->tambahPesanan($menu->id, $request->quantity, $menu->harga, $menu->nama_menu);

        return response()->json([
            'success' => true,
            'pesanan' => $meja->pesanan_aktif,
            'total' => $meja->total_sementara,
            'status' => $meja->status,
        ]);
    }

    public function hapusPesanan(Meja $meja, $index): JsonResponse
    {
        $meja->hapusPesanan($index);

        return response()->json([
            'success' => true,
            'pesanan' => $meja->pesanan_aktif,
            'total' => $meja->total_sementara,
            'status' => $meja->status,
        ]);
    }

    public function pindahMeja(Request $request, Meja $meja): JsonResponse
    {
        $request->validate([
            'meja_tujuan_id' => 'required|exists:mejas,id',
        ]);

        $success = $meja->pindahKeMeja($request->meja_tujuan_id);

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Pesanan berhasil dipindah' : 'Gagal memindah pesanan',
        ]);
    }

    public function prosesPembayaran(Meja $meja): JsonResponse
    {
        // Buat transaksi dari pesanan meja
        $transaksiController = new TransaksiController();

        // Format items untuk transaksi
        $items = [];
        foreach ($meja->pesanan_aktif as $pesanan) {
            $items[] = [
                'menu_id' => $pesanan['menu_id'],
                'quantity' => $pesanan['quantity'],
            ];
        }

        // Simpan transaksi
        $request = new Request([
            'items' => $items,
            'jenis' => 'pendapatan',
            'keterangan' => "Meja {$meja->nomor_meja}",
            'meja_id' => $meja->id,
        ]);

        $transaksiController->store($request);

        // Kosongkan meja
        $meja->kosongkanMeja();

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil diproses',
        ]);
    }

    public function destroy(Meja $meja): RedirectResponse
    {
        if ($meja->status == 'terpakai') {
            return redirect()->back()->with('error', 'Tidak bisa menghapus meja yang sedang digunakan');
        }

        $meja->delete();
        return redirect()->route('meja.index')->with('success', 'Meja berhasil dihapus.');
    }
}
