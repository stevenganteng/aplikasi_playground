<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Hanya Superadmin yang boleh melihat daftar trashed (Owner tidak punya akses).
        Gate::define('viewTrashedPlayground', fn ($user) => $user->isSuperadmin());
        Gate::define('viewTrashedUser', fn ($user) => $user->isSuperadmin());
    }
}
