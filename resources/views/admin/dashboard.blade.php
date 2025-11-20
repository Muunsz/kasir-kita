<!-- Updated dashboard with modern gradient design and better layout -->
@extends('layout.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="p-6 space-y-6">
    <!-- Header -->
    <div>
        <h2 class="text-3xl font-bold text-gray-900">Dashboard Admin</h2>
        <p class="text-gray-600 text-sm mt-1">Ringkasan performa bisnis dan data real-time</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Transaksi -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <p class="text-blue-100 text-sm font-semibold">Total Transaksi Hari Ini</p>
                <svg class="w-8 h-8 text-blue-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 7 15.5 7 14 7.67 14 8.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 7 8.5 7 7 7.67 7 8.5 7.67 10 8.5 10z"/></svg>
            </div>
            <p class="text-4xl font-bold">{{ $totalTransaksi }}</p>
            <p class="text-blue-100 text-xs mt-2">Transaksi</p>
        </div>

        <!-- Total Penjualan -->
        <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <p class="text-green-100 text-sm font-semibold">Total Penjualan Hari Ini</p>
                <svg class="w-8 h-8 text-green-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1C5.93 1 1 5.93 1 12s4.93 11 11 11 11-4.93 11-11S18.07 1 12 1zm0 20c-4.97 0-9-4.03-9-9s4.03-9 9-9 9 4.03 9 9-4.03 9-9 9zm0-16c-3.86 0-7 3.14-7 7s3.14 7 7 7 7-3.14 7-7-3.14-7-7-7zm0 12c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5z"/></svg>
            </div>
            <p class="text-3xl font-bold">Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</p>
            <p class="text-green-100 text-xs mt-2">Rupiah</p>
        </div>

        <!-- Total Produk -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <p class="text-purple-100 text-sm font-semibold">Total Produk</p>
                <svg class="w-8 h-8 text-purple-300" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16v-5h-1V9.5A1.5 1.5 0 0019.5 8h-15A1.5 1.5 0 003 9.5V11H2v5h1v1.5c0 .83.67 1.5 1.5 1.5h14c.83 0 1.5-.67 1.5-1.5V16h1zm-2-5v5H5v-5h14zM5 9h14v2H5V9zm0 8v1h14v-1H5z"/></svg>
            </div>
            <p class="text-4xl font-bold">{{ $totalProduk }}</p>
            <p class="text-purple-100 text-xs mt-2">Item Produk</p>
        </div>

        <!-- Total Member -->
        <div class="bg-gradient-to-br from-pink-500 to-rose-600 rounded-2xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <p class="text-pink-100 text-sm font-semibold">Total Member</p>
                <svg class="w-8 h-8 text-pink-300" fill="currentColor" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
            </div>
            <p class="text-4xl font-bold">{{ $totalMember }}</p>
            <p class="text-pink-100 text-xs mt-2">Members</p>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-900">Transaksi Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gradient-to-r from-purple-50 to-pink-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700">Tanggal</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700">Kasir</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700">Member</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-700">Total Bayar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($transaksiTerbaru as $transaksi)
                        <tr class="hover:bg-purple-50 transition-colors">
                            <td class="px-6 py-4">
                                <span class="text-sm font-medium text-gray-900">{{ $transaksi->tanggal_transaksi->format('d M Y H:i') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-700">{{ $transaksi->user->username }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-700">{{ $transaksi->member?->nama_member ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="font-bold text-gray-900">Rp{{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500">Belum ada transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
