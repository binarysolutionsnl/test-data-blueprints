<?php

namespace BinarySolutions\TestDataBlueprints;

use BinarySolutions\TestDataBlueprints\Console\ListBlueprintsCommand;
use BinarySolutions\TestDataBlueprints\Console\MakeBlueprintCommand;
use BinarySolutions\TestDataBlueprints\Console\RunBlueprintCommand;
use BinarySolutions\TestDataBlueprints\Contracts\BlueprintRepository;
use BinarySolutions\TestDataBlueprints\Repository\FileBlueprintRepository;
use BinarySolutions\TestDataBlueprints\Snapshots\SnapshotManager;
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

        $this->app->singleton(SnapshotManager::class, function ($app) {
            return new SnapshotManager($app->make(BlueprintEngine::class));
        });

        $this->app->alias(BlueprintEngine::class, 'test-data-blueprints.engine');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/test-data-blueprints.php' => config_path('test-data-blueprints.php'),
        ], 'test-data-blueprints-config');

        if ($this->app->runningInConsole()) {
            // Guard commands so they are never accidentally available in production.
            // The package is intended as a --dev dependency and should not be
            // installed in production; this is a belt-and-braces safeguard.
            if ($this->app->environment('local', 'testing') || $this->app->runningUnitTests()) {
                $this->commands([
                    ListBlueprintsCommand::class,
                    RunBlueprintCommand::class,
                    MakeBlueprintCommand::class,
                ]);
            }
        }
    }
}
