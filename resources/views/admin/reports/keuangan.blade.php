@extends('layout.app')

@section('title', 'Laporan Keuangan')
@section('page-title', 'Laporan Keuangan')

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
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <p class="text-gray-600 text-sm">Total Penjualan</p>
            <p class="text-3xl font-bold text-blue-600 mt-2">Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
            <p class="text-gray-600 text-sm">Total Diskon</p>
            <p class="text-3xl font-bold text-red-600 mt-2">Rp{{ number_format($totalDiskon, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <p class="text-gray-600 text-sm">Total Pendapatan</p>
            <p class="text-3xl font-bold text-green-600 mt-2">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <p class="text-gray-600 text-sm">Persentase Keuntungan</p>
            <p class="text-3xl font-bold text-purple-600 mt-2">
                @if($totalPenjualan > 0)
                    {{ number_format((($totalPendapatan - ($totalPenjualan - $totalPendapatan)) / $totalPenjualan) * 100, 2) }}%
                @else
                    0%
                @endif
            </p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Ringkasan Keuangan</h3>
            <div class="mb-3">
                <a href="{{ route('admin.report.keuangan.pdf', request()->only('dari','sampai')) }}" class="inline-block px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition" target="_blank">Export PDF</a>
            </div>
        
        <div class="space-y-3">
            <div class="flex justify-between items-center pb-3 border-b">
                <span class="text-gray-600">Total Nilai Penjualan (HPP):</span>
                <span class="font-semibold">Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between items-center pb-3 border-b text-red-600">
                <span>Diskon Diberikan:</span>
                <span class="font-semibold">- Rp{{ number_format($totalDiskon, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between items-center pb-3 border-b text-green-600">
                <span>Total Pendapatan Bersih:</span>
                <span class="font-semibold text-lg">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
