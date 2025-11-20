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
        // Only admin can update transactions. Kasir role cannot edit transactions.
        return $user && $user->isAdmin();
    }
}
