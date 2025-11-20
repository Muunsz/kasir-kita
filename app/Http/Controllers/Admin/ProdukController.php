<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::with('kategori')->paginate(15);
        return view('admin.produks.index', compact('produks'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.produks.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string',
            'kategori_id' => 'required|exists:kategoris,id',
            'stok' => 'required|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0'
        ]);

        Produk::create($validated);
        return redirect()->route('admin.produks.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        $kategoris = Kategori::all();
        return view('admin.produks.edit', compact('produk', 'kategoris'));
    }

    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string',
            'kategori_id' => 'required|exists:kategoris,id',
            'stok' => 'required|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0'
        ]);

        $produk->update($validated);
        return redirect()->route('admin.produks.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        if (!$produk->canDelete()) {
            return redirect()->route('admin.produks.index')
                ->with('error', 'Produk tidak dapat dihapus karena telah terkait dengan transaksi.');
        }

        $produk->delete();
        return redirect()->route('admin.produks.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function addStockForm()
    {
        $produks = Produk::with('kategori')->get();
        return view('admin.produks.add-stock', compact('produks'));
    }

    public function addStock(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'stok_tambahan' => 'required|integer|min:1'
        ]);

        $produk->stok += $validated['stok_tambahan'];
        $produk->save();
        return redirect()->route('admin.produks.index')->with('success', "Stok produk '{$produk->nama_produk}' berhasil ditambahkan sebanyak {$validated['stok_tambahan']} unit.");
    }
}
