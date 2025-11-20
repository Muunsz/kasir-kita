<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Transaksi;
use App\Policies\TransaksiPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Transaksi::class => TransaksiPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
