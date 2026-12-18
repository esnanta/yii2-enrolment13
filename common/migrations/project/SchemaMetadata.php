<?php

namespace common\migrations\project;

/** Normalize equivalent MySQL-family metadata without relaxing schema contracts. */
final class SchemaMetadata
{
    public static function type(string $type): string
    {
        $type = strtolower(trim($type));
        // Integer display widths do not change storage capacity. Preserve tinyint(1)
        // because Yii interprets that spelling as a boolean, and preserve all modifiers.
        if (preg_match('/^tinyint\(1\)(?: |$)/', $type) || str_contains($type, 'zerofill')) {
            return $type;
        }
        return preg_replace('/^(tinyint|smallint|mediumint|int|bigint)\(\d+\)(?= |$)/', '$1', $type);
    }

    public static function sameType(string $actual, string $expected): bool
    {
        return self::type($actual) === self::type($expected);
    }

    public static function foreignKeyAction(string $action): string
    {
        // InnoDB enforces both actions immediately, on both MySQL and MariaDB.
        return $action === 'NO ACTION' ? 'RESTRICT' : $action;
    }

    public static function sameForeignKeyAction(string $actual, string $expected): bool
    {
        return self::foreignKeyAction($actual) === self::foreignKeyAction($expected);
    }

    public static function matchesDefault($actual, bool $zero, bool $nullable): bool
    {
        if ($zero) {
            return $actual === 0 || $actual === '0';
        }

        // MariaDB reports SQL NULL as the unquoted string NULL in some metadata.
        // A literal string default is quoted and must not be treated as SQL NULL.
        return $actual === null || ($nullable && $actual === 'NULL');
    }
}
