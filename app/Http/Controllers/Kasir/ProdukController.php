<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::with('kategori')->paginate(20);
        return view('kasir.products.index', compact('produks'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');

        $produks = Produk::with('kategori')
            ->where('nama_produk', 'like', "%{$query}%")
            ->orWhere('kode_produk', 'like', "%{$query}%")
            ->orWhereHas('kategori', function ($q) use ($query) {
                $q->where('nama_kategori', 'like', "%{$query}%");
            })
            ->get();

        return response()->json($produks);
    }
}
