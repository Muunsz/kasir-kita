<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        $today = Carbon::today();

        $transaksiHariIni = Transaksi::where('user_id', $user->id)
            ->whereDate('tanggal_transaksi', $today)
            ->count();

        $totalPenjualanHariIni = Transaksi::where('user_id', $user->id)
            ->whereDate('tanggal_transaksi', $today)
            ->sum('total_bayar');

        $transaksiTerbaru = Transaksi::with('member', 'detailTransaksis.produk')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('kasir.dashboard', compact(
            'transaksiHariIni',
            'totalPenjualanHariIni',
            'transaksiTerbaru'
        ));
    }
}
