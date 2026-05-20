<?php

namespace BinarySolutions\TestDataBlueprints\Tests;

use BinarySolutions\TestDataBlueprints\TestDataBlueprintsServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [TestDataBlueprintsServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        // Point to the package's own bundled blueprints for self-tests.
        // In a real application this would be base_path('database/blueprints').
        $app['config']->set('test-data-blueprints.paths', [
            dirname(__DIR__) . '/blueprints',
        ]);
        $app['config']->set('test-data-blueprints.patterns', ['*.php']);

        // Run in testing environment so commands are registered
        $app['env'] = 'testing';
    }
}
