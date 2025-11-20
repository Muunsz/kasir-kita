@extends('layout.app')

@section('title', 'Data Stok Produk')
@section('page-title', 'Data Stok Produk')

@section('content')
<div class="p-6 space-y-6">
    <!-- Header -->
    <div>
        <h2 class="text-3xl font-bold text-gray-900">Inventaris Produk</h2>
        <p class="text-gray-600 text-sm mt-1">Pantau stok dan ketersediaan produk secara real-time</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div class="bg-gradient-to-br from-green-50 to-emerald-100 rounded-2xl shadow-lg border border-green-200 p-6 hover:shadow-xl transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-semibold uppercase tracking-wider">Total Stok</p>
                    <p class="text-3xl font-bold text-green-700 mt-2">{{ $produks->sum('stok') }}</p>
                </div>
                <div class="w-14 h-14 bg-green-200 rounded-xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m0 0l8-4m0 0l8 4m0 0v10l-8 4-8-4V7"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-yellow-50 to-orange-100 rounded-2xl shadow-lg border border-yellow-200 p-6 hover:shadow-xl transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-semibold uppercase tracking-wider">Stok Terbatas</p>
                    <p class="text-3xl font-bold text-yellow-700 mt-2">{{ $produks->where('stok', '<', 10)->where('stok', '>', 0)->count() }}</p>
                </div>
                <div class="w-14 h-14 bg-yellow-200 rounded-xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-yellow-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 9v2m0 4v2m0 4v2M7.5 12a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0z"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-50 to-rose-100 rounded-2xl shadow-lg border border-red-200 p-6 hover:shadow-xl transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-semibold uppercase tracking-wider">Stok Habis</p>
                    <p class="text-3xl font-bold text-red-700 mt-2">{{ $produks->where('stok', 0)->count() }}</p>
                </div>
                <div class="w-14 h-14 bg-red-200 rounded-xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl shadow-lg border border-blue-200 p-6 hover:shadow-xl transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-semibold uppercase tracking-wider">Total Produk</p>
                    <p class="text-3xl font-bold text-blue-700 mt-2">{{ $produks->count() }}</p>
                </div>
                <div class="w-14 h-14 bg-blue-200 rounded-xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m0 0l8-4m0 0l8 4m0 0v10l-8 4-8-4V7"/></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4 border-b border-blue-400">
            <h3 class="text-lg font-bold text-white">Daftar Produk</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Kode</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Produk</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Kategori</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Harga Jual</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Stok</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($produks as $produk)
                        <tr class="hover:bg-blue-50 transition-colors">
                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 bg-gray-100 text-gray-700 rounded-lg font-mono text-sm font-semibold">{{ $produk->kode_produk }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-gray-900">{{ $produk->nama_produk }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">{{ $produk->kategori->nama_kategori ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <p class="font-bold text-gray-900">Rp{{ number_format($produk->harga_jual, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-lg text-sm font-bold @if($produk->stok > 10) bg-green-100 text-green-700 @elseif($produk->stok > 0) bg-yellow-100 text-yellow-700 @else bg-red-100 text-red-700 @endif">
                                    {{ $produk->stok }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($produk->stok > 10)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                        Tersedia
                                    </span>
                                @elseif($produk->stok > 0)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                        <span class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></span>
                                        Terbatas
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                        <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                                        Habis
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <svg class="w-16 h-16 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                                <p class="text-gray-500 font-medium text-lg">Belum ada produk</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($produks->hasPages())
        <div class="flex justify-center">
            {{ $produks->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
