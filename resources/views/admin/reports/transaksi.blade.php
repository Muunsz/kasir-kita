@extends('layout.app')

@section('title', 'Laporan Transaksi')
@section('page-title', 'Laporan Transaksi')

@section('content')
<div class="p-6 space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Filter Laporan</h3>

        <form method="GET" class="flex gap-4 flex-wrap">
            <div>
                <label class="block text-sm text-gray-600 mb-1">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ $dari->format('Y-m-d') }}" class="px-4 py-2 border border-gray-300 rounded-lg">
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ $sampai->format('Y-m-d') }}" class="px-4 py-2 border border-gray-300 rounded-lg">
            </div>
            <div class="flex gap-2 items-end">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Filter
                </button>
                <a href="{{ route('admin.report.transaksi.pdf', request()->only('dari','sampai')) }}" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition" target="_blank">
                    Export PDF
                </a>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <p class="text-gray-600 text-sm">Total Transaksi</p>
            <p class="text-3xl font-bold text-blue-600 mt-2">{{ $totalTransaksi }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <p class="text-gray-600 text-sm">Total Penjualan</p>
            <p class="text-3xl font-bold text-purple-600 mt-2">Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-pink-500">
            <p class="text-gray-600 text-sm">Total Diskon</p>
            <p class="text-3xl font-bold text-pink-600 mt-2">Rp{{ number_format($totalDiskon, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <p class="text-gray-600 text-sm">Total Pendapatan</p>
            <p class="text-3xl font-bold text-green-600 mt-2">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 overflow-x-auto">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Detail Transaksi</h3>
        <table class="w-full text-sm">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-4 py-2 text-left">Tanggal</th>
                    <th class="px-4 py-2 text-left">Kasir</th>
                    <th class="px-4 py-2 text-left">Member</th>
                    <th class="px-4 py-2 text-right">Total Harga</th>
                    <th class="px-4 py-2 text-right">Diskon</th>
                    <th class="px-4 py-2 text-right">Total Bayar</th>
                    <th class="px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksis as $transaksi)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $transaksi->tanggal_transaksi->format('d-m-Y H:i') }}</td>
                        <td class="px-4 py-2">{{ $transaksi->user->username }}</td>
                        <td class="px-4 py-2">{{ $transaksi->member?->nama_member ?? '-' }}</td>
                        <td class="px-4 py-2 text-right">Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                        <td class="px-4 py-2 text-right">Rp{{ number_format($transaksi->total_diskon, 0, ',', '.') }}</td>
                        <td class="px-4 py-2 text-right font-semibold">Rp{{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                        <td class="px-4 py-2 text-center">
                            <div class="flex gap-2 justify-center">
                                <a href="{{ route('admin.report.transaksi.show', $transaksi) }}" class="px-3 py-1 bg-blue-500 text-white rounded text-xs hover:bg-blue-600 transition">
                                    Lihat
                                </a>
                                <a href="{{ route('admin.report.transaksi.edit', $transaksi) }}" class="px-3 py-1 bg-yellow-500 text-white rounded text-xs hover:bg-yellow-600 transition">
                                    Edit
                                </a>
                                <a href="{{ route('admin.report.transaksi.print', $transaksi) }}" target="_blank" class="px-3 py-1 bg-green-500 text-white rounded text-xs hover:bg-green-600 transition">
                                    Cetak
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-2 text-center text-gray-500">Belum ada data transaksi</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $transaksis->appends(request()->query())->links() }}
    </div>

    <!-- Laporan Penjualan Per Produk -->
    <div class="bg-white rounded-lg shadow p-6 overflow-x-auto">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Laporan Penjualan Per Produk</h3>
        <table class="w-full text-sm">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-4 py-2 text-left">Kode Produk</th>
                    <th class="px-4 py-2 text-left">Nama Produk</th>
                    <th class="px-4 py-2 text-center">Total Terjual</th>
                    <th class="px-4 py-2 text-right">Total Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($detailTransaksis as $item)
                    @php
                        // Support both older array-shaped items and DB stdClass objects
                        if (is_array($item) || $item instanceof \Illuminate\Support\Collection) {
                            $kode = $item['produk']->kode_produk ?? ($item['kode_produk'] ?? '-');
                            $nama = $item['produk']->nama_produk ?? ($item['nama_produk'] ?? '-');
                            $qty = $item['total_qty'] ?? $item['total_harga'] ?? 0;
                            $harga = $item['total_harga'] ?? $item['total_revenue'] ?? 0;
                        } else {
                            $kode = $item->kode_produk ?? '-';
                            $nama = $item->nama_produk ?? '-';
                            $qty = $item->total_qty ?? 0;
                            $harga = $item->total_revenue ?? ($item->total_harga ?? 0);
                        }
                    @endphp
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $kode }}</td>
                        <td class="px-4 py-2">{{ $nama }}</td>
                        <td class="px-4 py-2 text-center">
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full font-bold">{{ $qty }}</span>
                        </td>
                        <td class="px-4 py-2 text-right font-semibold">Rp{{ number_format($harga, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-2 text-center text-gray-500">Belum ada data penjualan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- Produk Terlaris (Top 5) -->
    <div class="bg-white rounded-lg shadow p-6 mt-6 overflow-x-auto">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Produk Terlaris (Top 5)</h3>
        @if(isset($topProducts) && $topProducts->count())
            <table class="w-full text-sm">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-4 py-2 text-left">Kode Produk</th>
                        <th class="px-4 py-2 text-left">Nama Produk</th>
                        <th class="px-4 py-2 text-center">Total Terjual</th>
                        <th class="px-4 py-2 text-right">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topProducts as $tp)
                        @php
                            $kode = $tp->kode_produk ?? ($tp['kode_produk'] ?? '-');
                            $nama = $tp->nama_produk ?? ($tp['nama_produk'] ?? '-');
                            $qty = $tp->total_qty ?? ($tp['total_qty'] ?? 0);
                            $rev = $tp->total_revenue ?? ($tp['total_revenue'] ?? ($tp->total_harga ?? ($tp['total_harga'] ?? 0)));
                        @endphp
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $kode }}</td>
                            <td class="px-4 py-2">{{ $nama }}</td>
                            <td class="px-4 py-2 text-center">{{ $qty }}</td>
                            <td class="px-4 py-2 text-right">Rp{{ number_format($rev, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="text-gray-500">Belum ada produk terlaris untuk rentang tanggal ini.</div>
        @endif
    </div>
</div>
@endsection
