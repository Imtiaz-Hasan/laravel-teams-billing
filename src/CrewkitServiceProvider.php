<?php

namespace Crewkit;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class CrewkitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/crewkit.php', 'crewkit');

        $this->app->singleton(Crewkit::class);
        $this->app->alias(Crewkit::class, 'crewkit');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        if (config('crewkit.billing.webhook.enabled')) {
            Route::group([
                'prefix' => config('crewkit.billing.webhook.prefix', 'crewkit'),
                'middleware' => config('crewkit.billing.webhook.middleware', ['api']),
            ], fn () => $this->loadRoutesFrom(__DIR__.'/../routes/billing.php'));
        }

        if ($this->app->runningInConsole()) {
            $this->publishes([__DIR__.'/../config/crewkit.php' => config_path('crewkit.php')], 'crewkit-config');
            $this->publishes([__DIR__.'/../database/migrations' => database_path('migrations')], 'crewkit-migrations');
        }
    }
}
