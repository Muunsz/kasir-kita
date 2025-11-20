<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'kode_produk',
        'nama_produk',
        'kategori_id',
        'stok',
        'harga_beli',
        'harga_jual'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($produk) {
            if (!$produk->kode_produk) {
                $lastProduk = static::latest('id')->first();
                $nextNumber = ($lastProduk ? $lastProduk->id : 0) + 1;
                $produk->kode_produk = 'PRD-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function laporanStoks()
    {
        return $this->hasMany(LaporanStok::class);
    }

    public function canDelete()
    {
        return $this->detailTransaksis()->count() === 0;
    }
}
