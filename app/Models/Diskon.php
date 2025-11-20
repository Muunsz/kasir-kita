<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Diskon extends Model
{
    protected $table = 'diskons';
    protected $fillable = [
        'nama_diskon',
        'persentase_diskon',
        'minimum_belanja',
        'tanggal_mulai',
        'tanggal_berakhir'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_berakhir' => 'date'
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function scopeActive(Builder $query)
    {
        return $query->where('tanggal_berakhir', '>=', now()->toDateString());
    }

    public function isActive()
    {
        return $this->tanggal_berakhir >= now()->toDateString();
    }

    public function canApply($totalHarga)
    {
        if (!$this->isActive()) {
            return false;
        }
        return $totalHarga >= $this->minimum_belanja;
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->tanggal_berakhir) {
                $model->tanggal_berakhir = now()->addDays(30);
            }
        });
    }
}

