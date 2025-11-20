@extends('layout.app')

@section('title', 'Buat Transaksi')
@section('page-title', 'Buat Transaksi Baru')

@section('content')
<div class="p-6 bg-linear-to-br from-slate-50 to-slate-100 min-h-screen" x-data="transactionForm()">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Buat Transaksi Baru</h1>
            <p class="text-gray-600 text-lg">Kelola keranjang belanja dan proses pembayaran dengan mudah</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kolom Kiri: Pencarian Produk & Keranjang -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Pencarian Produk Card -->
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow border border-gray-200 overflow-hidden">
                    <div class="bg-linear-to-r from-blue-600 to-blue-700 px-6 py-6 border-b border-blue-200">
                        <div class="flex items-center gap-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <h3 class="text-xl font-bold text-white">Cari Produk</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="relative mb-6">
                            <input 
                                type="text" 
                                @keyup="searchProducts" 
                                x-model="searchQuery" 
                                placeholder="Ketik nama produk, kode, atau kategori..." 
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white text-gray-800 placeholder-gray-500 transition font-medium">
                        </div>

                        <!-- Daftar Produk Grid -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 max-h-96 overflow-y-auto">
                            <template x-for="produk in filteredProducts" :key="produk.id">
                                <div @click="addToCart(produk)" class="cursor-pointer p-4 border-2 border-gray-200 rounded-xl hover:border-blue-500 hover:bg-blue-50 transition-all group transform hover:scale-105 duration-200 shadow-sm hover:shadow-md">
                                    <div class="flex justify-between items-start mb-3">
                                        <p class="font-semibold text-gray-800 text-sm group-hover:text-blue-600 line-clamp-2" x-text="produk.nama_produk"></p>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <p class="text-sm font-bold text-blue-600" x-text="'Rp' + formatCurrency(produk.harga_jual)"></p>
                                        <span class="text-xs bg-linear-to-r from-green-100 to-green-200 text-green-700 px-2.5 py-1 rounded-lg font-bold" x-text="produk.stok + ' stok'"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div x-show="filteredProducts.length === 0" class="text-center py-12 text-gray-500">
                            <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                            <p class="text-sm font-semibold">Produk tidak ditemukan</p>
                        </div>
                    </div>
                </div>

                <!-- Keranjang Belanja Card -->
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow border border-gray-200 overflow-hidden">
                    <div class="bg-linear-to-r from-green-600 to-green-700 px-6 py-6 border-b border-green-200 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            <h3 class="text-xl font-bold text-white">Keranjang Belanja</h3>
                            <span class="text-sm bg-white text-green-600 px-4 py-1.5 rounded-full font-bold shadow-sm" x-text="cartItems.length + ' item'"></span>
                        </div>
                        <button x-show="cartItems.length > 0" @click="clearCart" type="button" class="text-sm px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition font-bold shadow-md hover:shadow-lg">
                            Kosongkan
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3 max-h-80 overflow-y-auto">
                            <template x-for="(item, index) in cartItems" :key="index">
                                <div class="flex justify-between items-center p-4 bg-linear-to-r from-green-50 to-emerald-50 border-2 border-green-200 rounded-xl hover:shadow-md transition group">
                                    <div class="flex-1 min-w-0">
                                        <p class="font-bold text-gray-900 mb-2" x-text="item.nama_produk"></p>
                                        <div class="flex items-center gap-2">
                                            <button @click="updateQuantity(index, -1)" type="button" class="px-3 py-1.5 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition font-bold text-sm">−</button>
                                            <span class="px-4 py-1.5 bg-white border-2 border-gray-300 rounded-lg text-sm font-bold text-center min-w-12" x-text="item.jumlah"></span>
                                            <button @click="updateQuantity(index, 1)" type="button" class="px-3 py-1.5 bg-green-100 text-green-600 rounded-lg hover:bg-green-200 transition font-bold text-sm">+</button>
                                            <span class="text-xs text-gray-600 ml-2 font-medium" x-text="'@ Rp' + formatCurrency(item.harga_jual)"></span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 ml-4">
                                        <div class="text-right">
                                            <p class="text-sm font-bold text-green-600" x-text="'Rp' + formatCurrency(item.harga_jual * item.jumlah)"></p>
                                        </div>
                                        <button @click="removeFromCart(index)" type="button" class="text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg p-2 transition transform hover:scale-110 duration-150">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div x-show="cartItems.length === 0" class="text-center py-12 text-gray-500">
                            <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            <p class="font-bold text-gray-700">Keranjang kosong</p>
                            <p class="text-xs mt-2 text-gray-500">Mulai dengan menambahkan produk dari daftar di atas</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Ringkasan & Form Pembayaran -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden sticky top-6">
                    <div class="bg-linear-to-r from-purple-600 to-pink-600 px-6 py-6 border-b border-purple-200">
                        <div class="flex items-center gap-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="text-xl font-bold text-white">Ringkasan Pembayaran</h3>
                        </div>
                    </div>

                    <form action="{{ route('kasir.transaksi.store') }}" method="POST" @submit="submitForm" class="p-6 space-y-5">
                        @csrf

                        <!-- Ringkasan Harga -->
                        <div class="bg-linear-to-br from-gray-50 to-gray-100 p-5 rounded-xl space-y-4 border-2 border-gray-200">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-700 text-sm font-bold">Subtotal:</span>
                                <span class="font-bold text-gray-900 text-lg" x-text="'Rp' + formatCurrency(subtotal)"></span>
                            </div>
                            <div x-show="discount > 0" class="flex justify-between items-center pt-2 border-t-2 border-gray-300">
                                <span class="text-gray-700 text-sm font-bold">Diskon:</span>
                                <span class="font-bold text-red-600 text-lg" x-text="'- Rp' + formatCurrency(discount)"></span>
                            </div>
                            <div class="flex justify-between items-center pt-3 border-t-2 border-gray-400 bg-linear-to-r from-purple-50 to-pink-50 p-3 -mx-5 px-5 rounded-lg">
                                <span class="font-bold text-gray-900 text-lg">Total:</span>
                                <span class="text-2xl font-bold text-purple-600" x-text="'Rp' + formatCurrency(total)"></span>
                            </div>
                        </div>

                        <!-- Form Fields -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Tanggal Transaksi</label>
                                <input type="datetime-local" name="tanggal_transaksi" x-model="tanggalTransaksi" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none text-sm text-gray-700 bg-white transition font-medium">
                            </div>

                            <!-- Enhanced member selection with better UX and search capability -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Member <span class="text-gray-500 font-normal text-xs">(Opsional)</span></label>
                                <div class="relative">
                                    <input 
                                        type="text" 
                                        x-model="memberSearch" 
                                        @input="filterMembers()"
                                        @focus="showMemberDropdown = true"
                                        @blur="setTimeout(() => showMemberDropdown = false, 200)"
                                        placeholder="Cari atau pilih member..." 
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none text-sm text-gray-700 bg-white transition font-medium">
                                    
                                    <!-- Hidden select for form submission -->
                                    <select name="member_id" x-model="memberId" class="hidden">
                                        <option value="">Pilih Member</option>
                                        @foreach ($members as $member)
                                            <option value="{{ $member->id }}" data-name="{{ $member->nama_member }}">{{ $member->nama_member }}</option>
                                        @endforeach
                                    </select>

                                    <!-- Member dropdown with search results -->
                                    <div x-show="showMemberDropdown" class="absolute top-full left-0 right-0 mt-2 bg-white border-2 border-purple-300 rounded-xl shadow-lg z-10 max-h-64 overflow-y-auto">
                                        <div x-show="filteredMembers.length === 0" class="p-4 text-center text-gray-500 text-sm">
                                            <p x-show="memberSearch === ''" class="font-medium">Ketik untuk mencari member</p>
                                            <p x-show="memberSearch !== ''" class="font-medium">Member tidak ditemukan</p>
                                        </div>
                                        <template x-for="member in filteredMembers" :key="member.id">
                                            <button 
                                                type="button"
                                                @click="selectMember(member)"
                                                class="w-full text-left px-4 py-3 hover:bg-purple-100 transition border-b border-gray-100 last:border-0 font-medium text-gray-800">
                                                <div class="font-bold text-gray-900" x-text="member.nama_member"></div>
                                                <div class="text-xs text-gray-500 mt-1" x-text="'No: ' + member.nomor_member"></div>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Diskon <span class="text-gray-500 font-normal text-xs">(Opsional)</span></label>
                                <div class="relative">
                                    <input
                                        type="text"
                                        x-model="diskonSearch"
                                        @input="filterDiskons()"
                                        @focus="showDiskonDropdown = true"
                                        @blur="setTimeout(() => showDiskonDropdown = false, 200)"
                                        :disabled="!memberId"
                                        placeholder="Cari atau pilih diskon..."
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none text-sm text-gray-700 bg-white transition font-medium"
                                        :class="{'opacity-50 cursor-not-allowed bg-gray-100': !memberId}"
                                    >
                                    <!-- Hidden select for form submission -->
                                    <select name="diskon_id" x-model="diskonId" class="hidden">
                                        <option value="">Tidak Ada Diskon</option>
                                        <template x-for="diskon in filteredDiskons" :key="diskon.id">
                                            <option :value="diskon.id" x-text="diskon.nama_diskon"></option>
                                        </template>
                                    </select>
                                    <!-- Diskon dropdown with search results -->
                                    <div x-show="showDiskonDropdown && memberId" class="absolute top-full left-0 right-0 mt-2 bg-white border-2 border-purple-300 rounded-xl shadow-lg z-10 max-h-64 overflow-y-auto">
                                        <div x-show="filteredDiskons.length === 0" class="p-4 text-center text-gray-500 text-sm">
                                            <p x-show="diskonSearch === ''" class="font-medium">Ketik untuk mencari diskon</p>
                                            <p x-show="diskonSearch !== ''" class="font-medium">Diskon tidak ditemukan</p>
                                        </div>
                                        <template x-for="diskon in filteredDiskons" :key="diskon.id">
                                            <button
                                                type="button"
                                                @click="if(!(subtotal < diskon.minimum_belanja || new Date(diskon.tanggal_berakhir + 'T23:59:59') < new Date())) selectDiskon(diskon)"
                                                class="w-full text-left px-4 py-3 transition border-b border-gray-100 last:border-0 font-medium"
                                                :class="(subtotal < diskon.minimum_belanja || new Date(diskon.tanggal_berakhir + 'T23:59:59') < new Date()) ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'text-gray-800 hover:bg-purple-100 cursor-pointer'"
                                                :disabled="subtotal < diskon.minimum_belanja || new Date(diskon.tanggal_berakhir + 'T23:59:59') < new Date()"
                                            >
                                                <div class="font-bold text-gray-900 flex items-center gap-2">
                                                    <span x-text="diskon.nama_diskon"></span>
                                                    <span class="text-xs bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full font-bold ml-2" x-text="diskon.persentase_diskon + '%'"/>
                                                </div>
                                                <div class="text-xs text-gray-500 mt-1 flex gap-2">
                                                    <span>Min: Rp<span x-text="formatCurrency(diskon.minimum_belanja)"></span></span>
                                                    <span>Exp: <span x-text="(new Date(diskon.tanggal_berakhir)).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' })"></span></span>
                                                    <template x-if="new Date(diskon.tanggal_berakhir + 'T23:59:59') < new Date()">
                                                        <span class="text-red-500 font-bold ml-2">[Kedaluwarsa]</span>
                                                    </template>
                                                </div>
                                                <template x-if="subtotal < diskon.minimum_belanja">
                                                    <div class="text-xs text-red-500 mt-1">Belum mencapai minimum belanja</div>
                                                </template>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Jumlah Uang</label>
                                <input type="number" name="jumlah_uang" x-model="jumlahUang" @change="updateChange" step="1000" min="0" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none text-sm text-gray-700 bg-white transition font-medium">
                            </div>

                            <!-- Kembalian -->
                            <div class="bg-linear-to-br from-green-50 to-emerald-50 p-5 rounded-xl border-2 border-green-300 shadow-sm">
                                <p class="text-xs text-gray-600 font-bold mb-2">KEMBALIAN:</p>
                                <p class="text-4xl font-bold text-green-600" x-text="'Rp' + formatCurrency(kembalian)"></p>
                                <p x-show="kembalian < 0" class="text-xs text-red-600 mt-3 font-bold flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    Jumlah uang kurang!
                                </p>
                            </div>

                            <!-- Hidden inputs untuk items -->
                            <template x-for="(item, index) in cartItems" :key="index">
                                <input type="hidden" :name="'items[' + index + '][produk_id]'" :value="item.id">
                                <input type="hidden" :name="'items[' + index + '][jumlah]'" :value="item.jumlah">
                            </template>

                            <!-- Submit Button -->
                            <button type="submit" class="w-full py-4 bg-linear-to-r from-purple-600 to-pink-600 text-white font-bold rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all shadow-lg hover:shadow-xl transform hover:scale-105 duration-200 text-lg">
                                Proses Transaksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function transactionForm() {
        return {
            searchQuery: '',
            allProducts: JSON.parse('{!! json_encode($produks) !!}'),
            filteredProducts: JSON.parse('{!! json_encode($produks) !!}'),
            cartItems: [],
            subtotal: 0,
            discount: 0,
            total: 0,
            jumlahUang: 0,
            kembalian: 0,
            memberId: '',
            diskonId: '',
            tanggalTransaksi: new Date().toISOString().slice(0, 16),
            allMembers: JSON.parse('{!! json_encode($members) !!}'),
            filteredMembers: JSON.parse('{!! json_encode($members) !!}'),
            allDiskons: JSON.parse('{!! json_encode($diskons) !!}'),
            filteredDiskons: JSON.parse('{!! json_encode($diskons) !!}'),
            diskonSearch: '',
            showDiskonDropdown: false,
                        filterDiskons() {
                            const query = this.diskonSearch.toLowerCase();
                            this.filteredDiskons = this.allDiskons.filter(d =>
                                d.nama_diskon.toLowerCase().includes(query)
                                || (d.persentase_diskon + '').includes(query)
                            );
                        },
                        selectDiskon(diskon) {
                            this.diskonId = diskon.id;
                            this.diskonSearch = diskon.nama_diskon;
                            this.showDiskonDropdown = false;
                            this.updateDiscount();
                        },
            memberSearch: '',
            showMemberDropdown: false,

            searchProducts() {
                const query = this.searchQuery.toLowerCase();
                this.filteredProducts = this.allProducts.filter(p =>
                    p.nama_produk.toLowerCase().includes(query) ||
                    p.kode_produk.toLowerCase().includes(query) ||
                    (p.kategori && p.kategori.nama_kategori.toLowerCase().includes(query))
                );
            },

            filterMembers() {
                const query = this.memberSearch.toLowerCase();
                this.filteredMembers = this.allMembers.filter(m =>
                    m.nama_member.toLowerCase().includes(query) ||
                    m.nomor_member.toLowerCase().includes(query)
                );
            },

            selectMember(member) {
                this.memberId = member.id;
                this.memberSearch = member.nama_member;
                this.showMemberDropdown = false;
                this.updateDiscount();
            },

            addToCart(produk) {
                const exists = this.cartItems.find(item => item.id === produk.id);
                if (exists) {
                    exists.jumlah++;
                } else {
                    this.cartItems.push({...produk, jumlah: 1});
                }
                this.updateTotals();
            },

            removeFromCart(index) {
                this.cartItems.splice(index, 1);
                this.updateTotals();
            },

            updateQuantity(index, change) {
                const newQuantity = this.cartItems[index].jumlah + change;
                if (newQuantity > 0) {
                    this.cartItems[index].jumlah = newQuantity;
                    this.updateTotals();
                }
            },

            clearCart() {
                if (confirm('Yakin ingin mengosongkan keranjang?')) {
                    this.cartItems = [];
                    this.diskonId = '';
                    this.discount = 0;
                    this.updateTotals();
                }
            },

            updateTotals() {
                this.subtotal = this.cartItems.reduce((sum, item) => sum + (item.harga_jual * item.jumlah), 0);
                this.updateDiscount();
                this.updateChange();
            },

            updateDiscount() {
                if (this.diskonId) {
                    const diskons = JSON.parse('{!! json_encode($diskons) !!}');
                    const diskon = diskons.find(d => d.id == this.diskonId);
                    if (diskon) {
                        this.discount = (this.subtotal * diskon.persentase_diskon) / 100;
                    }
                } else {
                    this.discount = 0;
                }
                this.total = this.subtotal - this.discount;
            },

            updateChange() {
                this.kembalian = this.jumlahUang - this.total;
            },

            formatCurrency(value) {
                return new Intl.NumberFormat('id-ID').format(value || 0);
            },

            submitForm(e) {
                if (this.cartItems.length === 0) {
                    e.preventDefault();
                    alert('Keranjang belanja kosong!');
                    return false;
                }
                if (this.jumlahUang < this.total) {
                    e.preventDefault();
                    alert('Jumlah uang tidak cukup!');
                    return false;
                }

                // Pastikan input hidden untuk setiap item benar-benar ada di form
                // Hapus input hasil sebelumnya jika ada
                const form = e.target;
                form.querySelectorAll('.generated-item-input').forEach(n => n.remove());

                this.cartItems.forEach((item, index) => {
                    const inpProduk = document.createElement('input');
                    inpProduk.type = 'hidden';
                    inpProduk.name = `items[${index}][produk_id]`;
                    inpProduk.value = item.id;
                    inpProduk.className = 'generated-item-input';
                    form.appendChild(inpProduk);

                    const inpJumlah = document.createElement('input');
                    inpJumlah.type = 'hidden';
                    inpJumlah.name = `items[${index}][jumlah]`;
                    inpJumlah.value = item.jumlah;
                    inpJumlah.className = 'generated-item-input';
                    form.appendChild(inpJumlah);
                });

                // Biarkan form submit berjalan
                return true;
            }
        }
    }
</script>
@endsection
