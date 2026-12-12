<?php

namespace App\Providers;

use App\Enums\UserRole;
use App\Models\User;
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
        Gate::define('manage-users', static fn (User $user): bool => $user->hasRole(UserRole::Admin));

        Gate::define('manage-categories', static fn (User $user): bool => $user->hasRole([
            UserRole::Admin,
            UserRole::Moderator,
        ]));

        Gate::define('moderate-articles', static fn (User $user): bool => $user->hasRole([
            UserRole::Admin,
            UserRole::Moderator,
        ]));

        Gate::define('write-articles', static fn (User $user): bool => $user->hasRole([
            UserRole::Admin,
            UserRole::Moderator,
            UserRole::Laureate,
        ]));
    }
}
