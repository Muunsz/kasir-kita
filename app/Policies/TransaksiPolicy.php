<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Transaksi;

class TransaksiPolicy
{
    public function view(User $user, Transaksi $transaksi): bool
    {
        return $user && ($user->id === $transaksi->user_id || $user->isAdmin());
    }

    public function update(User $user, Transaksi $transaksi): bool
    {
        // Admin can always update, kasir can only update their own finalized transactions
        return $user && ($user->isAdmin() || ($user->id === $transaksi->user_id && !$transaksi->is_finalized));
    }
}
