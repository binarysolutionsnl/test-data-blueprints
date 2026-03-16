<?php

namespace BinarySolutions\TestDataBlueprints\Tests;

use BinarySolutions\TestDataBlueprints\TestDataBlueprintsServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            TestDataBlueprintsServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('test-data-blueprints.paths', [__DIR__ . '/../blueprints']);
        $app['config']->set('test-data-blueprints.patterns', ['*.php']);
    }
}
