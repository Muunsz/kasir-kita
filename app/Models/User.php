<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['username', 'email', 'password', 'role'];
    protected $hidden = ['password'];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function isAdmin()
    {
        return $this->role === 'Admin';
    }

    public function isKasir()
    {
        return $this->role === 'Kasir';
    }
}
