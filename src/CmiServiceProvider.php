<?php

namespace Alouspike\CmiPayment;

use Alouspike\CmiPayment\Console\CmiTestCommand;
use Illuminate\Support\ServiceProvider;

class CmiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/cmi.php', 'cmi');

        $this->app->bind(CmiClient::class, function () {
            return new CmiClient();
        });
    }

    public function boot(): void
    {
        // Publish config
        $this->publishes([
            __DIR__ . '/../config/cmi.php' => config_path('cmi.php'),
        ], 'cmi-config');

        // Publish migrations
        $this->publishes([
            __DIR__ . '/../database/migrations' => database_path('migrations'),
        ], 'cmi-migrations');

        // Load migrations
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        // Load views
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'cmi');

        // Publish views
        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/cmi'),
        ], 'cmi-views');

        // Load routes
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        // Register commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                CmiTestCommand::class,
            ]);
        }
    }
}
