@extends('layout.app')

@section('title', 'Tambah Diskon')
@section('page-title', 'Tambah Diskon Baru')

@section('content')
<div class="p-6 max-w-2xl">
    <form action="{{ route('admin.diskons.store') }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-4">
        @csrf

        <div>
            <label for="nama_diskon" class="block text-sm font-medium text-gray-700">Nama Diskon</label>
            <input type="text" id="nama_diskon" name="nama_diskon" required class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Misal: Diskon Tahun Baru">
        </div>

        <div>
            <label for="persentase_diskon" class="block text-sm font-medium text-gray-700">Persentase Diskon (%)</label>
            <input type="number" id="persentase_diskon" name="persentase_diskon" required class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" min="0" max="100" step="0.01" placeholder="10">
        </div>

        <div>
            <label for="minimum_belanja" class="block text-sm font-medium text-gray-700">Minimum Belanja (Rp)</label>
            <input type="number" id="minimum_belanja" name="minimum_belanja" required class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" min="0" step="0.01" placeholder="50000">
        </div>

        <div>
            <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
            <input type="date" id="tanggal_mulai" name="tanggal_mulai" required class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
            <label for="tanggal_berakhir" class="block text-sm font-medium text-gray-700">Tanggal Berakhir</label>
            <input type="date" id="tanggal_berakhir" name="tanggal_berakhir" required class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <div class="flex gap-2 pt-4">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Simpan
            </button>
            <a href="{{ route('admin.diskons.index') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
