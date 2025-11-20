<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanTransaksi extends Model
{
    protected $table = 'laporan_transaksis';
    protected $fillable = [
        'tanggal_laporan',
        'total_transaksi',
        'total_penjualan',
        'total_pendapatan',
        'is_finalized'
    ];

    protected $casts = [
        'tanggal_laporan' => 'date'
    ];
}
