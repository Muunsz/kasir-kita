@extends('layout.app')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk Baru')

@section('content')
<div class="p-6 max-w-2xl">
    <form action="{{ route('admin.produks.store') }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-4">
        @csrf

        <div>
            <label for="kode_produk" class="block text-sm font-medium text-gray-700">Kode Produk</label>
            <input type="text" id="kode_produk" name="kode_produk" value="{{ 'PRD-' . str_pad((App\Models\Produk::count() + 1), 4, '0', STR_PAD_LEFT) }}" disabled class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-600 outline-none cursor-not-allowed">
            <p class="text-xs text-gray-500 mt-1">Kode produk otomatis terisi</p>
        </div>

        <div>
            <label for="nama_produk" class="block text-sm font-medium text-gray-700">Nama Produk</label>
            <input type="text" id="nama_produk" name="nama_produk" required class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <div>
            <label for="kategori_id" class="block text-sm font-medium text-gray-700">Kategori</label>
            <select id="kategori_id" name="kategori_id" required class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">Pilih Kategori</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="stok" class="block text-sm font-medium text-gray-700">Stok Awal</label>
            <input type="number" id="stok" name="stok" value="0" required class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" min="0">
        </div>

        <div>
            <label for="harga_beli" class="block text-sm font-medium text-gray-700">Harga Beli</label>
            <input type="number" id="harga_beli" name="harga_beli" required class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" min="0" step="0.01">
        </div>

        <div>
            <label for="harga_jual" class="block text-sm font-medium text-gray-700">Harga Jual</label>
            <input type="number" id="harga_jual" name="harga_jual" required class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" min="0" step="0.01">
        </div>

        <div class="flex gap-2 pt-4">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Simpan
            </button>
            <a href="{{ route('admin.produks.index') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
