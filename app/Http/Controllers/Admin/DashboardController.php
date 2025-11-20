<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Produk;
use App\Models\User;
use App\Models\Member;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        $totalTransaksi = Transaksi::whereDate('tanggal_transaksi', $today)->count();
        $totalPenjualan = Transaksi::whereDate('tanggal_transaksi', $today)->sum('total_bayar');
        $totalProduk = Produk::count();
        $totalMember = Member::count();

        $transaksiTerbaru = Transaksi::with('user', 'member')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalTransaksi',
            'totalPenjualan',
            'totalProduk',
            'totalMember',
            'transaksiTerbaru'
        ));
    }
}
