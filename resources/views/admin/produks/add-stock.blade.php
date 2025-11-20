@extends('layout.app')

@section('title', 'Tambah Stok Produk')
@section('page-title', 'Tambah Stok Produk')

@section('content')
<div class="p-6 max-w-2xl">
    <form action="" method="POST" class="bg-white rounded-lg shadow p-6 space-y-4" id="addStockForm">
        @csrf

        <div>
            <label for="produk_id" class="block text-sm font-medium text-gray-700">Pilih Produk</label>
            <select id="produk_id" name="produk_id" required class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">-- Pilih Produk --</option>
                @foreach ($produks as $produk)
                    <option value="{{ $produk->id }}" data-kode="{{ $produk->kode_produk }}" data-stok="{{ $produk->stok }}">
                        {{ $produk->kode_produk }} - {{ $produk->nama_produk }} (Stok: {{ $produk->stok }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="kode_produk" class="block text-sm font-medium text-gray-700">Kode Produk</label>
            <input type="text" id="kode_produk" disabled class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-600 outline-none cursor-not-allowed">
        </div>

        <div>
            <label for="stok_saat_ini" class="block text-sm font-medium text-gray-700">Stok Saat Ini</label>
            <input type="number" id="stok_saat_ini" disabled class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-600 outline-none cursor-not-allowed">
        </div>

        <div>
            <label for="stok_tambahan" class="block text-sm font-medium text-gray-700">Stok Tambahan</label>
            <input type="number" id="stok_tambahan" name="stok_tambahan" required class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" min="1" placeholder="Masukkan jumlah stok yang ingin ditambahkan">
        </div>

        <div class="flex gap-2 pt-4">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition" id="submitBtn" disabled>
                Tambah Stok
            </button>
            <a href="{{ route('admin.produks.index') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    const produkSelect = document.getElementById('produk_id');
    const kodeProdukInput = document.getElementById('kode_produk');
    const stokSaatIniInput = document.getElementById('stok_saat_ini');
    const submitBtn = document.getElementById('submitBtn');
    const addStockForm = document.getElementById('addStockForm');

    produkSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const kode = selectedOption.getAttribute('data-kode');
        const stok = selectedOption.getAttribute('data-stok');

        if (this.value) {
            kodeProdukInput.value = kode || '';
            stokSaatIniInput.value = stok || '0';
            submitBtn.disabled = false;
            addStockForm.action = `/admin/produks/${this.value}/add-stock`;
        } else {
            kodeProdukInput.value = '';
            stokSaatIniInput.value = '';
            submitBtn.disabled = true;
            addStockForm.action = '';
        }
    });
</script>
@endsection
