<?php

namespace BinarySolutions\TestDataBlueprints\Fluent\Steps;

use BinarySolutions\TestDataBlueprints\Runtime\BlueprintContext;
use BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult;
use BinarySolutions\TestDataBlueprints\Support\RefResolver;
use InvalidArgumentException;

final class StepCreateFactory implements Step
{
    /** @param object|callable $factory @param array<string,mixed> $state */
    public function __construct(
        private readonly object|callable $factory,
        private readonly string $as,
        private readonly ?int $count = null,
        private readonly array $state = [],
        private readonly mixed $for = null,
    ) {}

    public function execute(BlueprintContext $ctx, BlueprintResult $result): void
    {
        $factory = $this->factory;

        $for = RefResolver::resolve($this->for, $result);
        $state = RefResolver::resolve($this->state, $result);

        if (is_callable($factory)) {
            $created = $factory($ctx, $result, $state, $for, $this->count);
            $result->put($this->as, $created);
            return;
        }

        if ($this->count !== null && method_exists($factory, 'count')) {
            $factory = $factory->count($this->count);
        }

        if (!empty($state) && method_exists($factory, 'state')) {
            $factory = $factory->state($state);
        }

        if ($for !== null && method_exists($factory, 'for')) {
            $factory = $factory->for($for);
        }

        if (! method_exists($factory, 'create')) {
            throw new InvalidArgumentException("Factory must have a create() method or be a callable.");
        }

        $created = $factory->create(is_array($state) ? $state : []);
        $result->put($this->as, $created);
    }
}
