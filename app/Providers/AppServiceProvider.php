<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Gate untuk Super Admin
        Gate::define('super_admin', function (User $user) {
            return $user->isSuperAdmin();
        });

        // Gate untuk Admin ke atas
        Gate::define('admin', function (User $user) {
            return $user->hasRole(['admin', 'super_admin']);
        });

        Gate::define('customer', function (User $user) {
            return $user->hasRole('customer');
        });
    }
}