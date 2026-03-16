<?php

namespace BinarySolutions\TestDataBlueprints\Fluent\Steps;

use BinarySolutions\TestDataBlueprints\Runtime\BlueprintContext;
use BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult;

interface Step
{
    public function execute(BlueprintContext $ctx, BlueprintResult $result): void;
}
