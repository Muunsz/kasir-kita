<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Kita - Modern POS System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-b from-slate-50 to-white">
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
                    <img src="/favicon.ico" alt="Logo" class="w-6 h-6">
                </div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Kasir Kita</h1>
            </div>
            <div class="flex gap-4">
                <!-- Made login button functional -->
                <a href="{{ route('login') }}" class="px-6 py-2 rounded-lg bg-white border border-gray-300 text-gray-900 hover:bg-gray-50 font-medium transition">
                    Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <div class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                    <span class="w-2 h-2 bg-blue-600 rounded-full mr-2"></span>
                    Solusi Kasir Modern
                </div>
                <h2 class="text-5xl md:text-6xl font-bold text-gray-900 leading-tight">
                    Kelola Bisnis Anda dengan Mudah
                </h2>
                <p class="text-xl text-gray-600">
                    Kasir Kita adalah sistem point of sale modern yang dirancang untuk memudahkan pengelolaan toko, produk, dan transaksi Anda dengan interface yang intuitif.
                </p>
                <div class="flex gap-4 pt-4">
                    <!-- Made CTA buttons fully functional -->
                    <a href="{{ route('login') }}" class="px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:shadow-2xl font-semibold transition transform hover:scale-105">
                        Mulai Sekarang
                    </a>
                    <button onclick="document.getElementById('features').scrollIntoView({ behavior: 'smooth' })" class="px-8 py-4 border-2 border-gray-300 text-gray-900 rounded-lg hover:border-gray-400 font-semibold transition">
                        Pelajari Lebih Lanjut
                    </button>
                </div>
            </div>
            <div class="relative">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl opacity-10 blur-3xl"></div>
                <div class="relative bg-gradient-to-br from-blue-50 to-purple-50 rounded-2xl p-8 border border-blue-100">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <p class="font-semibold text-gray-900 text-sm">Transaksi Cepat</p>
                            <p class="text-xs text-gray-600 mt-1">Proses pembayaran instan</p>
                        </div>
                        <div class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <p class="font-semibold text-gray-900 text-sm">Laporan Real-time</p>
                            <p class="text-xs text-gray-600 mt-1">Data bisnis akurat</p>
                        </div>
                        <div class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <p class="font-semibold text-gray-900 text-sm">Diskon & Member</p>
                            <p class="text-xs text-gray-600 mt-1">Kelola loyalitas</p>
                        </div>
                        <div class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition">
                            <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                                </svg>
                            </div>
                            <p class="font-semibold text-gray-900 text-sm">Manajemen Lengkap</p>
                            <p class="text-xs text-gray-600 mt-1">Kontrol penuh bisnis</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="max-w-7xl mx-auto px-6 py-20 space-y-12">
        <div class="text-center space-y-4">
            <h3 class="text-4xl font-bold text-gray-900">Fitur Utama</h3>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Semua yang Anda butuhkan untuk menjalankan toko dengan efisien
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
                <div class="w-14 h-14 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h4 class="text-xl font-semibold text-gray-900 mb-2">Manajemen Produk</h4>
                <p class="text-gray-600">
                    Kelola katalog produk, stok, harga, dan kategori dengan mudah. Update real-time untuk semua perubahan inventori.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
                <div class="w-14 h-14 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5-4a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h4 class="text-xl font-semibold text-gray-900 mb-2">Proses Transaksi</h4>
                <p class="text-gray-600">
                    Interface transaksi yang intuitif dengan fitur diskon member, kembalian otomatis, dan cetak struk instan.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
                <div class="w-14 h-14 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <h4 class="text-xl font-semibold text-gray-900 mb-2">Laporan & Analytics</h4>
                <p class="text-gray-600">
                    Lihat laporan penjualan, stok, dan keuangan dalam dashboard interaktif. Analisa performa bisnis Anda.
                </p>
            </div>

            <!-- Feature 4 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
                <div class="w-14 h-14 bg-pink-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h4 class="text-xl font-semibold text-gray-900 mb-2">Program Diskon</h4>
                <p class="text-gray-600">
                    Buat dan kelola program diskon untuk member. Tingkatkan loyalitas pelanggan dengan penawaran spesial.
                </p>
            </div>

            <!-- Feature 5 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
                <div class="w-14 h-14 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <h4 class="text-xl font-semibold text-gray-900 mb-2">Manajemen Member</h4>
                <p class="text-gray-600">
                    Kelola data member, tracking pembelian, dan riwayat transaksi. Pahami perilaku pelanggan Anda lebih baik.
                </p>
            </div>

            <!-- Feature 6 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
                <div class="w-14 h-14 bg-cyan-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <h4 class="text-xl font-semibold text-gray-900 mb-2">Kontrol Akses</h4>
                <p class="text-gray-600">
                    Buat akun kasir dan admin dengan hak akses berbeda. Audit trail lengkap untuk setiap transaksi.
                </p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-12 text-center text-white space-y-6">
            <h3 class="text-4xl font-bold">Siap untuk Memulai?</h3>
            <p class="text-lg text-blue-100 max-w-2xl mx-auto">
                Daftarkan bisnis Anda sekarang dan nikmati pengalaman manajemen toko yang lebih baik
            </p>
            <div class="flex gap-4 justify-center pt-4">
                <!-- Made CTA button functional -->
                <a href="{{ route('login') }}" class="px-8 py-4 bg-white text-blue-600 rounded-lg hover:bg-blue-50 font-semibold transition transform hover:scale-105">
                    Masuk Sekarang
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 mt-20">
        <div class="max-w-7xl mx-auto px-6 py-12 space-y-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div class="space-y-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
                            <img src="/favicon1.ico" alt="Logo" class="w-5 h-5">
                        </div>
                        <span class="font-bold text-white">Kasir Kita</span>
                    </div>
                    <p class="text-sm text-gray-400">Solusi POS modern untuk bisnis Anda</p>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-4">Produk</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#features" onclick="document.getElementById('features').scrollIntoView({ behavior: 'smooth' }); return false;" class="hover:text-white transition">Fitur</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Pricing</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Dokumentasi</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-4">Perusahaan</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Blog</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-4">Legal</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Privacy</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Terms</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Cookies</a></li>
                    </ul>
                </div>
            </div>
            <div class="pt-8 border-t border-gray-800 text-center text-sm text-gray-400">
                <p>&copy; 2025 Kasir Kita. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>
</body>
</html>
