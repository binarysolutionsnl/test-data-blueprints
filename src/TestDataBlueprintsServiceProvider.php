<?php

namespace BinarySolutions\TestDataBlueprints;

use BinarySolutions\TestDataBlueprints\Console\ListBlueprintsCommand;
use BinarySolutions\TestDataBlueprints\Console\RunBlueprintCommand;
use BinarySolutions\TestDataBlueprints\Contracts\BlueprintRepository;
use BinarySolutions\TestDataBlueprints\Repository\FileBlueprintRepository;
use Illuminate\Support\ServiceProvider;

final class TestDataBlueprintsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/test-data-blueprints.php', 'test-data-blueprints');

        $this->app->singleton(BlueprintRepository::class, function () {
            return new FileBlueprintRepository(
                config('test-data-blueprints.paths', []),
                config('test-data-blueprints.patterns', ['*.php']),
                (bool) config('test-data-blueprints.cache_in_memory', true),
            );
        });

        $this->app->singleton(BlueprintEngine::class, function ($app) {
            return new BlueprintEngine($app->make(BlueprintRepository::class));
        });

        $this->app->alias(BlueprintEngine::class, 'test-data-blueprints.engine');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/test-data-blueprints.php' => config_path('test-data-blueprints.php'),
        ], 'test-data-blueprints-config');

        if ($this->app->runningInConsole()) {
            $this->commands([
                ListBlueprintsCommand::class,
                RunBlueprintCommand::class,
            ]);
        }
    }
}
