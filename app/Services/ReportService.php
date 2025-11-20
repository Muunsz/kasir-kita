<?php

namespace App\Services;

use App\Models\Transaksi;
use App\Models\Produk;
use App\Models\DetailTransaksi;
use Carbon\Carbon;

class ReportService
{
    public function getTransaksiSummary($dari, $sampai)
    {
        return [
            'total_transaksi' => Transaksi::whereBetween('tanggal_transaksi', [$dari, $sampai])->count(),
            'total_penjualan' => Transaksi::whereBetween('tanggal_transaksi', [$dari, $sampai])->sum('total_harga'),
            'total_diskon' => Transaksi::whereBetween('tanggal_transaksi', [$dari, $sampai])->sum('total_diskon'),
            'total_pendapatan' => Transaksi::whereBetween('tanggal_transaksi', [$dari, $sampai])->sum('total_bayar'),
            'rata_transaksi' => Transaksi::whereBetween('tanggal_transaksi', [$dari, $sampai])->avg('total_bayar')
        ];
    }

    public function getProdukTerlaris($dari, $sampai, $limit = 10)
    {
        return DetailTransaksi::whereHas('transaksi', function ($query) use ($dari, $sampai) {
                $query->whereBetween('tanggal_transaksi', [$dari, $sampai]);
            })
            ->selectRaw('produk_id, SUM(jumlah) as total_jumlah, SUM(harga_subtotal) as total_harga')
            ->groupBy('produk_id')
            ->orderByRaw('SUM(jumlah) DESC')
            ->limit($limit)
            ->with('produk')
            ->get();
    }

    public function getStokReport()
    {
        return [
            'total_produk' => Produk::count(),
            'total_stok' => Produk::sum('stok'),
            'produk_habis' => Produk::where('stok', '=', 0)->count(),
            'produk_kritis' => Produk::whereRaw('stok < 10')->count(),
            'produk_normal' => Produk::whereRaw('stok >= 10')->count()
        ];
    }
}
