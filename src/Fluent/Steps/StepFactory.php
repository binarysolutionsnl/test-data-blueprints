<?php

namespace BinarySolutions\TestDataBlueprints\Fluent\Steps;

use BinarySolutions\TestDataBlueprints\Runtime\BlueprintContext;
use BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult;
use BinarySolutions\TestDataBlueprints\Support\RefResolver;
use InvalidArgumentException;

/**
 * Shared logic for ->create() and ->make() steps.
 * Drives Eloquent factory calls without double-applying state.
 *
 * @internal
 */
abstract class StepFactory implements Step
{
    /**
     * @param object|callable $factory  Eloquent factory instance or callable
     * @param array<string,mixed> $state
     */
    public function __construct(
        /** @var object|callable */
        protected readonly mixed $factory,
        protected readonly string $as,
        protected readonly ?int $count = null,
        protected readonly array $state = [],
        protected readonly mixed $for = null,
    ) {}

    abstract protected function factoryMethod(): string;

    public function execute(BlueprintContext $ctx, BlueprintResult $result): void
    {
        $factory = $this->factory;
        $for     = RefResolver::resolve($this->for, $result);
        $state   = RefResolver::resolve($this->state, $result);

        if (is_callable($factory)) {
            $created = $factory($ctx, $result, $state, $for, $this->count);
            $result->put($this->as, $created);
            return;
        }

        if ($this->count !== null && method_exists($factory, 'count')) {
            $factory = $factory->count($this->count);
        }

        // Apply state once via ->state() — do NOT also pass it to create()/make()
        if (!empty($state) && method_exists($factory, 'state')) {
            $factory = $factory->state($state);
        }

        if ($for !== null && method_exists($factory, 'for')) {
            $factory = $factory->for($for);
        }

        $method = $this->factoryMethod();

        if (! method_exists($factory, $method)) {
            throw new InvalidArgumentException(
                "Factory must implement {$method}() or be a callable. Got: " . get_class($factory)
            );
        }

        $result->put($this->as, $factory->{$method}());
    }
}
