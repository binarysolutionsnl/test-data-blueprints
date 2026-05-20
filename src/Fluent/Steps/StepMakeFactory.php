<?php

namespace BinarySolutions\TestDataBlueprints\Fluent\Steps;

/**
 * Executes a factory ->make() call, building model instances without
 * touching the database. Use this for unit tests and any scenario that
 * does not require persisted records.
 * Used by Blueprint::make().
 */
final class StepMakeFactory extends StepFactory
{
    protected function factoryMethod(): string
    {
        return 'make';
    }
}
