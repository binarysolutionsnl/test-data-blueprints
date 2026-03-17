<?php

namespace BinarySolutions\TestDataBlueprints\Support;

use BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use InvalidArgumentException;

final class RefResolver
{
    public static function resolve(mixed $value, BlueprintResult $result): mixed
    {
        if (is_string($value) && str_starts_with($value, '@')) {
            return self::resolveToken($value, $result);
        }

        if (is_array($value)) {
            foreach ($value as $k => $v) {
                $value[$k] = self::resolve($v, $result);
            }
            return $value;
        }

        return $value;
    }

    private static function resolveToken(string $token, BlueprintResult $result): mixed
    {
        $token = ltrim($token, '@');
        if ($token === '') {
            throw new InvalidArgumentException("Invalid ref token '@'.");
        }

        $token = preg_replace('/\[(\d+)\]/', '.$1', $token) ?? $token;

        $parts = explode('.', $token);
        $refKey = array_shift($parts);

        if ($refKey === null || $refKey === '') {
            throw new InvalidArgumentException("Invalid ref token.");
        }

        $ref = $result->get($refKey);

        if (count($parts) === 0) {
            return $ref;
        }

        $path = implode('.', $parts);

        if ($ref instanceof Collection) {
            return Arr::get($ref->toArray(), $path);
        }

        if (is_array($ref)) {
            return Arr::get($ref, $path);
        }

        try {
            $cur = $ref;
            foreach ($parts as $p) {
                if (is_array($cur)) {
                    $cur = $cur[$p] ?? null;
                } elseif ($cur instanceof Collection) {
                    $cur = $cur->get((int) $p);
                } elseif (is_object($cur)) {
                    $cur = $cur->{$p} ?? null;
                } else {
                    return null;
                }
            }
            return $cur;
        } catch (\Throwable) {
            if (is_object($ref) && method_exists($ref, 'toArray')) {
                return Arr::get($ref->toArray(), $path);
            }
            return null;
        }
    }
}
