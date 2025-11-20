@extends('layout.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('content')
<div class="p-6 space-y-6">
    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-sm text-gray-600">
        <a href="{{ route('kasir.transaksi.history') }}" class="text-blue-600 hover:text-blue-700 font-medium">Riwayat Transaksi</a>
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
                    <!-- Status transaksi (is_finalized) dihapus sesuai permintaan -->
                </div>

                <div class="grid grid-cols-2 gap-6 pt-6 border-t border-blue-200">
                    <div>
                        <p class="text-gray-600 text-xs font-semibold uppercase tracking-wider mb-1">Kasir</p>
                        <p class="font-semibold text-gray-900">{{ $transaksi->user->username ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-500">{{ $transaksi->user->email ?? '' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-xs font-semibold uppercase tracking-wider mb-1">Pelanggan</p>
                        <p class="font-semibold text-gray-900">{{ $transaksi->member?->nama_member ?? 'Pembeli Umum' }}</p>
                        @if ($transaksi->member)
                            <p class="text-xs text-gray-500">{{ $transaksi->member->nomor_identitas ?? '' }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Items Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-50 to-blue-50 px-6 py-4 border-b border-gray-200">
                    <h3 class="font-semibold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="currentColor" viewBox="0 0 20 20"><path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 6H6.28l-.31-1.243A1 1 0 005 4H3z" /></svg>
                        Detail Pembelian ({{ $transaksi->detailTransaksis->count() }} item)
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold text-gray-700">Produk</th>
                                <th class="px-6 py-3 text-center font-semibold text-gray-700">Qty</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">Harga Satuan</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @if($transaksi->detailTransaksis && $transaksi->detailTransaksis->count() > 0)
                                <!-- Added null checking for detail transaksis and produk -->
                                @foreach ($transaksi->detailTransaksis as $detail)
                                    @if($detail->produk)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-6 py-4">
                                                <p class="font-semibold text-gray-900">{{ $detail->produk->nama_produk }}</p>
                                                <p class="text-gray-600 text-xs">{{ $detail->produk->kode_produk }}</p>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-lg font-bold">{{ $detail->jumlah }}</span>
                                            </td>
                                            <td class="px-6 py-4 text-right">Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                            <td class="px-6 py-4 text-right font-bold text-gray-900">Rp{{ number_format($detail->harga_total, 0, ',', '.') }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">Tidak ada item dalam transaksi ini</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Receipt Display Card -->
            @if ($transaksi->struk)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-6 py-4 border-b border-gray-200">
                        <h3 class="font-semibold text-gray-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" /></svg>
                            Struk Pembayaran
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="bg-gray-50 p-6 rounded-xl border border-gray-300 font-mono text-xs whitespace-pre-wrap overflow-x-auto max-h-96 overflow-y-auto leading-relaxed">
                            {{ $transaksi->struk->isi_struk }}
                        </div>
                        <div class="mt-4 flex gap-3">
                            <a href="{{ route('kasir.transaksi.print', $transaksi) }}" target="_blank" class="flex-1 flex items-center justify-center px-4 py-2 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 transition font-semibold shadow-md hover:shadow-lg text-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4H9m20 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Print Struk
                            </a>
                        </div>

                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar Summary -->
        <div class="space-y-6">
            <!-- Payment Summary Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 sticky top-6">
                <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-6 py-4 border-b border-gray-200">
                    <h3 class="font-semibold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" /></svg>
                        Ringkasan
                    </h3>
                </div>

                <div class="p-6 space-y-4 text-sm">
                    <div class="flex justify-between pb-3 border-b border-gray-200">
                        <span class="text-gray-600">Total Harga:</span>
                        <span class="font-semibold text-gray-900">Rp{{ number_format($transaksi->total_harga ?? 0, 0, ',', '.') }}</span>
                    </div>
                    
                    @if ($transaksi->diskon)
                        <div class="flex justify-between pb-3 border-b border-gray-200 text-red-600">
                            <span>Diskon ({{ $transaksi->diskon->persentase_diskon }}%):</span>
                            <span class="font-bold">- Rp{{ number_format($transaksi->total_diskon ?? 0, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    
                    <div class="flex justify-between text-base font-bold bg-gradient-to-r from-purple-100 to-pink-100 p-4 rounded-lg border border-purple-200">
                        <span>Total Bayar:</span>
                        <span class="text-purple-600">Rp{{ number_format($transaksi->total_bayar ?? 0, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="flex justify-between pb-3 border-b border-gray-200">
                        <span class="text-gray-600">Uang Diterima:</span>
                        <span class="font-semibold text-gray-900">Rp{{ number_format($transaksi->jumlah_uang ?? 0, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="flex justify-between text-base font-bold bg-gradient-to-r from-green-100 to-emerald-100 p-4 rounded-lg border-2 border-green-300">
                        <span>Kembalian:</span>
                        <span class="text-green-600">Rp{{ number_format($transaksi->kembalian ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3">
                <a href="{{ route('kasir.transaksi.print', $transaksi) }}" target="_blank" class="w-full flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition font-semibold shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4H9m20 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    Cetak Struk
                </a>
                
                @can('update', $transaksi)
                    <a href="{{ route('kasir.transaksi.edit', $transaksi) }}" class="w-full flex items-center justify-center px-6 py-3 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-lg hover:from-yellow-600 hover:to-yellow-700 transition font-semibold shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                        Edit Transaksi
                    </a>
                @endcan
                
                <a href="{{ route('kasir.transaksi.create') }}" class="w-full flex items-center justify-center px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg hover:from-green-700 hover:to-emerald-700 transition font-semibold shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Tambah Transaksi Baru
                </a>
                
                <a href="{{ route('kasir.transaksi.history') }}" class="w-full flex items-center justify-center px-6 py-3 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition font-semibold shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
