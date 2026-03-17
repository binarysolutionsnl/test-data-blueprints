<?php

namespace BinarySolutions\TestDataBlueprints\Snapshots;

use BinarySolutions\TestDataBlueprints\BlueprintEngine;
use BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult;
use Illuminate\Contracts\Container\Container;

final class SnapshotManager
{
    /** @var array<string, BlueprintResult> */
    private array $cache = [];

    public function __construct(private readonly BlueprintEngine $engine) {}

    /** @param array<string,mixed> $params */
    public function get(Container $container, string $name, array $params = []): BlueprintResult
    {
        $key = $name . ':' . md5(json_encode($params));

        if (isset($this->cache[$key])) {
            return $this->cache[$key];
        }

        $result = $this->engine->run($container, $name, $params);
        $this->cache[$key] = $result;

        return $result;
    }

    public function clear(): void
    {
        $this->cache = [];
    }
}
