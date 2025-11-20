<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan</title>
    <style>
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size:12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background: #f9fafb; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Keuangan</h2>
    <p>Periode: {{ $dari->format('d-m-Y') }} s/d {{ $sampai->format('d-m-Y') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nomor</th>
                <th>Total Harga</th>
                <th>Diskon</th>
                <th>Total Bayar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksis as $index => $t)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $t->tanggal_transaksi->format('d-m-Y') }}</td>
                    <td>#{{ str_pad($t->id, 6, '0', STR_PAD_LEFT) }}</td>
                    <td>Rp{{ number_format($t->total_harga, 0, ',', '.') }}</td>
                    <td>Rp{{ number_format($t->total_diskon, 0, ',', '.') }}</td>
                    <td>Rp{{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
