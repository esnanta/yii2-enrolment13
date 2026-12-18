<?php

namespace console\components;

use RuntimeException;
use Yii;
use yii\db\Connection;
use yii\db\Query;

/** Pinned migration inventories for replaying the audited disposable fixture. */
final class FixtureMigrations
{
    public const APPLICANTS = 'm261213_151000_reconcile_applicant_tables';

    public const LEGACY = [
        'm261213_120000_convert_legacy_prefix',
        'm261213_121000_adapt_legacy_user',
        'm261213_122000_adapt_legacy_profile',
        'm261213_125000_reconcile_legacy_page',
        'm261213_130000_reconcile_starter_kit_seed',
        'm261213_141000_reconcile_reference_tables',
        self::APPLICANTS,
    ];

    public const CLEANUP = 'm261214_120000_drop_legacy_rbac';

    public const OBSOLETE = 'm261214_130000_drop_obsolete_legacy_tables';
    public const AFTER_RBAC = [...self::LEGACY, self::CLEANUP];
    public const AFTER_CLEANUP = [...self::AFTER_RBAC, self::OBSOLETE];

    public const PROJECT = [
        'm261213_123000_expand_user_username',
        'm261213_124000_expand_page_body',
        'm261213_140000_create_reference_tables',
        'm261213_150000_create_applicant_tables',
    ];

    public static function matches(string $path, array $stageFiles): bool
    {
        $versions = match ($path) {
            Yii::getAlias('@common/migrations/project/legacy') => self::AFTER_CLEANUP,
            Yii::getAlias('@common/migrations/project/db') => self::PROJECT,
            default => throw new RuntimeException('Unknown fixture migration path.'),
        };
        $files = array_map(static fn ($version) => "$path/$version.php", $versions);
        return $stageFiles !== [] && array_slice($files, 0, count($stageFiles)) === $stageFiles
            && glob($path . '/[mM]*.[pP][hH][pP]') === $files;
    }

    public static function requireHistory(Connection $db, string $table, array $versions): void
    {
        $actual = (new Query())->select('version')->from($table)->orderBy('version')->column($db);
        if ($actual !== array_merge(['m000000_000000_base'], $versions)) {
            throw new RuntimeException('Unexpected fixture migration history.');
        }
    }
}
