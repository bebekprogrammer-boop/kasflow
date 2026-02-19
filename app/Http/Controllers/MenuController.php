<?php
namespace App\Http\Controllers;
use App\Models\Menu;
use App\Models\StokBarang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        $menus = Menu::with('bahanBaku')->latest()->paginate(10);
        return view('menu.index', compact('menus'));
    }

    public function create(): View
    {
        $bahanBaku = StokBarang::where('stok', '>', 0)->get();
        $kategori = ['Makanan', 'Minuman', 'Snack', 'Lainnya'];
        return view('menu.create', compact('bahanBaku', 'kategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|string',
            'deskripsi' => 'nullable|string',
            'bahan_baku' => 'required|array|min:1',
            'bahan_baku.*.id' => 'required|exists:stok_barangs,id',
            'bahan_baku.*.jumlah' => 'required|numeric|min:0.1',
        ]);

        // Buat menu baru
        $menu = Menu::create([
            'nama_menu' => $request->nama_menu,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'tersedia' => true,
        ]);

        // Attach bahan baku ke menu
        foreach ($request->bahan_baku as $bahan) {
            $stokBarang = StokBarang::find($bahan['id']);
            $menu->bahanBaku()->attach($bahan['id'], [
                'jumlah' => $bahan['jumlah'],
                'satuan' => $stokBarang->satuan
            ]);
        }

        return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function show(Menu $menu): View
    {
        $menu->load('bahanBaku');
        return view('menu.show', compact('menu'));
    }

    public function edit(Menu $menu): View
    {
        $menu->load('bahanBaku');
        $bahanBaku = StokBarang::where('stok', '>', 0)->get();
        $kategori = ['Makanan', 'Minuman', 'Snack', 'Lainnya'];
        return view('menu.edit', compact('menu', 'bahanBaku', 'kategori'));
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|string',
            'deskripsi' => 'nullable|string',
            'bahan_baku' => 'required|array|min:1',
            'bahan_baku.*.id' => 'required|exists:stok_barangs,id',
            'bahan_baku.*.jumlah' => 'required|numeric|min:0.1',
        ]);

        // Update menu
        $menu->update([
            'nama_menu' => $request->nama_menu,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        // Sync bahan baku
        $syncData = [];
        foreach ($request->bahan_baku as $bahan) {
            $stokBarang = StokBarang::find($bahan['id']);
            $syncData[$bahan['id']] = [
                'jumlah' => $bahan['jumlah'],
                'satuan' => $stokBarang->satuan
            ];
        }
        $menu->bahanBaku()->sync($syncData);

        return redirect()->route('menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->bahanBaku()->detach();
        $menu->delete();
        return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus.');
    }

    public function toggleTersedia(Menu $menu): RedirectResponse
    {
        $menu->update(['tersedia' => !$menu->tersedia]);
        $status = $menu->tersedia ? 'tersedia' : 'tidak tersedia';
        return back()->with('success', "Menu {$menu->nama_menu} sekarang {$status}.");
    }
}
