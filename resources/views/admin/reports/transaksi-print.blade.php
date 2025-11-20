<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', monospace;
            background-color: #f5f5f5;
            padding: 20px;
        }

        .struk-container {
            max-width: 400px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border: 1px solid #ddd;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .header {
            text-align: center;
            border-bottom: 2px dashed #333;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .header h1 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 12px;
            color: #666;
            margin: 3px 0;
        }

        .info-section {
            font-size: 12px;
            margin-bottom: 15px;
            border-bottom: 2px dashed #333;
            padding-bottom: 10px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }

        .label {
            color: #666;
        }

        .items-section {
            margin-bottom: 15px;
            border-bottom: 2px dashed #333;
            padding-bottom: 10px;
        }

        .item {
            font-size: 12px;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid #eee;
        }

        .item:last-child {
            border-bottom: none;
        }

        .item-name {
            font-weight: bold;
            display: flex;
            justify-content: space-between;
        }

        .item-qty {
            font-size: 11px;
            color: #666;
            display: flex;
            justify-content: space-between;
        }

        .summary-section {
            font-size: 12px;
            margin-bottom: 15px;
            border-bottom: 2px dashed #333;
            padding-bottom: 10px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }

        .total {
            font-weight: bold;
            font-size: 14px;
            margin-top: 8px;
        }

        .discount {
            color: #d32f2f;
        }

        .footer {
            text-align: center;
            font-size: 11px;
            color: #666;
            margin-top: 15px;
        }

        .thank-you {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 13px;
        }

        .divider {
            border-bottom: 2px dashed #333;
            margin: 10px 0;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .struk-container {
                box-shadow: none;
                border: none;
                max-width: 80mm;
                margin: 0;
            }

            .print-button {
                display: none;
            }
        }

        .print-button {
            display: block;
            text-align: center;
            margin-top: 20px;
            padding: 10px;
        }

        .print-button button {
            background-color: #2196F3;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .print-button button:hover {
            background-color: #1976D2;
        }
    </style>
</head>
<body>
    <div class="struk-container">
        <!-- Header -->
        <div class="header">
            <h1>KASIR KITA</h1>
            <p>Toko Kasir Digital</p>
            <p style="font-size: 10px; margin-top: 5px;">Struk Pembayaran</p>
        </div>

        <!-- Info Transaksi -->
        <div class="info-section">
            <div class="info-row">
                <span class="label">No. Transaksi:</span>
                <span>#{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="info-row">
                <span class="label">Tanggal:</span>
                <span>{{ $transaksi->tanggal_transaksi->format('d/m/Y H:i') }}</span>
            </div>
            <div class="info-row">
                <span class="label">Kasir:</span>
                <span>{{ $transaksi->user->username ?? '-' }}</span>
            </div>
            @if ($transaksi->member)
                <div class="info-row">
                    <span class="label">Member:</span>
                    <span>{{ $transaksi->member->nomor_member }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Nama:</span>
                    <span>{{ $transaksi->member->nama_member }}</span>
                </div>
            @endif
        </div>

        <!-- Items -->
        <div class="items-section">
            @foreach ($transaksi->detailTransaksis as $detail)
                <div class="item">
                    <div class="item-name">
                        <span>{{ $detail->produk->nama_produk }}</span>
                        <span>Rp{{ number_format($detail->harga_total, 0, ',', '.') }}</span>
                    </div>
                    <div class="item-qty">
                        <span>{{ $detail->jumlah }}x Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Summary -->
        <div class="summary-section">
            <div class="summary-row">
                <span>Total Harga:</span>
                <span>Rp{{ number_format($transaksi->total_harga ?? 0, 0, ',', '.') }}</span>
            </div>
            @if ($transaksi->diskon)
                <div class="summary-row discount">
                    <span>Diskon {{ $transaksi->diskon->persentase_diskon }}%:</span>
                    <span>- Rp{{ number_format($transaksi->total_diskon ?? 0, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="divider"></div>
            <div class="summary-row total">
                <span>Total Bayar:</span>
                <span>Rp{{ number_format($transaksi->total_bayar ?? 0, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span>Uang Diterima:</span>
                <span>Rp{{ number_format($transaksi->jumlah_uang ?? 0, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row total" style="color: #4CAF50;">
                <span>Kembalian:</span>
                <span>Rp{{ number_format($transaksi->kembalian ?? 0, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Status -->
        <div style="text-align: center; font-size: 11px; margin-bottom: 10px;">
            @if($transaksi->is_finalized)
                <span style="background: #4CAF50; color: white; padding: 3px 8px; border-radius: 3px;">
                    ✓ SELESAI
                </span>
            @else
                <span style="background: #FFC107; color: white; padding: 3px 8px; border-radius: 3px;">
                    PENDING
                </span>
            @endif
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="thank-you">Terima Kasih!</div>
            <p>{{ now()->format('d/m/Y H:i:s') }}</p>
            <p style="margin-top: 10px; font-size: 10px;">Harap simpan struk ini sebagai bukti pembayaran</p>
        </div>
    </div>

    <div class="print-button">
        <button onclick="window.print()">Cetak Struk</button>
    </div>
</body>
</html>