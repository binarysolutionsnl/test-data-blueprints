<?php

namespace BinarySolutions\TestDataBlueprints\Repository;

use BinarySolutions\TestDataBlueprints\Contracts\Blueprint;
use BinarySolutions\TestDataBlueprints\Contracts\BlueprintRepository;
use InvalidArgumentException;
use RuntimeException;

final class FileBlueprintRepository implements BlueprintRepository
{
    /** @var array<string, Blueprint>|null */
    private ?array $cache = null;

    public function __construct(
        private readonly array $paths,
        private readonly array $patterns,
        private readonly bool $cacheInMemory = true,
    ) {}

    public function all(): array
    {
        if ($this->cacheInMemory && $this->cache !== null) {
            return $this->cache;
        }

        $blueprints = [];

        foreach ($this->paths as $path) {
            foreach ($this->patterns as $pattern) {
                $glob = rtrim($path, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $pattern;

                foreach ((array) glob($glob) as $file) {
                    $loaded = require $file;

                    if ($loaded instanceof Blueprint) {
                        $blueprints[$loaded->name()] = $loaded;
                        continue;
                    }

                    throw new RuntimeException("Blueprint file must return an instance of " . Blueprint::class . ": {$file}");
                }
            }
        }

        ksort($blueprints);

        if ($this->cacheInMemory) {
            $this->cache = $blueprints;
        }

        return $blueprints;
    }

    public function get(string $name): Blueprint
    {
        $all = $this->all();

        if (! isset($all[$name])) {
            $available = implode(', ', array_keys($all));
            throw new InvalidArgumentException("Unknown blueprint '{$name}'. Available: {$available}");
        }

        return $all[$name];
    }
}
