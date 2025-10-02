<?php

namespace DiegoCopat\LaravelRealtimeStarter;

use DiegoCopat\LaravelRealtimeStarter\Commands\InstallCommand;
use DiegoCopat\LaravelRealtimeStarter\Commands\MakeCrudCommand;
use DiegoCopat\LaravelRealtimeStarter\Commands\MakeFeatureCommand;
use DiegoCopat\LaravelRealtimeStarter\Commands\MakeServiceCommand;
use DiegoCopat\LaravelRealtimeStarter\Commands\MakeRepositoryCommand;
use Illuminate\Support\ServiceProvider;

class RealtimeStarterServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Merge configurazioni
        $this->mergeConfigFrom(
            __DIR__.'/../config/realtime-starter.php',
            'realtime-starter'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Registra comandi
        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallCommand::class,
                MakeCrudCommand::class,
                MakeFeatureCommand::class,
                MakeServiceCommand::class,
                MakeRepositoryCommand::class,
            ]);

            // Pubblica configurazione
            $this->publishes([
                __DIR__.'/../config/realtime-starter.php' => config_path('realtime-starter.php'),
            ], 'realtime-starter-config');

            // Pubblica assets
            $this->publishes([
                __DIR__.'/../resources/js' => resource_path('js'),
                __DIR__.'/../resources/css' => resource_path('css'),
            ], 'realtime-starter-assets');

            // Pubblica stubs
            $this->publishes([
                __DIR__.'/Stubs' => base_path('stubs'),
            ], 'realtime-starter-stubs');
        }
    }
}