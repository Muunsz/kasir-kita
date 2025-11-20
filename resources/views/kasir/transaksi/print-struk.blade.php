<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi #{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        body { 
            font-family: 'Courier New', monospace; 
            max-width: 350px; 
            margin: auto; 
            padding: 20px 10px;
            line-height: 1.4;
        }
        .header { text-align: center; margin-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; }
        .header p { margin: 2px 0; font-size: 12px; color: #666; }
        .divider { border-top: 1px dashed #000; margin: 10px 0; }
        .section-title { font-weight: bold; margin-top: 10px; text-align: center; font-size: 12px; }
        table { width: 100%; font-size: 12px; margin-top: 5px; }
        td { padding: 3px 0; }
        .left { text-align: left; }
        .right { text-align: right; }
        .center { text-align: center; }
        .product-name { font-weight: bold; }
        .product-detail { font-size: 11px; color: #666; }
        .total-row { font-weight: bold; margin-top: 5px; }
        .summary { margin-top: 10px; }
        .summary-row { display: flex; justify-content: space-between; font-size: 12px; margin: 3px 0; }
        .summary-row.total { font-weight: bold; font-size: 14px; }
        .footer { text-align: center; margin-top: 10px; font-size: 11px; color: #666; }
        
        @media print {
            body { margin: 0; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>KASIR KITA</h2>
        <p>Point of Sale System</p>
    </div>

    <div class="divider"></div>

    <table>
        <tr>
            <td class="left">No. Struk:</td>
            <td class="right">#{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
            <td class="left">Tanggal:</td>
            <td class="right">{{ $transaksi->tanggal_transaksi->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <td class="left">Waktu:</td>
            <td class="right">{{ $transaksi->tanggal_transaksi->format('H:i:s') }}</td>
        </tr>
        <tr>
            <td class="left">Kasir:</td>
            <td class="right">{{ $transaksi->user->username }}</td>
        </tr>
        @if ($transaksi->member)
            <tr>
                <td class="left">Member:</td>
                <td class="right">{{ $transaksi->member->nama_member }}</td>
            </tr>
        @endif
    </table>

    <div class="divider"></div>
    <div class="section-title">DETAIL PEMBELIAN</div>
    <div class="divider"></div>

    @foreach ($transaksi->detailTransaksis as $detail)
        <div class="product-name">{{ $detail->produk->nama_produk }}</div>
        <div class="product-detail">{{ $detail->produk->kode_produk }}</div>
        <table>
            <tr>
                <td class="left">{{ $detail->jumlah }} x Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                <td class="right">Rp{{ number_format($detail->harga_total, 0, ',', '.') }}</td>
            </tr>
        </table>
    @endforeach

    <div class="divider"></div>
    <div class="section-title">RINGKASAN</div>
    <div class="divider"></div>

    <div class="summary">
        <div class="summary-row">
            <span>Total Harga</span>
            <span>Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
        </div>
        @if ($transaksi->diskon)
            <div class="summary-row">
                <span>Diskon ({{ $transaksi->diskon->persentase_diskon }}%)</span>
                <span>-Rp{{ number_format($transaksi->total_diskon, 0, ',', '.') }}</span>
            </div>
        @endif
        <div class="summary-row total">
            <span>Total Bayar</span>
            <span>Rp{{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span>Uang Diterima</span>
            <span>Rp{{ number_format($transaksi->jumlah_uang, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row total">
            <span>Kembalian</span>
            <span>Rp{{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="divider"></div>
    <div class="footer">
        <p>Terima Kasih Telah Berbelanja!</p>
        <p>Semoga Anda puas dengan layanan kami</p>
        <p style="margin-top: 10px; font-size: 10px;">Dicetak: {{ now()->format('d-m-Y H:i:s') }}</p>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
