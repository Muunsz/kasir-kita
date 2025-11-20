@extends('layout.app')

@section('title', 'Laporan Stok')
@section('page-title', 'Laporan Stok')

@section('content')
<div class="p-6 space-y-6">


    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <p class="text-gray-600 text-sm">Total Produk</p>
            <p class="text-3xl font-bold text-blue-600 mt-2">{{ $totalProduk }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <p class="text-gray-600 text-sm">Total Stok</p>
            <p class="text-3xl font-bold text-purple-600 mt-2">{{ $totalStok }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
            <p class="text-gray-600 text-sm">Stok Habis</p>
            <p class="text-3xl font-bold text-red-600 mt-2">{{ $produks->where('stok', 0)->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-orange-500">
            <p class="text-gray-600 text-sm">Stok Kritis (&lt; 10)</p>
            <p class="text-3xl font-bold text-orange-600 mt-2">{{ $produkKritisStok }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 overflow-x-auto">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Detail Stok Produk</h3>
        <a href="{{ route('admin.report.stok.pdf') }}" class="inline-block px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition mb-3" target="_blank">Export PDF</a>
        <table class="w-full text-sm">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-4 py-2 text-left">Kode Produk</th>
                    <th class="px-4 py-2 text-left">Nama Produk</th>
                    <th class="px-4 py-2 text-left">Kategori</th>
                    <th class="px-4 py-2 text-center">Stok</th>
                    <th class="px-4 py-2 text-right">Harga Beli</th>
                    <th class="px-4 py-2 text-right">Harga Jual</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produks as $produk)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2 font-mono">{{ $produk->kode_produk }}</td>
                        <td class="px-4 py-2">{{ $produk->nama_produk }}</td>
                        <td class="px-4 py-2">{{ $produk->kategori->nama_kategori }}</td>
                        <td class="px-4 py-2 text-center">
                            <span class="px-2 py-1 rounded text-xs @if($produk->stok < 10) bg-red-100 text-red-800 @else bg-green-100 text-green-800 @endif">
                                {{ $produk->stok }}
                            </span>
                        </td>
                        <td class="px-4 py-2 text-right">Rp{{ number_format($produk->harga_beli, 0, ',', '.') }}</td>
                        <td class="px-4 py-2 text-right">Rp{{ number_format($produk->harga_jual, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-2 text-center text-gray-500">Belum ada data produk</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $produks->appends(request()->query())->links() }}
    </div>
</div>
@endsection
