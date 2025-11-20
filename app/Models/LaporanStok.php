<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanStok extends Model
{
    protected $table = 'laporan_stoks';
    protected $fillable = ['tanggal_laporan', 'produk_id', 'jumlah_stok'];

    protected $casts = [
        'tanggal_laporan' => 'date'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
