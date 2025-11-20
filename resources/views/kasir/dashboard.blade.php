@extends('layout.app')

@section('title', 'Kasir Dashboard')
@section('page-title', 'Dashboard Kasir')

@section('content')
<div class="p-6 space-y-6">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-purple-500 via-purple-600 to-indigo-700 rounded-2xl shadow-xl p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ auth()->user()->username }}!</h1>
        <p class="text-purple-100">Kelola transaksi dan pantau penjualan Anda hari ini</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Transaksi Hari Ini -->
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl shadow-lg border border-blue-200 p-6 hover:shadow-xl transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-blue-600 uppercase tracking-wider">Transaksi Hari Ini</p>
                    <p class="text-4xl font-bold text-blue-900 mt-2">{{ $transaksiHariIni }}</p>
                    <p class="text-xs text-blue-600 mt-2">Transaksi berhasil diproses</p>
                </div>
                <div class="w-14 h-14 bg-blue-200 rounded-xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 3a1 1 0 0 1 1 1v12a1 1 0 0 1-2 0V4a1 1 0 0 1 1-1zm0 16a1 1 0 1 1 0-2 1 1 0 0 1 0 2zM15 3a1 1 0 0 1 1 1v4a1 1 0 0 1-2 0V4a1 1 0 0 1 1-1zm0 8a1 1 0 0 1 1 1v8a1 1 0 0 1-2 0v-8a1 1 0 0 1 1-1z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Penjualan -->
        <div class="bg-gradient-to-br from-emerald-50 to-green-100 rounded-2xl shadow-lg border border-green-200 p-6 hover:shadow-xl transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-green-600 uppercase tracking-wider">Total Penjualan</p>
                    <p class="text-4xl font-bold text-green-900 mt-2">Rp{{ number_format($totalPenjualanHariIni, 0, ',', '.') }}</p>
                    <p class="text-xs text-green-600 mt-2">Hari ini</p>
                </div>
                <div class="w-14 h-14 bg-green-200 rounded-xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Quick Action -->
        <div class="bg-gradient-to-br from-pink-50 to-rose-100 rounded-2xl shadow-lg border border-pink-200 p-6 hover:shadow-xl transition-all">
            <a href="{{ route('kasir.transaksi.create') }}" class="block h-full">
                <div class="flex flex-col items-start justify-between h-full">
                    <div>
                        <p class="text-sm font-semibold text-pink-600 uppercase tracking-wider">Aksi Cepat</p>
                        <p class="text-3xl font-bold text-pink-900 mt-2">+ Transaksi</p>
                        <p class="text-xs text-pink-600 mt-2">Buat transaksi baru</p>
                    </div>
                    <div class="w-14 h-14 bg-pink-200 rounded-xl flex items-center justify-center mt-auto">
                        <svg class="w-8 h-8 text-pink-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1z"/>
                        </svg>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Transactions Card -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-purple-500 to-indigo-600 px-6 py-5 border-b border-purple-400">
            <h3 class="text-lg font-bold text-white flex items-center gap-3">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
                Transaksi Terbaru
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Tanggal</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Member</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-700">Total</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($transaksiTerbaru as $transaksi)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-3">
                                <span class="font-medium text-gray-900">{{ $transaksi->created_at->format('d-m-Y H:i') }}</span>
                            </td>
                            <td class="px-6 py-3">
                                <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-semibold">{{ $transaksi->member?->nama_member ?? 'Umum' }}</span>
                            </td>
                            <td class="px-6 py-3 text-right">
                                <span class="font-bold text-green-600">Rp{{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <a href="{{ route('kasir.transaksi.show', $transaksi) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition font-semibold text-xs">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
                                    Lihat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                <p class="text-gray-500 font-medium">Belum ada transaksi</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
