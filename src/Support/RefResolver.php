<?php

namespace BinarySolutions\TestDataBlueprints\Support;

use BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult;
use Illuminate\Support\Arr;
use InvalidArgumentException;

final class RefResolver
{
    /**
     * Resolve values recursively.
     *
     * Rules:
     * - Strings starting with '@' are treated as ref tokens:
     *   '@company' -> ref 'company'
     *   '@company.id' -> ref 'company' then attribute/property path 'id'
     *
     * @param mixed $value
     * @return mixed
     */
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
        // '@ref' or '@ref.path.to.attr'
        $token = ltrim($token, '@');

        $parts = explode('.', $token);
        $refKey = array_shift($parts);

        if ($refKey === null || $refKey === '') {
            throw new InvalidArgumentException("Invalid ref token '@'.");
        }

        $ref = $result->get($refKey);

        if (count($parts) === 0) {
            return $ref;
        }

        $path = implode('.', $parts);

        // Arrays/Collections support via Arr::get
        if (is_array($ref)) {
            return Arr::get($ref, $path);
        }

        // Illuminate collections
        if (is_object($ref) && method_exists($ref, 'toArray')) {
            // Try property/attribute access first without forcing heavy conversions
            if (property_exists($ref, $parts[0] ?? '')) {
                return self::walkObject($ref, $parts);
            }

            // Eloquent model / generic objects often expose attributes via __get
            try {
                return self::walkObject($ref, $parts);
            } catch (\Throwable) {
                return Arr::get($ref->toArray(), $path);
            }
        }

        if (is_object($ref)) {
            return self::walkObject($ref, $parts);
        }

        // Scalar
        return null;
    }

    /**
     * @param object $obj
     * @param array<int,string> $parts
     */
    private static function walkObject(object $obj, array $parts): mixed
    {
        $cur = $obj;
        foreach ($parts as $p) {
            if (is_array($cur)) {
                $cur = $cur[$p] ?? null;
                continue;
            }
            if (is_object($cur)) {
                // property or magic __get
                $cur = $cur->{$p} ?? null;
                continue;
            }
            return null;
        }
        return $cur;
    }
}
