<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use SoftDeletes;

    protected $fillable = ['nama_member', 'nomor_member', 'no_telepon'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($member) {
            if (!$member->nomor_member) {
                $lastMember = static::latest('id')->first();
                $nextNumber = ($lastMember ? $lastMember->id : 0) + 1;
                $member->nomor_member = 'MBR-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}
