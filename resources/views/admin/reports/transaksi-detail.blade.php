@extends('layout.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('content')
<div class="p-6 space-y-6">
    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-sm text-gray-600">
        <a href="{{ route('admin.report.transaksi') }}" class="text-blue-600 hover:text-blue-700 font-medium">Laporan Transaksi</a>
        <span class="text-gray-400">/</span>
        <span class="text-gray-900 font-medium">Detail #{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Header Card -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl shadow-lg p-6 border border-blue-200">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Transaksi #{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</h2>
                        <p class="text-gray-600 text-sm mt-2">{{ $transaksi->tanggal_transaksi->format('d M Y H:i:s') }}</p>
                    </div>
                    <span class="px-4 py-2 rounded-full text-sm font-bold @if($transaksi->is_finalized) bg-green-100 text-green-700 @else bg-yellow-100 text-yellow-700 @endif">
                        @if($transaksi->is_finalized) Selesai @else Pending @endif
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-6 pt-6 border-t border-blue-200">
                    <div>
                        <p class="text-gray-600 text-xs font-semibold uppercase tracking-wider mb-1">Kasir</p>
                        <p class="font-semibold text-gray-900">{{ $transaksi->user->username ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-xs font-semibold uppercase tracking-wider mb-1">Pelanggan</p>
                        <p class="font-semibold text-gray-900">{{ $transaksi->member?->nama_member ?? 'Pembeli Umum' }}</p>
                    </div>
                </div>
            </div>

            <!-- Items Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="bg-gray-100 px-6 py-4 border-b border-gray-200">
                    <h3 class="font-semibold text-gray-900">Detail Pembelian ({{ $transaksi->detailTransaksis->count() }} item)</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold text-gray-700">Produk</th>
                                <th class="px-6 py-3 text-center font-semibold text-gray-700">Qty</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">Harga Satuan</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach ($transaksi->detailTransaksis as $detail)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-gray-900">{{ $detail->produk->nama_produk }}</p>
                                        <p class="text-gray-600 text-xs">{{ $detail->produk->kode_produk }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-center"><span class="px-3 py-1 bg-blue-100 text-blue-700 rounded font-bold">{{ $detail->jumlah }}</span></td>
                                    <td class="px-6 py-4 text-right">Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right font-bold">Rp{{ number_format($detail->harga_total, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Struk Card -->
            @if ($transaksi->struk)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                    <div class="bg-gray-100 px-6 py-4 border-b">
                        <h3 class="font-semibold text-gray-900">Struk Pembayaran</h3>
                    </div>
                    <div class="p-6">
                        <div class="bg-gray-50 p-4 rounded border border-gray-300 font-mono text-xs whitespace-pre-wrap overflow-x-auto max-h-64 overflow-y-auto">
                            {{ $transaksi->struk->isi_struk }}
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar Summary -->
        <div class="space-y-6">
            <!-- Payment Summary Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 sticky top-6">
                <div class="bg-gray-100 px-6 py-4 border-b">
                    <h3 class="font-semibold text-gray-900">Ringkasan</h3>
                </div>

                <div class="p-6 space-y-4 text-sm">
                    <div class="flex justify-between pb-3 border-b">
                        <span class="text-gray-600">Total Harga:</span>
                        <span class="font-semibold">Rp{{ number_format($transaksi->total_harga ?? 0, 0, ',', '.') }}</span>
                    </div>
                    
                    @if ($transaksi->diskon)
                        <div class="flex justify-between pb-3 border-b text-red-600">
                            <span>Diskon ({{ $transaksi->diskon->persentase_diskon }}%):</span>
                            <span class="font-bold">- Rp{{ number_format($transaksi->total_diskon ?? 0, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    
                    <div class="flex justify-between text-base font-bold bg-purple-100 p-4 rounded border border-purple-200">
                        <span>Total Bayar:</span>
                        <span class="text-purple-600">Rp{{ number_format($transaksi->total_bayar ?? 0, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="flex justify-between pb-3 border-b">
                        <span class="text-gray-600">Uang Diterima:</span>
                        <span class="font-semibold">Rp{{ number_format($transaksi->jumlah_uang ?? 0, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="flex justify-between text-base font-bold bg-green-100 p-4 rounded border border-green-200">
                        <span>Kembalian:</span>
                        <span class="text-green-600">Rp{{ number_format($transaksi->kembalian ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3">
                <a href="{{ route('admin.report.transaksi.print', $transaksi) }}" target="_blank" class="w-full flex items-center justify-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4H9m20 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    Cetak Struk
                </a>
                
                <a href="{{ route('admin.report.transaksi.edit', $transaksi) }}" class="w-full flex items-center justify-center px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition font-semibold">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    Edit Transaksi
                </a>
                
                <a href="{{ route('admin.report.transaksi') }}" class="w-full flex items-center justify-center px-6 py-3 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition font-semibold">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection