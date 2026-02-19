<?php
namespace App\Http\Controllers;

use App\Models\StokBarang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StokBarangController extends Controller
{
    public function index(): View
    {
        $stokBarangs = StokBarang::latest()->paginate(10);
        return view('stokbarang.index', compact('stokBarangs'));
    }

    public function create(): View
    {
        return view('stokbarang.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:255',
        ]);

        StokBarang::create($request->all());
        return redirect()->route('stokbarang.index')->with('success', 'Stok barang berhasil ditambahkan.');
    }

    public function edit($id): View
    {
        $stokBarang = StokBarang::findOrFail($id);
        return view('stokbarang.edit', compact('stokBarang'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:255',
        ]);

        $stokBarang = StokBarang::findOrFail($id);
        $stokBarang->update($request->all());
        return redirect()->route('stokbarang.index')->with('success', 'Stok barang berhasil diperbarui.');
    }

    public function destroy($id): RedirectResponse
    {
        try {
            $stokBarang = StokBarang::findOrFail($id);
            $namaBarang = $stokBarang->nama_barang;
            $stokBarang->delete();

            return redirect()->route('stokbarang.index')
                ->with('success', "Stok barang '{$namaBarang}' berhasil dihapus secara permanen.");

        } catch (\Exception $e) {
            return redirect()->route('stokbarang.index')
                ->with('error', 'Terjadi kesalahan saat menghapus stok barang.');
        }
    }
}
