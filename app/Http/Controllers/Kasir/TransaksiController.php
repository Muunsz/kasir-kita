<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Produk;
use App\Models\Member;
use App\Models\Diskon;
use App\Models\Struk;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function create()
    {
        $produks = Produk::with('kategori')->get();
        $members = Member::all();
        // Only show diskons that are not expired
        $diskons = Diskon::where('tanggal_berakhir', '>=', today())->get();

        return view('kasir.transaksi.create', compact('produks', 'members', 'diskons'));
    }

    public function store(Request $request)
    {
        // Normalize empty selects to null so validation treats them as nullable
        $request->merge([
            'member_id' => $request->input('member_id') ?: null,
            'diskon_id' => $request->input('diskon_id') ?: null,
        ]);

        $validated = $request->validate([
            'tanggal_transaksi' => 'required|date',
            'member_id' => 'nullable|exists:members,id',
            'diskon_id' => 'nullable|exists:diskons,id',
            'jumlah_uang' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|exists:produks,id',
            'items.*.jumlah' => 'required|numeric|min:1'
        ]);

        // Diskon hanya boleh digunakan oleh member
        if (!empty($validated['diskon_id']) && empty($validated['member_id'])) {
            return back()->withErrors(['diskon_id' => 'Diskon hanya dapat digunakan oleh member.'])->withInput();
        }

        // Calculate total first to validate minimum purchase
        $totalHarga = 0;
        $items = $validated['items'];
        
        foreach ($items as $item) {
            $produk = Produk::findOrFail($item['produk_id']);
            $hargaTotal = $item['jumlah'] * $produk->harga_jual;
            $totalHarga += $hargaTotal;
        }

        if (!empty($validated['diskon_id'])) {
            $diskon = Diskon::findOrFail($validated['diskon_id']);
            if (!$diskon->canApply($totalHarga)) {
                return back()->withErrors(['diskon_id' => "Diskon '{$diskon->nama_diskon}' memerlukan minimum belanja Rp" . number_format($diskon->minimum_belanja, 0, ',', '.')])->withInput();
            }
        }

        $transaksi = Transaksi::create([
            'user_id' => Auth::id(),
            'tanggal_transaksi' => $validated['tanggal_transaksi'],
            'member_id' => $validated['member_id'] ?? null,
            'diskon_id' => !empty($validated['member_id']) && !empty($validated['diskon_id']) ? $validated['diskon_id'] : null,
            'total_harga' => 0,
            'total_diskon' => 0,
            'total_bayar' => 0,
            'jumlah_uang' => $validated['jumlah_uang'],
            'kembalian' => 0,
            'status' => 'Selesai',
        ]);

        foreach ($items as $item) {
            $produk = Produk::findOrFail($item['produk_id']);

            if ($produk->stok < $item['jumlah']) {
                return back()->withErrors(['items' => "Stok {$produk->nama_produk} tidak cukup."]);
            }

            $hargaTotal = $item['jumlah'] * $produk->harga_jual;

            DetailTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'produk_id' => $item['produk_id'],
                'jumlah' => $item['jumlah'],
                'harga_satuan' => $produk->harga_jual,
                'harga_total' => $hargaTotal
            ]);

            $produk->decrement('stok', $item['jumlah']);
        }

        $transaksi->total_harga = $totalHarga;

        if ($validated['diskon_id']) {
            $diskon = Diskon::find($validated['diskon_id']);
            $totalDiskon = ($totalHarga * $diskon->persentase_diskon) / 100;
            $transaksi->total_diskon = $totalDiskon;
        } else {
            $transaksi->total_diskon = 0;
        }

        $transaksi->total_bayar = $transaksi->total_harga - $transaksi->total_diskon;
        $transaksi->kembalian = $validated['jumlah_uang'] - $transaksi->total_bayar;
        $transaksi->save();

        $this->buatStruk($transaksi);

        return redirect()->route('kasir.transaksi.show', $transaksi->id)->with('success', 'Transaksi berhasil dibuat.');
    }

    public function show(Transaksi $transaksi)
    {
        $this->authorize('view', $transaksi);
        $transaksi->load('detailTransaksis.produk', 'member', 'diskon', 'struk');

        return view('kasir.transaksi.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        if (!$transaksi->canEdit()) {
            return back()->with('error', 'Transaksi sudah finalized dan tidak dapat diedit.');
        }

        $this->authorize('update', $transaksi);
        $produks = Produk::with('kategori')->get();
        $members = Member::all();
        $diskons = Diskon::where('tanggal_mulai', '<=', today())
            ->where('tanggal_akhir', '>=', today())
            ->get();

        $transaksi->load('detailTransaksis.produk', 'member', 'diskon');

        return view('kasir.transaksi.edit', compact('transaksi', 'produks', 'members', 'diskons'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        if (!$transaksi->canEdit()) {
            return back()->with('error', 'Transaksi sudah finalized dan tidak dapat diedit.');
        }

        $this->authorize('update', $transaksi);

        // Normalize empty selects to null so validation treats them as nullable
        $request->merge([
            'member_id' => $request->input('member_id') ?: null,
            'diskon_id' => $request->input('diskon_id') ?: null,
        ]);

        $validated = $request->validate([
            'tanggal_transaksi' => 'required|date',
            'member_id' => 'nullable|exists:members,id',
            'diskon_id' => 'nullable|exists:diskons,id',
            'jumlah_uang' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|exists:produks,id',
            'items.*.jumlah' => 'required|numeric|min:1'
        ]);

        // Diskon hanya boleh digunakan oleh member
        if (!empty($validated['diskon_id']) && empty($validated['member_id'])) {
            return back()->withErrors(['diskon_id' => 'Diskon hanya dapat digunakan oleh member.'])->withInput();
        }

        // Calculate total first to validate minimum purchase
        $totalHarga = 0;
        $items = $validated['items'];
        
        foreach ($items as $item) {
            $produk = Produk::findOrFail($item['produk_id']);
            $hargaTotal = $item['jumlah'] * $produk->harga_jual;
            $totalHarga += $hargaTotal;
        }

        if (!empty($validated['diskon_id'])) {
            $diskon = Diskon::findOrFail($validated['diskon_id']);
            if (!$diskon->canApply($totalHarga)) {
                return back()->withErrors(['diskon_id' => "Diskon '{$diskon->nama_diskon}' memerlukan minimum belanja Rp" . number_format($diskon->minimum_belanja, 0, ',', '.')])->withInput();
            }
        }

        $oldItems = $transaksi->detailTransaksis;
        foreach ($oldItems as $item) {
            $item->produk->increment('stok', $item->jumlah);
        }

        $transaksi->detailTransaksis()->delete();

        foreach ($items as $item) {
            $produk = Produk::findOrFail($item['produk_id']);

            if ($produk->stok < $item['jumlah']) {
                return back()->withErrors(['items' => "Stok {$produk->nama_produk} tidak cukup."]);
            }

            $hargaTotal = $item['jumlah'] * $produk->harga_jual;

            DetailTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'produk_id' => $item['produk_id'],
                'jumlah' => $item['jumlah'],
                'harga_satuan' => $produk->harga_jual,
                'harga_total' => $hargaTotal
            ]);

            $produk->decrement('stok', $item['jumlah']);
        }

        $transaksi->update([
            'tanggal_transaksi' => $validated['tanggal_transaksi'],
            'member_id' => $validated['member_id'],
            'diskon_id' => !empty($validated['member_id']) ? $validated['diskon_id'] : null,
            'total_harga' => $totalHarga,
            'jumlah_uang' => $validated['jumlah_uang']
        ]);

        if ($validated['diskon_id']) {
            $diskon = Diskon::find($validated['diskon_id']);
            $totalDiskon = ($totalHarga * $diskon->persentase_diskon) / 100;
            $transaksi->total_diskon = $totalDiskon;
        } else {
            $transaksi->total_diskon = 0;
        }

        $transaksi->total_bayar = $transaksi->total_harga - $transaksi->total_diskon;
        $transaksi->kembalian = $validated['jumlah_uang'] - $transaksi->total_bayar;
        $transaksi->save();

        $this->buatStruk($transaksi);

        return redirect()->route('kasir.transaksi.show', $transaksi)->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function history()
    {
        $query = Transaksi::where('user_id', Auth::id())
            ->with('member', 'diskon');

        if (request('date')) {
            $query->whereDate('tanggal_transaksi', request('date'));
        }

        $transaksis = $query->orderBy('tanggal_transaksi', 'desc')
            ->paginate(20);

        return view('kasir.transaksi.history', compact('transaksis'));
    }

    public function printStruk(Transaksi $transaksi)
    {
        $this->authorize('view', $transaksi);
        $transaksi->load('detailTransaksis.produk', 'member', 'diskon', 'struk');

        return view('kasir.transaksi.print-struk', compact('transaksi'));
    }

    private function buatStruk(Transaksi $transaksi)
    {
        $transaksi->load('detailTransaksis.produk', 'member', 'diskon');

        $isiStruk = "========== KASIR KITA ==========\n";
        $isiStruk .= "Tanggal: " . $transaksi->tanggal_transaksi->format('d-m-Y H:i') . "\n";
        $isiStruk .= "Kasir: " . $transaksi->user->username . "\n";
        
        if ($transaksi->member) {
            $isiStruk .= "Member: " . $transaksi->member->nama_member . "\n";
        }
        
        $isiStruk .= "\n--- DETAIL PEMBELIAN ---\n";
        
        foreach ($transaksi->detailTransaksis as $detail) {
            $isiStruk .= $detail->produk->nama_produk . "\n";
            $isiStruk .= "  " . $detail->jumlah . " x Rp" . number_format($detail->harga_satuan, 2, ',', '.') . "\n";
            $isiStruk .= "  Subtotal: Rp" . number_format($detail->harga_total, 2, ',', '.') . "\n";
        }

        $isiStruk .= "\n--- RINGKASAN ---\n";
        $isiStruk .= "Total Harga: Rp" . number_format($transaksi->total_harga, 2, ',', '.') . "\n";
        
        if ($transaksi->diskon) {
            $isiStruk .= "Diskon (" . $transaksi->diskon->persentase_diskon . "%): -Rp" . number_format($transaksi->total_diskon, 2, ',', '.') . "\n";
        }
        
        $isiStruk .= "Total Bayar: Rp" . number_format($transaksi->total_bayar, 2, ',', '.') . "\n";
        $isiStruk .= "Uang: Rp" . number_format($transaksi->jumlah_uang, 2, ',', '.') . "\n";
        $isiStruk .= "Kembalian: Rp" . number_format($transaksi->kembalian, 2, ',', '.') . "\n";
        $isiStruk .= "==============================\n";
        $isiStruk .= "Terima kasih telah berbelanja!\n";

        Struk::updateOrCreate(
            ['transaksi_id' => $transaksi->id],
            ['isi_struk' => $isiStruk]
        );
    }
}
