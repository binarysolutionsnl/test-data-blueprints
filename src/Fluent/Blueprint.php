<?php

namespace BinarySolutions\TestDataBlueprints\Fluent;

use BinarySolutions\TestDataBlueprints\Contracts\Blueprint as BlueprintContract;
use BinarySolutions\TestDataBlueprints\Fluent\Steps\Step;
use BinarySolutions\TestDataBlueprints\Fluent\Steps\StepCreateFactory;
use BinarySolutions\TestDataBlueprints\Runtime\BlueprintContext;
use BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult;

final class Blueprint implements BlueprintContract
{
    /** @var list<Step> */
    private array $steps = [];

    private function __construct(private readonly string $name) {}

    public static function define(string $name): self
    {
        return new self($name);
    }

    public function name(): string
    {
        return $this->name;
    }

    /**
     * Create records via a Laravel Factory-like object.
     *
     * Supports:
     * - $factory->create()
     * - Optional: count(), state(), for()
     *
     * @param object|callable $factory
     */
    public function create(object|callable $factory, string $as, ?int $count = null, array $state = [], mixed $for = null): self
    {
        $this->steps[] = new StepCreateFactory(factory: $factory, as: $as, count: $count, state: $state, for: $for);
        return $this;
    }

    /**
     * Run an arbitrary callback step.
     *
     * Signature: fn(BlueprintContext $ctx, BlueprintResult $result): mixed
     */
    public function tap(callable $fn, ?string $as = null): self
    {
        $this->steps[] = new Steps\StepCallback($fn, $as);
        return $this;
    }

    public function run(BlueprintContext $ctx): BlueprintResult
    {
        $result = BlueprintResult::from();

        foreach ($this->steps as $step) {
            $step->execute($ctx, $result);
        }

        return $result;
    }
}
