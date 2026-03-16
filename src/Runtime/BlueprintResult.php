<?php

namespace BinarySolutions\TestDataBlueprints\Runtime;

use InvalidArgumentException;

final class BlueprintResult
{
    /** @var array<string,mixed> */
    private array $refs = [];

    /** @param array<string,mixed> $refs */
    public static function from(array $refs = []): self
    {
        $self = new self();
        foreach ($refs as $k => $v) {
            $self->put($k, $v);
        }
        return $self;
    }

    public function put(string $key, mixed $value): void
    {
        $this->refs[$key] = $value;
    }

    public function get(string $key): mixed
    {
        if (! array_key_exists($key, $this->refs)) {
            $available = implode(', ', array_keys($this->refs));
            throw new InvalidArgumentException("Unknown ref '{$key}'. Available: {$available}");
        }
        return $this->refs[$key];
    }

    /** @return array<string,mixed> */
    public function all(): array
    {
        return $this->refs;
    }
}
