<?php

namespace BinarySolutions\TestDataBlueprints\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult run(\Illuminate\Contracts\Container\Container $container, string $blueprintName, array $params = [])
 * @method static array<string, \BinarySolutions\TestDataBlueprints\Contracts\Blueprint> list()
 *
 * @see \BinarySolutions\TestDataBlueprints\BlueprintEngine
 */
final class Blueprints extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'test-data-blueprints.engine';
    }
}
