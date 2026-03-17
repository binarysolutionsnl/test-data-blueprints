<?php

namespace BinarySolutions\TestDataBlueprints\Support;

final class NameNormalizer
{
    public static function toFileBase(string $input): string
    {
        $s = trim($input);
        $s = preg_replace('/([a-z])([A-Z])/', '$1_$2', $s) ?? $s;
        $s = preg_replace('/[^A-Za-z0-9]+/', '_', $s) ?? $s;
        return strtolower(trim($s, '_'));
    }

    public static function toBlueprintName(string $input): string
    {
        return str_replace('_', '-', self::toFileBase($input));
    }
}
