@extends('layout.app')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')

@section('content')
<div class="p-6 space-y-6">
    <!-- Header -->
    <div>
        <h2 class="text-3xl font-bold text-gray-900">Riwayat Transaksi</h2>
        <p class="text-gray-600 text-sm mt-1">Lihat dan kelola semua transaksi yang telah Anda proses</p>
    </div>

    <!-- Filter Card -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
        <form action="{{ route('kasir.transaksi.history') }}" method="GET" class="flex flex-col sm:flex-row gap-4 items-end">
            <div class="flex-1 min-w-64">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Filter Tanggal</label>
                <input type="date" name="date" value="{{ request('date') }}" class="w-full px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all shadow-md hover:shadow-lg font-medium flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                    Filter
                </button>
                <a href="{{ route('kasir.transaksi.history') }}" class="px-6 py-2.5 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Transactions List -->
    <div class="space-y-4">
        @forelse ($transaksis as $transaksi)
            <div class="bg-white rounded-2xl shadow-md hover:shadow-lg transition-all border border-gray-200 p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-6">
                    <!-- No Transaksi -->
                    <div class="lg:col-span-1">
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">No. Transaksi</p>
                        <p class="font-mono text-lg font-bold text-blue-600">#{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</p>
                    </div>

                    <!-- Tanggal -->
                    <div class="lg:col-span-1">
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Tanggal</p>
                        <p class="font-semibold text-gray-900">{{ $transaksi->tanggal_transaksi->format('d M Y') }}</p>
                        <p class="text-xs text-gray-500">{{ $transaksi->tanggal_transaksi->format('H:i') }}</p>
                    </div>

                    <!-- Member -->
                    <div class="lg:col-span-1">
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Member</p>
                        <p class="font-semibold text-gray-900">{{ $transaksi->member?->nama_member ?? 'Umum' }}</p>
                        @if($transaksi->member)
                            <p class="text-xs text-gray-500">Diskon: {{ $transaksi->diskon?->persentase_diskon ?? '-' }}%</p>
                        @endif
                    </div>

                    <!-- Items & Total -->
                    <div class="lg:col-span-1">
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Detail</p>
                        <p class="font-semibold text-gray-900">{{ $transaksi->detailTransaksis->count() }} Item</p>
                        <p class="text-xs text-gray-500">Total Harga: Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}</p>
                    </div>

                    <!-- Total Bayar -->
                    <div class="lg:col-span-1">
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Total Bayar</p>
                        <p class="text-xl font-bold text-green-600">Rp{{ number_format($transaksi->total_bayar, 0, ',', '.') }}</p>
                    </div>

                    <!-- Actions -->
                    <div class="lg:col-span-1 flex items-end gap-2">
                        <a href="{{ route('kasir.transaksi.show', $transaksi) }}" class="flex-1 px-4 py-2 text-sm bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition font-semibold text-center">
                            Detail
                        </a>
                        <a href="{{ route('kasir.transaksi.print', $transaksi) }}" target="_blank" class="flex-1 px-4 py-2 text-sm bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition font-semibold text-center">
                            Cetak
                        </a>
                    </div>
                </div>

                <!-- Diskon Info -->
                @if($transaksi->diskon)
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <div class="flex items-center gap-2 text-sm">
                            <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20"><path d="M7 3a1 1 0 000 2h6a1 1 0 000-2H7zM4 7a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V7z" /></path></svg>
                            <span class="text-purple-600 font-semibold">Diskon {{ $transaksi->diskon->persentase_diskon }}% - Rp{{ number_format($transaksi->total_diskon, 0, ',', '.') }}</span>
                            <span class="text-gray-500 text-xs">Min. Belanja: Rp{{ number_format($transaksi->diskon->minimum_belanja, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-12 text-center">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                <p class="text-gray-500 font-medium text-lg mb-4">Belum ada riwayat transaksi</p>
                <a href="{{ route('kasir.transaksi.create') }}" class="inline-block px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all shadow-md hover:shadow-lg font-medium">
                    Buat Transaksi Baru
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($transaksis->hasPages())
        <div class="flex justify-center">
            {{ $transaksis->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
