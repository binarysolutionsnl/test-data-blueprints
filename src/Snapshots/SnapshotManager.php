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

    /**
     * Return a (possibly cached) BlueprintResult.
     *
     * Results are keyed by blueprint name + a hash of the params array so that
     * the same blueprint called with different params produces distinct cached entries.
     *
     * @param  array<string, mixed>  $params
     */
    public function get(Container $container, string $name, array $params = []): BlueprintResult
    {
        $key = $name . ':' . md5(json_encode($params, JSON_THROW_ON_ERROR));

        if (isset($this->cache[$key])) {
            return $this->cache[$key];
        }

        $result = $this->engine->run($container, $name, $params);
        $this->cache[$key] = $result;

        return $result;
    }

    /**
     * Evict all cached results. Called automatically before each test by the
     * UsesBlueprints trait (unless $autoClearBlueprintSnapshots is false).
     */
    public function clear(): void
    {
        $this->cache = [];
    }

    /**
     * Evict the cached result for a specific blueprint name, optionally
     * scoped to a specific params signature.
     *
     * @param  array<string, mixed>|null  $params  When null, all entries for $name are cleared.
     */
    public function forget(string $name, ?array $params = null): void
    {
        if ($params !== null) {
            $key = $name . ':' . md5(json_encode($params, JSON_THROW_ON_ERROR));
            unset($this->cache[$key]);
            return;
        }

        // Clear all entries whose key starts with the blueprint name
        $prefix = $name . ':';
        foreach (array_keys($this->cache) as $key) {
            if (str_starts_with($key, $prefix)) {
                unset($this->cache[$key]);
            }
        }
    }
}
