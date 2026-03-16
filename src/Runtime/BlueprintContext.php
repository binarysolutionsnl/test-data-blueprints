<?php

namespace BinarySolutions\TestDataBlueprints\Runtime;

use Illuminate\Contracts\Container\Container;

final class BlueprintContext
{
    /**
     * @param array<string,mixed> $params user-supplied scenario params
     */
    public function __construct(
        public readonly Container $container,
        public readonly array $params = [],
    ) {}

    public function param(string $key, mixed $default = null): mixed
    {
        return $this->params[$key] ?? $default;
    }
}
