@extends('layout.app')

@section('title', 'Edit Transaksi')
@section('page-title', 'Edit Transaksi')

@section('content')
<div class="p-6">
    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-sm text-gray-600 mb-6">
        <a href="{{ route('admin.report.transaksi') }}" class="text-blue-600 hover:text-blue-700 font-medium">Laporan Transaksi</a>
        <span class="text-gray-400">/</span>
        <a href="{{ route('admin.report.transaksi.show', $transaksi) }}" class="text-blue-600 hover:text-blue-700 font-medium">Detail #{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</a>
        <span class="text-gray-400">/</span>
        <span class="text-gray-900 font-medium">Edit</span>
    </div>

    <form action="{{ route('admin.report.transaksi.update', $transaksi) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Form -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Header Card -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                    <div class="bg-gray-100 px-6 py-4 border-b">
                        <h3 class="font-semibold text-gray-900">Informasi Transaksi</h3>
                    </div>

                    <div class="p-6 space-y-6">

                        <!-- Tanggal Transaksi -->
                        <div>
                            <label class="block text-sm font-bold text-gray-900 mb-2">
                                Tanggal Transaksi
                            </label>
                            <input type="datetime-local" name="tanggal_transaksi" 
                                value="{{ $transaksi->tanggal_transaksi->format('Y-m-d\TH:i') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('tanggal_transaksi')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Pelanggan -->
                        <div>
                            <label class="block text-sm font-bold text-gray-900 mb-2">
                                Pelanggan
                            </label>
                            <select name="member_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">-- Pembeli Umum --</option>
                                @foreach ($members as $member)
                                    <option value="{{ $member->id }}" @selected($transaksi->member_id == $member->id)>
                                        {{ $member->nama_member }} ({{ $member->nomor_member }})
                                    </option>
                                @endforeach
                            </select>
                            @error('member_id')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Diskon -->
                        <div>
                            <label class="block text-sm font-bold text-gray-900 mb-2">
                                Diskon
                            </label>
                            <select name="diskon_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">-- Tidak Ada Diskon --</option>
                                @foreach ($diskons as $diskon)
                                    <option value="{{ $diskon->id }}" @selected($transaksi->diskon_id == $diskon->id)>
                                        {{ $diskon->nama_diskon }} ({{ $diskon->persentase_diskon }}%)
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-gray-600 text-xs mt-1">Diskon hanya berlaku untuk member</p>
                            @error('diskon_id')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Uang Diterima -->
                        <div>
                            <label class="block text-sm font-bold text-gray-900 mb-2">
                                Uang Diterima
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-3 text-gray-600">Rp</span>
                                <input type="number" name="jumlah_uang" value="{{ $transaksi->jumlah_uang }}"
                                    class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    step="100" required>
                            </div>
                            @error('jumlah_uang')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Items Card -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                    <div class="bg-gray-100 px-6 py-4 border-b">
                        <h3 class="font-semibold text-gray-900">Detail Pembelian ({{ $transaksi->detailTransaksis->count() }} item)</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 border-b">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Produk</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-700">Qty</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-700">Harga Satuan</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-700">Subtotal</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y" id="items-container">
                                @foreach ($transaksi->detailTransaksis as $index => $detail)
                                    <tr class="hover:bg-gray-50" data-item-id="{{ $detail->id }}">
                                        <td class="px-4 py-3">
                                            <p class="font-semibold text-gray-900">{{ $detail->produk->nama_produk }}</p>
                                            <p class="text-gray-600 text-xs">{{ $detail->produk->kode_produk }}</p>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <input type="hidden" name="detail_id[{{ $index }}]" value="{{ $detail->id }}">
                                            <input type="number" name="jumlah[{{ $index }}]" value="{{ $detail->jumlah }}"
                                                class="w-16 px-2 py-1 border border-gray-300 rounded text-center focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                min="1">
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 text-right font-bold subtotal">
                                            Rp{{ number_format($detail->harga_total, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <button type="button" class="px-3 py-1 bg-red-500 text-white rounded text-xs hover:bg-red-600 transition delete-item" data-item-id="{{ $detail->id }}">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.report.transaksi.show', $transaksi) }}" class="flex-1 px-6 py-3 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition font-semibold text-center">
                        Batal
                    </a>
                </div>
            </div>

            <!-- Sidebar Summary -->
            <div class="space-y-6">
                <!-- Summary Card -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 sticky top-6">
                    <div class="bg-gray-100 px-6 py-4 border-b">
                        <h3 class="font-semibold text-gray-900">Ringkasan</h3>
                    </div>

                    <div class="p-6 space-y-4 text-sm">
                        <div class="flex justify-between pb-3 border-b">
                            <span class="text-gray-600">Total Harga:</span>
                            <span class="font-semibold" id="total-harga">Rp{{ number_format($transaksi->total_harga ?? 0, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex justify-between pb-3 border-b text-red-600">
                            <span>Diskon:</span>
                            <span class="font-bold" id="total-diskon">Rp0</span>
                        </div>
                        
                        <div class="flex justify-between text-base font-bold bg-purple-100 p-4 rounded border border-purple-200">
                            <span>Total Bayar:</span>
                            <span class="text-purple-600" id="total-bayar">Rp0</span>
                        </div>
                        
                        <div class="flex justify-between pb-3 border-b">
                            <span class="text-gray-600">Uang Diterima:</span>
                            <span class="font-semibold" id="uang-diterima">Rp{{ number_format($transaksi->jumlah_uang ?? 0, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex justify-between text-base font-bold bg-green-100 p-4 rounded border border-green-200">
                            <span>Kembalian:</span>
                            <span class="text-green-600" id="kembalian">Rp0</span>
                        </div>
                    </div>
                </div>

                <!-- Status Card -->
                <div class="bg-blue-50 rounded-2xl border border-blue-200 p-6">
                    <p class="text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Status</p>
                    <p class="text-sm text-blue-700 bg-blue-100 px-3 py-2 rounded font-semibold text-center">
                        Dalam Penyuntingan
                    </p>
                    <p class="text-xs text-gray-600 mt-3 text-center">
                        Transaksi dapat diubah kapan saja
                    </p>
                </div>
            </div>
        </div>

        <!-- Hidden field untuk tracking deleted items -->
        <input type="hidden" name="deleted_items" id="deleted_items" value="">
    </form>

    <script>
        const memberIdInput = document.querySelector('select[name="member_id"]');
        const diskonIdInput = document.querySelector('select[name="diskon_id"]');
        const jumlahUangInput = document.querySelector('input[name="jumlah_uang"]');
        const itemsContainer = document.getElementById('items-container');
        const deletedItemsInput = document.getElementById('deleted_items');
        let deletedItems = [];

        // Get diskon percentage
        function getDiskonPercentage() {
            const selectedOption = diskonIdInput.options[diskonIdInput.selectedIndex];
            const text = selectedOption.text;
            const match = text.match(/(\d+)%/);
            return match ? parseInt(match[1]) : 0;
        }

        // Calculate totals
        function calculateTotals() {
            let totalHarga = 0;
            const rows = itemsContainer.querySelectorAll('tr');
            
            rows.forEach(row => {
                const jumlahInput = row.querySelector('input[name^="jumlah"]');
                if (jumlahInput) {
                    const jumlah = parseInt(jumlahInput.value) || 0;
                    const hargaSatuan = parseInt(row.querySelector('td:nth-child(4)').textContent.replace(/\D/g, '') || 0);
                    const subtotal = jumlah * hargaSatuan;
                    row.querySelector('.subtotal').textContent = 'Rp' + subtotal.toLocaleString('id-ID');
                    totalHarga += subtotal;
                }
            });

            const diskonPercentage = getDiskonPercentage();
            const totalDiskon = Math.floor(totalHarga * diskonPercentage / 100);
            const totalBayar = totalHarga - totalDiskon;
            const jumlahUang = parseInt(jumlahUangInput.value) || 0;
            const kembalian = jumlahUang - totalBayar;

            document.getElementById('total-harga').textContent = 'Rp' + totalHarga.toLocaleString('id-ID');
            document.getElementById('total-diskon').textContent = 'Rp' + totalDiskon.toLocaleString('id-ID');
            document.getElementById('total-bayar').textContent = 'Rp' + totalBayar.toLocaleString('id-ID');
            document.getElementById('kembalian').textContent = 'Rp' + kembalian.toLocaleString('id-ID');
        }

        // Delete item
        document.querySelectorAll('.delete-item').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const itemId = this.dataset.itemId;
                const row = this.closest('tr');
                
                deletedItems.push(itemId);
                deletedItemsInput.value = deletedItems.join(',');
                row.remove();
                calculateTotals();
            });
        });

        // Event listeners
        document.querySelectorAll('input[name^="jumlah"]').forEach(input => {
            input.addEventListener('change', calculateTotals);
        });

        memberIdInput.addEventListener('change', calculateTotals);
        diskonIdInput.addEventListener('change', calculateTotals);
        jumlahUangInput.addEventListener('change', calculateTotals);

        // Initial calculation
        calculateTotals();
    </script>
</div>
@endsection