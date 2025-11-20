@extends('layout.app')

@section('title', 'Manajemen Produk')
@section('page-title', 'Manajemen Produk')

@section('content')
<div class="p-6 space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Produk</h2>
            <p class="text-gray-600 text-sm mt-1">Kelola katalog produk dan inventori</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.produks.addStockForm') }}" class="px-6 py-3 bg-gradient-to-r from-yellow-600 to-amber-600 text-white rounded-xl hover:from-yellow-700 hover:to-amber-700 transition-all shadow-md hover:shadow-lg font-medium flex items-center gap-2 transform hover:scale-105 duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                Tambah Stok
            </a>
            <a href="{{ route('admin.produks.create') }}" class="px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-xl hover:from-green-700 hover:to-emerald-700 transition-all shadow-md hover:shadow-lg font-medium flex items-center gap-2 transform hover:scale-105 duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                Tambah Produk
            </a>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-green-50 to-emerald-50 border-b-2 border-green-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-800">Kode</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-800">Produk</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-800">Kategori</th>
                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-800">Stok</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-gray-800">Harga Jual</th>
                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-800">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($produks as $produk)
                        <tr class="hover:bg-green-50 transition-colors duration-150">
                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 bg-gray-100 text-gray-700 rounded-lg font-mono text-sm font-semibold">{{ $produk->kode_produk }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-gray-900">{{ $produk->nama_produk }}</p>
                                <p class="text-xs text-gray-500">ID: {{ $produk->id }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold">{{ $produk->kategori->nama_kategori }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-lg text-sm font-bold @if($produk->stok < 10) bg-red-100 text-red-700 @elseif($produk->stok < 50) bg-yellow-100 text-yellow-700 @else bg-green-100 text-green-700 @endif">
                                    {{ $produk->stok }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <p class="font-bold text-gray-900">Rp{{ number_format($produk->harga_jual, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.produks.edit', $produk) }}" class="px-4 py-2 rounded-lg bg-yellow-100 text-yellow-700 hover:bg-yellow-200 transition text-sm font-semibold transform hover:scale-105 duration-150">
                                        Edit
                                    </a>
                                    @if ($produk->canDelete())
                                        <form action="{{ route('admin.produks.destroy', $produk) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-4 py-2 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition text-sm font-semibold transform hover:scale-105 duration-150">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center space-y-3">
                                    <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                                    <p class="text-gray-500 font-bold text-lg">Belum ada produk</p>
                                    <p class="text-gray-400 text-sm">Mulai dengan membuat produk baru</p>
                                </div>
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
