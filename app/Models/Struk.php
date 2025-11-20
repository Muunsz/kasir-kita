<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Struk extends Model
{
    protected $table = 'struks';
    protected $fillable = ['transaksi_id', 'isi_struk'];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }
}
