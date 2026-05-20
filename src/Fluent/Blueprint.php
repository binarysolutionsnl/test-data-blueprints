<?php

namespace BinarySolutions\TestDataBlueprints\Fluent;

use BinarySolutions\TestDataBlueprints\BlueprintEngine;
use BinarySolutions\TestDataBlueprints\Contracts\Blueprint as BlueprintContract;
use BinarySolutions\TestDataBlueprints\Fluent\Steps\Step;
use BinarySolutions\TestDataBlueprints\Fluent\Steps\StepCallback;
use BinarySolutions\TestDataBlueprints\Fluent\Steps\StepCreateFactory;
use BinarySolutions\TestDataBlueprints\Fluent\Steps\StepMakeFactory;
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

    /**
     * Cache this blueprint's result in-process so subsequent calls with the
     * same parameters return the same BlueprintResult without re-running steps.
     *
     * ⚠ Do NOT use ->snapshot() when your blueprint writes to the database and
     * your test suite uses RefreshDatabase. The snapshot cache outlives the
     * database transaction, so cached model instances will point to rolled-back
     * rows in later tests. Only use ->snapshot() for in-memory blueprints (those
     * that rely solely on ->tap() or ->make()).
     */
    public function snapshot(bool $enabled = true): self
    {
        $this->snapshot = $enabled;
        return $this;
    }

    public function isSnapshot(): bool
    {
        return $this->snapshot;
    }

    /**
     * Import all refs from another blueprint before running this blueprint's
     * own steps. The dependency's refs are available as @ref tokens in
     * subsequent steps. If a key collision occurs, the existing value wins.
     */
    public function use(string $blueprintName): self
    {
        $this->uses[] = $blueprintName;
        return $this;
    }

    /**
     * Freeze Carbon's "test now" to the given date/time for the duration of
     * this blueprint's run, then restore the previous value. Useful for
     * testing time-sensitive domain logic (subscription expiry, audit timestamps).
     */
    public function at(string|Carbon $date): self
    {
        $this->time = $date instanceof Carbon ? $date : Carbon::parse($date);
        return $this;
    }

    /**
     * Add a step that calls factory->create(), persisting records to the database.
     *
     * @param object|callable $factory  An Eloquent factory instance or a callable
     *                                   with signature: fn($ctx, $result, $state, $for, $count)
     * @param string          $as       Ref name under which the created record(s) are stored
     * @param int|null        $count    Passed to factory->count() when set
     * @param array           $state    Additional attribute overrides, passed to factory->state()
     * @param mixed           $for      Model instance, factory, or @ref token for factory->for()
     */
    public function create(
        object|callable $factory,
        string $as,
        ?int $count = null,
        array $state = [],
        mixed $for = null,
    ): self {
        $this->steps[] = new StepCreateFactory(
            factory: $factory,
            as: $as,
            count: $count,
            state: $state,
            for: $for,
        );
        return $this;
    }

    /**
     * Add a step that calls factory->make(), building model instances without
     * persisting to the database. Ideal for unit tests that do not need a DB.
     *
     * @param object|callable $factory  An Eloquent factory instance or a callable
     * @param string          $as       Ref name under which the built record(s) are stored
     * @param int|null        $count    Passed to factory->count() when set
     * @param array           $state    Additional attribute overrides, passed to factory->state()
     * @param mixed           $for      Model instance, factory, or @ref token for factory->for()
     */
    public function make(
        object|callable $factory,
        string $as,
        ?int $count = null,
        array $state = [],
        mixed $for = null,
    ): self {
        $this->steps[] = new StepMakeFactory(
            factory: $factory,
            as: $as,
            count: $count,
            state: $state,
            for: $for,
        );
        return $this;
    }

    /**
     * Add a free-form step via a callable.
     * The callable receives (BlueprintContext $ctx, BlueprintResult $result)
     * and its return value is stored under $as (if provided).
     *
     * Use this for custom logic that cannot be expressed as a factory call:
     * pivots, computed values, API stubs, or plain objects for unit tests.
     */
    public function tap(callable $fn, ?string $as = null): self
    {
        $this->steps[] = new StepCallback($fn, $as);
        return $this;
    }

    public function run(BlueprintContext $ctx): BlueprintResult
    {
        $result = BlueprintResult::from();

        $previous = null;
        if ($this->time !== null) {
            $previous = Carbon::getTestNow();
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
                Carbon::setTestNow($previous);
            }
        }
    }
}
