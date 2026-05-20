<?php

namespace BinarySolutions\TestDataBlueprints\Fluent\Steps;

/**
 * Executes a factory ->create() call, persisting records to the database.
 * Used by Blueprint::create().
 */
final class StepCreateFactory extends StepFactory
{
    protected function factoryMethod(): string
    {
        return 'create';
    }
}
