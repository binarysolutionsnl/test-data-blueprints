<?php

namespace BinarySolutions\TestDataBlueprints\Fluent\Steps;

use BinarySolutions\TestDataBlueprints\Runtime\BlueprintContext;
use BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult;

final class StepCallback implements Step
{
    public function __construct(
        private readonly callable $fn,
        private readonly ?string $as = null,
    ) {}

    public function execute(BlueprintContext $ctx, BlueprintResult $result): void
    {
        $value = ($this->fn)($ctx, $result);

        if ($this->as !== null) {
            $result->put($this->as, $value);
        }
    }
}
