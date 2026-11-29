<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use App\Enums\UserType;
use Illuminate\Pagination\Paginator;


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
        Gate::define('access-admin', function (User $user) {
            return $user->is_admin === true;
        });

        Gate::define('manage-listings', function (User $user) {
            return $user->hasAnyRole([UserType::Admin, UserType::Agent]);
        });

        Paginator::useBootstrapFive();
    }
}
