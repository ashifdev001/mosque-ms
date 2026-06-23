<?php

namespace App\Providers;

use App\Listeners\StorePushToken;
use App\Models\User;
use App\Support\Tenancy;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Native\Mobile\Events\PushNotification\TokenGenerated;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // One tenant context per request.
        $this->app->singleton(Tenancy::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Super-admins bypass every authorization check (including the
        // per-mosque Filament resource gates) regardless of team context.
        Gate::before(function (User $user, string $ability) {
            return $user->is_super_admin ? true : null;
        });

        // Capture device push tokens reported by the NativePHP mobile client.
        Event::listen(TokenGenerated::class, StorePushToken::class);
    }
}
