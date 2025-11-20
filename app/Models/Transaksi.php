<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';
    protected $fillable = [
        'user_id',
        'tanggal_transaksi',
        'member_id',
        'diskon_id',
        'total_harga',
        'total_diskon',
        'total_bayar',
        'jumlah_uang',
        'kembalian',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function diskon()
    {
        return $this->belongsTo(Diskon::class);
    }

    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function struk()
    {
        return $this->hasOne(Struk::class);
    }

    public function canEdit()
    {
        // return true/false sesuai kebutuhan baru tanpa is_finalized
        return true;
    }

    public function hitungTotal()
    {
        $this->total_harga = $this->detailTransaksis()->sum('harga_total');
        
        if ($this->diskon_id) {
            $diskon = $this->diskon;
            $this->total_diskon = ($this->total_harga * $diskon->persentase_diskon) / 100;
        } else {
            $this->total_diskon = 0;
        }

        $this->total_bayar = $this->total_harga - $this->total_diskon;
        $this->kembalian = $this->jumlah_uang - $this->total_bayar;

        return $this;
    }
}
