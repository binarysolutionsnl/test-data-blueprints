<?php

namespace BinarySolutions\TestDataBlueprints\Contracts;

use BinarySolutions\TestDataBlueprints\Runtime\BlueprintContext;
use BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult;

interface Blueprint
{
    public function name(): string;

    public function run(BlueprintContext $ctx): BlueprintResult;
}
