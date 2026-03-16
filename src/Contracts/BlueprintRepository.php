<?php

namespace BinarySolutions\TestDataBlueprints\Contracts;

interface BlueprintRepository
{
    /** @return array<string, Blueprint> */
    public function all(): array;

    public function get(string $name): Blueprint;
}
