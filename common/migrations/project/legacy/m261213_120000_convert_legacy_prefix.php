<?php

use yii\db\Migration;

/**
 * Rename retained legacy tables in place. MySQL DDL is not transactional.
 */
class m261213_120000_convert_legacy_prefix extends Migration
{
    public const RETAINED = [
        'applicant', 'applicant_almamater', 'applicant_document', 'applicant_family',
        'applicant_grade', 'asset', 'asset_category', 'counter', 'course', 'document',
        'educational_stage', 'employment', 'event', 'income', 'occupation', 'office',
        'page', 'religion', 'residence', 'semester', 'site_link', 'staff',
        'transportation', 'user',
    ];
    public const DEFERRED = [
        'applicant_standing', 'auth_assignment', 'auth_item', 'auth_item_child',
        'auth_rule', 'dashblock', 'import_attribute', 'import_data', 'migration',
        'notification', 'profile', 'session', 'social_account', 'token',
    ];

    public function up()
    {
        if ($this->db->driverName !== 'mysql' || $this->db->tablePrefix !== 't_') {
            echo "Expected MySQL and target prefix t_.\n";
            return false;
        }

        $mapping = [];
        foreach (self::RETAINED as $name) {
            $mapping['tx_' . $name] = $this->db->schema->getRawTableName('{{%' . $name . '}}');
        }
        $deferred = array_map(static fn ($name) => 'tx_' . $name, self::DEFERRED);
        $history = $this->db->schema->getRawTableName('{{%system_project_legacy_migration}}');
        $before = $this->snapshot();
        self::assertInventory(array_keys($before['tables']), array_merge(array_keys($mapping), $deferred, [$history]));
        if (count($before['foreignKeys']) !== 39) {
            throw new RuntimeException('Unexpected legacy foreign key inventory.');
        }

        $pairs = [];
        foreach ($mapping as $source => $target) {
            $pairs[] = $this->db->quoteTableName($source) . ' TO ' . $this->db->quoteTableName($target);
        }

        // Same-schema rename updates FK references without disabling FK checks.
        $this->execute('RENAME TABLE ' . implode(', ', $pairs));
        $this->db->schema->refresh();
        self::assertPreserved($before, $this->snapshot(), $mapping);
        $total = array_sum(array_column($before['tables'], 'rows')) - $before['tables'][$history]['rows'];
        echo count($mapping) . " tables renamed; 38 legacy tables, 39 FKs, {$total} legacy rows preserved.\n";
        return true;
    }

    public function down()
    {
        echo "Prefix conversion is not automatically reversible. Restore the verified backup instead.\n";
        return false;
    }

    public static function assertInventory(array $actual, array $expected): void
    {
        sort($actual, SORT_STRING);
        sort($expected, SORT_STRING);
        if ($actual !== $expected) {
            throw new RuntimeException('Unexpected inventory, target collision or partial conversion.');
        }
    }

    public static function assertPreserved(array $before, array $after, array $mapping): void
    {
        $expected = [];
        foreach ($before['tables'] as $name => $metadata) {
            $expected[$mapping[$name] ?? $name] = $metadata;
        }
        ksort($expected);
        ksort($after['tables']);
        if ($expected !== $after['tables']) {
            throw new RuntimeException('Post-rename metadata or row counts differ. Stop and inspect backup.');
        }

        $foreignKeys = [];
        foreach ($before['foreignKeys'] as $fk) {
            $fk['child_table'] = $mapping[$fk['child_table']] ?? $fk['child_table'];
            $fk['parent_table'] = $mapping[$fk['parent_table']] ?? $fk['parent_table'];
            $foreignKeys[] = $fk;
        }
        sort($foreignKeys);
        sort($after['foreignKeys']);
        if ($foreignKeys !== $after['foreignKeys']) {
            throw new RuntimeException('Post-rename FK relationships differ. Stop and inspect backup.');
        }
    }

    private function snapshot(): array
    {
        $db = $this->db;
        $tables = $db->createCommand(
            'SELECT TABLE_NAME, TABLE_TYPE, ENGINE, TABLE_COLLATION, AUTO_INCREMENT'
            . ' FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() ORDER BY TABLE_NAME'
        )->queryAll();
        $result = [];
        foreach ($tables as $table) {
            $name = $table['TABLE_NAME'];
            if ($table['TABLE_TYPE'] !== 'BASE TABLE' || strcasecmp((string) $table['ENGINE'], 'InnoDB') !== 0) {
                throw new RuntimeException('Unexpected view or non-InnoDB table.');
            }
            unset($table['TABLE_NAME']);
            $table['rows'] = (int) $db->createCommand('SELECT COUNT(*) FROM ' . $db->quoteTableName($name))->queryScalar();
            $table['columns'] = $db->createCommand(
                'SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, COLLATION_NAME'
                . ' FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:table'
                . ' ORDER BY ORDINAL_POSITION', [':table' => $name]
            )->queryAll();
            $table['indexes'] = $db->createCommand(
                'SELECT INDEX_NAME, NON_UNIQUE, SEQ_IN_INDEX, COLUMN_NAME, SUB_PART, INDEX_TYPE'
                . ' FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:table'
                . ' ORDER BY INDEX_NAME, SEQ_IN_INDEX', [':table' => $name]
            )->queryAll();
            $result[$name] = $table;
        }

        $external = $db->createCommand(
            'SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE REFERENCED_TABLE_SCHEMA IS NOT NULL'
            . ' AND ((TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_SCHEMA<>DATABASE())'
            . ' OR (TABLE_SCHEMA<>DATABASE() AND REFERENCED_TABLE_SCHEMA=DATABASE()))'
        )->queryScalar();
        if ((int) $external !== 0) {
            throw new RuntimeException('Cross-schema foreign key detected.');
        }
        $other = $db->createCommand(
            'SELECT (SELECT COUNT(*) FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA=DATABASE())'
            . ' + (SELECT COUNT(*) FROM information_schema.ROUTINES WHERE ROUTINE_SCHEMA=DATABASE())'
            . ' + (SELECT COUNT(*) FROM information_schema.EVENTS WHERE EVENT_SCHEMA=DATABASE())'
        )->queryScalar();
        if ((int) $other !== 0) {
            throw new RuntimeException('Unexpected triggers, routines or events.');
        }

        $foreignKeys = $db->createCommand(
            'SELECT k.TABLE_NAME AS child_table, k.COLUMN_NAME AS child_column,'
            . ' k.REFERENCED_TABLE_NAME AS parent_table, k.REFERENCED_COLUMN_NAME AS parent_column,'
            . ' k.ORDINAL_POSITION AS ordinal_position, r.UPDATE_RULE AS update_rule, r.DELETE_RULE AS delete_rule'
            . ' FROM information_schema.KEY_COLUMN_USAGE k JOIN information_schema.REFERENTIAL_CONSTRAINTS r'
            . ' ON r.CONSTRAINT_SCHEMA=k.CONSTRAINT_SCHEMA AND r.CONSTRAINT_NAME=k.CONSTRAINT_NAME'
            . ' AND r.TABLE_NAME=k.TABLE_NAME'
            . ' WHERE k.TABLE_SCHEMA=DATABASE() AND k.REFERENCED_TABLE_SCHEMA=DATABASE()'
        )->queryAll();

        return ['tables' => $result, 'foreignKeys' => $foreignKeys];
    }
}
