<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Produk;
use App\Models\Member;
use App\Models\Diskon;
use App\Models\LaporanTransaksi;
use App\Models\LaporanStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
// Note: PDF generation uses barryvdh/laravel-dompdf if installed. The code checks class_exists before using.

class ReportController extends Controller
{
    public function laporanTransaksi(Request $request)
    {
        $dari = $request->get('dari') ? Carbon::parse($request->get('dari'))->startOfDay() : Carbon::today()->subMonth()->startOfDay();
        $sampai = $request->get('sampai') ? Carbon::parse($request->get('sampai'))->endOfDay() : Carbon::today()->endOfDay();

        $transaksis = Transaksi::whereBetween('tanggal_transaksi', [$dari, $sampai])
            ->with('user', 'member', 'diskon', 'detailTransaksis.produk')
            ->orderBy('tanggal_transaksi', 'desc')
            ->paginate(50);

        $totalTransaksi = Transaksi::whereBetween('tanggal_transaksi', [$dari, $sampai])->count();
        $totalPenjualan = Transaksi::whereBetween('tanggal_transaksi', [$dari, $sampai])
            ->sum('total_harga');
        $totalDiskon = Transaksi::whereBetween('tanggal_transaksi', [$dari, $sampai])
            ->sum('total_diskon');
        $totalPendapatan = Transaksi::whereBetween('tanggal_transaksi', [$dari, $sampai])
            ->sum('total_bayar');

        // Data untuk laporan penjualan per produk (menggunakan tanggal_transaksi dari tabel transaksis)
        $detailTransaksis = DB::table('detail_transaksis')
            ->join('transaksis', 'detail_transaksis.transaksi_id', '=', 'transaksis.id')
            ->join('produks', 'detail_transaksis.produk_id', '=', 'produks.id')
            ->whereBetween('transaksis.tanggal_transaksi', [$dari, $sampai])
            ->select(
                'produks.id as produk_id',
                'produks.kode_produk',
                'produks.nama_produk',
                DB::raw('SUM(detail_transaksis.jumlah) as total_qty'),
                DB::raw('SUM(detail_transaksis.harga_total) as total_revenue')
            )
            ->groupBy('produks.id', 'produks.kode_produk', 'produks.nama_produk')
            ->orderByDesc('total_qty')
            ->get();

        // Top 5 produk terlaris berdasarkan qty
        $topProducts = $detailTransaksis->sortByDesc('total_qty')->take(5);

        return view('admin.reports.transaksi', compact(
            'transaksis',
            'dari',
            'sampai',
            'totalTransaksi',
            'totalPenjualan',
            'totalDiskon',
            'totalPendapatan',
            'detailTransaksis',
            'topProducts'
        ));
    }

    public function exportTransaksi(Request $request)
    {
        $dari = $request->get('dari') ? Carbon::parse($request->get('dari')) : Carbon::today()->subMonth();
        $sampai = $request->get('sampai') ? Carbon::parse($request->get('sampai')) : Carbon::today();

        $transaksis = Transaksi::whereBetween('tanggal_transaksi', [$dari, $sampai])
            ->with('user', 'member', 'diskon')
            ->orderBy('tanggal_transaksi', 'asc')
            ->get();

        $filename = 'laporan_transaksi_' . now()->format('Y-m-d_His') . '.csv';
        $handle = fopen('php://output', 'w');

        header('Content-Type: application/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        fputcsv($handle, [
            'Tanggal',
            'Nomor Transaksi',
            'Kasir',
            'Member',
            'Total Harga',
            'Diskon',
            'Total Bayar',
            'Uang Diterima',
            'Kembalian'
        ]);

        foreach ($transaksis as $transaksi) {
            fputcsv($handle, [
                $transaksi->tanggal_transaksi->format('d-m-Y'),
                'TRX-' . str_pad($transaksi->id, 6, '0', STR_PAD_LEFT),
                $transaksi->user->username,
                $transaksi->member?->nama_member ?? '-',
                'Rp' . number_format($transaksi->total_harga, 2),
                'Rp' . number_format($transaksi->total_diskon, 2),
                'Rp' . number_format($transaksi->total_bayar, 2),
                'Rp' . number_format($transaksi->jumlah_uang, 2),
                'Rp' . number_format($transaksi->kembalian, 2)
            ]);
        }

        fclose($handle);
        exit;
    }

    public function exportTransaksiPdf(Request $request)
    {
        $dari = $request->get('dari') ? Carbon::parse($request->get('dari')) : Carbon::today()->subMonth();
        $sampai = $request->get('sampai') ? Carbon::parse($request->get('sampai')) : Carbon::today();

        $transaksis = Transaksi::whereBetween('tanggal_transaksi', [$dari, $sampai])
            ->with('user', 'member', 'diskon')
            ->orderBy('tanggal_transaksi', 'asc')
            ->get();

        // If DomPDF is installed, generate PDF
        if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
            $filename = 'laporan_transaksi_' . now()->format('Y-m-d_His') . '.pdf';
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.reports.transaksi-pdf', compact('transaksis', 'dari', 'sampai'));
            return $pdf->download($filename);
        }

        // Fallback: return CSV if dompdf not available
        return $this->exportTransaksi($request);
    }

    public function laporanStok(Request $request)
    {
        $dari = $request->get('dari') ? Carbon::parse($request->get('dari')) : Carbon::today()->subMonth();
        $sampai = $request->get('sampai') ? Carbon::parse($request->get('sampai')) : Carbon::today();

        $produks = Produk::with('kategori')
            ->orderBy('stok', 'asc')
            ->paginate(50);

        $totalProduk = $produks->total();
        $totalStok = Produk::sum('stok');
        $produkKritisStok = Produk::whereRaw('stok < 10')->count();

        return view('admin.reports.stok', compact(
            'produks',
            'dari',
            'sampai',
            'totalProduk',
            'totalStok',
            'produkKritisStok'
        ));
    }

    public function exportStok(Request $request)
    {
        $produks = Produk::with('kategori')
            ->orderBy('stok', 'asc')
            ->get();

        $filename = 'laporan_stok_' . now()->format('Y-m-d_His') . '.csv';
        $handle = fopen('php://output', 'w');

        header('Content-Type: application/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        fputcsv($handle, [
            'Kode Produk',
            'Nama Produk',
            'Kategori',
            'Stok',
            'Harga Beli',
            'Harga Jual'
        ]);

        foreach ($produks as $produk) {
            fputcsv($handle, [
                $produk->kode_produk,
                $produk->nama_produk,
                $produk->kategori->nama_kategori,
                $produk->stok,
                'Rp' . number_format($produk->harga_beli, 2),
                'Rp' . number_format($produk->harga_jual, 2)
            ]);
        }

        fclose($handle);
        exit;
    }

    public function exportStokPdf(Request $request)
    {
        $produks = Produk::with('kategori')
            ->orderBy('stok', 'asc')
            ->get();

        if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
            $filename = 'laporan_stok_' . now()->format('Y-m-d_His') . '.pdf';
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.reports.stok-pdf', compact('produks'));
            return $pdf->download($filename);
        }

        return $this->exportStok($request);
    }

    public function laporanKeuangan(Request $request)
    {
        $dari = $request->get('dari') ? Carbon::parse($request->get('dari')) : Carbon::today()->subMonth();
        $sampai = $request->get('sampai') ? Carbon::parse($request->get('sampai')) : Carbon::today();

        $transaksis = Transaksi::whereBetween('tanggal_transaksi', [$dari, $sampai])
            ->get();

        $totalPenjualan = $transaksis->sum('total_harga');
        $totalDiskon = $transaksis->sum('total_diskon');
        $totalPendapatan = $transaksis->sum('total_bayar');

        $totalModalProduk = Produk::sum('stok') * Produk::avg('harga_beli');

        return view('admin.reports.keuangan', compact(
            'dari',
            'sampai',
            'totalPenjualan',
            'totalDiskon',
            'totalPendapatan',
            'totalModalProduk'
        ));
    }

    public function exportKeuanganPdf(Request $request)
    {
        $dari = $request->get('dari') ? Carbon::parse($request->get('dari')) : Carbon::today()->subMonth();
        $sampai = $request->get('sampai') ? Carbon::parse($request->get('sampai')) : Carbon::today();

        $transaksis = Transaksi::whereBetween('tanggal_transaksi', [$dari, $sampai])->get();

        if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
            $filename = 'laporan_keuangan_' . now()->format('Y-m-d_His') . '.pdf';
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.reports.keuangan-pdf', compact('transaksis', 'dari', 'sampai'));
            return $pdf->download($filename);
        }

        // Fallback: render view
        return view('admin.reports.keuangan', compact('dari', 'sampai'));
    }

    public function showTransaksi(Transaksi $transaksi)
    {
        $transaksi->load('detailTransaksis.produk', 'user', 'member', 'diskon', 'struk');
        return view('admin.reports.transaksi-detail', compact('transaksi'));
    }

    public function editTransaksi(Transaksi $transaksi)
    {
        $transaksi->load('detailTransaksis.produk', 'user', 'member', 'diskon');
        $members = Member::all();
        $diskons = Diskon::all();

        return view('admin.reports.transaksi-edit', compact('transaksi', 'members', 'diskons'));
    }

    public function updateTransaksi(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'tanggal_transaksi' => 'required|date',
            'member_id' => 'nullable|exists:members,id',
            'diskon_id' => 'nullable|exists:diskons,id',
            'jumlah_uang' => 'required|numeric|min:0',
        ]);

        // Handle item updates and deletions
        if ($request->has('deleted_items') && $request->get('deleted_items')) {
            $deletedIds = explode(',', $request->get('deleted_items'));
            $transaksi->detailTransaksis()->whereIn('id', $deletedIds)->delete();
        }

        // Update item quantities
        if ($request->has('detail_id')) {
            foreach ($request->get('detail_id', []) as $index => $detailId) {
                $jumlah = $request->get('jumlah')[$index] ?? null;
                if ($jumlah && $jumlah > 0) {
                    $detail = $transaksi->detailTransaksis()->find($detailId);
                    if ($detail) {
                        $hargaSatuan = $detail->harga_satuan;
                        $hargaTotal = $jumlah * $hargaSatuan;
                        $detail->update([
                            'jumlah' => $jumlah,
                            'harga_total' => $hargaTotal,
                        ]);
                    }
                }
            }
        }

        // Recalculate totals
        $totalHarga = $transaksi->detailTransaksis()->sum('harga_total');
        $totalDiskon = 0;
        
        // Validate diskon if applied
        if (!empty($validated['diskon_id'])) {
            $diskon = Diskon::findOrFail($validated['diskon_id']);
            if (!$diskon->canApply($totalHarga)) {
                return back()->withErrors(['diskon_id' => "Diskon '{$diskon->nama_diskon}' memerlukan minimum belanja Rp" . number_format($diskon->minimum_belanja, 0, ',', '.') . ". Total belanja Anda hanya Rp" . number_format($totalHarga, 0, ',', '.')]);
            }
            $totalDiskon = floor($totalHarga * $diskon->persentase_diskon / 100);
        }
        
        $totalBayar = $totalHarga - $totalDiskon;
        $kembalian = $validated['jumlah_uang'] - $totalBayar;

        $validated['total_harga'] = $totalHarga;
        $validated['total_diskon'] = $totalDiskon;
        $validated['total_bayar'] = $totalBayar;
        $validated['kembalian'] = $kembalian;

        $transaksi->update($validated);
        return redirect()->route('admin.report.transaksi.show', $transaksi->id)->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function printTransaksi(Transaksi $transaksi)
    {
        if (!$transaksi->struk) {
            return back()->with('error', 'Struk belum tersedia untuk transaksi ini.');
        }

        return view('admin.reports.transaksi-print', compact('transaksi'));
    }
}
