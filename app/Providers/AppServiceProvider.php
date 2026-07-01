<?php

namespace App\Providers;

use App\Models\Profile;
use App\Policies\ProfilePolicy;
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
        // Authorization policies
        Gate::policy(Profile::class, ProfilePolicy::class);

        // Gate khusus: hanya admin yang boleh akses panel Filament
        Gate::define('access-admin-panel', function ($user) {
            return $user->isAdmin();
        });
    }
}
