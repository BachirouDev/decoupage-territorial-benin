<?php

namespace BachirouDev\DecoupageTerritorial;

use BachirouDev\DecoupageTerritorial\Console\SeedCommand;
use Illuminate\Support\ServiceProvider;

class DecoupageTerritorialServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/decoupage-territorial.php', 'decoupage-territorial');
    }

    public function boot(): void
    {
        if (config('decoupage-territorial.run_migrations', true)) {
            $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        }

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/decoupage-territorial.php' => config_path('decoupage-territorial.php'),
            ], 'decoupage-territorial-config');

            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'decoupage-territorial-migrations');

            $this->commands([SeedCommand::class]);
        }
    }
}
