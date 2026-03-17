<?php

namespace BinarySolutions\TestDataBlueprints\Fluent;

use BinarySolutions\TestDataBlueprints\BlueprintEngine;
use BinarySolutions\TestDataBlueprints\Contracts\Blueprint as BlueprintContract;
use BinarySolutions\TestDataBlueprints\Fluent\Steps\Step;
use BinarySolutions\TestDataBlueprints\Fluent\Steps\StepCallback;
use BinarySolutions\TestDataBlueprints\Fluent\Steps\StepCreateFactory;
use BinarySolutions\TestDataBlueprints\Runtime\BlueprintContext;
use BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult;
use Illuminate\Support\Carbon;

final class Blueprint implements BlueprintContract
{
    /** @var list<Step> */
    private array $steps = [];

    /** @var list<string> */
    private array $uses = [];

    private bool $snapshot = false;

    private ?Carbon $time = null;

    private function __construct(private readonly string $name) {}

    public static function define(string $name): self
    {
        return new self($name);
    }

    public function name(): string
    {
        return $this->name;
    }

    public function snapshot(bool $enabled = true): self
    {
        $this->snapshot = $enabled;
        return $this;
    }

    public function isSnapshot(): bool
    {
        return $this->snapshot;
    }

    public function use(string $blueprintName): self
    {
        $this->uses[] = $blueprintName;
        return $this;
    }

    public function at(string|Carbon $date): self
    {
        $this->time = $date instanceof Carbon ? $date : Carbon::parse($date);
        return $this;
    }

    /** @param array<string,mixed> $state */
    public function create(object|callable $factory, string $as, ?int $count = null, array $state = [], mixed $for = null): self
    {
        $this->steps[] = new StepCreateFactory(factory: $factory, as: $as, count: $count, state: $state, for: $for);
        return $this;
    }

    public function tap(callable $fn, ?string $as = null): self
    {
        $this->steps[] = new StepCallback($fn, $as);
        return $this;
    }

    public function run(BlueprintContext $ctx): BlueprintResult
    {
        $result = BlueprintResult::from();

        $old = null;
        if ($this->time !== null) {
            $old = Carbon::getTestNow();
            Carbon::setTestNow($this->time);
        }

        try {
            if (!empty($this->uses)) {
                $engine = $ctx->container->make(BlueprintEngine::class);
                foreach ($this->uses as $dep) {
                    $depResult = $engine->run($ctx->container, $dep, $ctx->params);
                    $result->merge($depResult, overwrite: false);
                }
            }

            foreach ($this->steps as $step) {
                $step->execute($ctx, $result);
            }

            return $result;
        } finally {
            if ($this->time !== null) {
                Carbon::setTestNow($old);
            }
        }
    }
}
