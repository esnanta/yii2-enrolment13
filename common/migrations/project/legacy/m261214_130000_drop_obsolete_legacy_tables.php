<?php

use yii\db\Migration;
use yii\db\Query;

/** One-way cleanup of the audited post-RBAC fixture. No fresh-install or production path. */
final class m261214_130000_drop_obsolete_legacy_tables extends Migration
{
    public const CANDIDATES = [
        'tx_import_attribute' => 18,
        'tx_import_data' => 1,
        'tx_applicant_standing' => 0,
        'tx_dashblock' => 0,
        'tx_notification' => 0,
        'tx_social_account' => 0,
        'tx_session' => 367,
        'tx_token' => 825,
    ];

    public const SOURCE_COLUMNS = [
        'tx_import_attribute' => 'id import_data_id title column_index conversion description created_at'
            . ' updated_at created_by updated_by is_deleted deleted_at deleted_by verlock',
        'tx_import_data' => 'id modul_type title row_start row_end file_name description created_at'
            . ' updated_at created_by updated_by is_deleted deleted_at deleted_by verlock',
        'tx_applicant_standing' => 'id applicant_id title final_status date_final approval_status date_approval'
            . ' description created_at updated_at created_by updated_by verlock',
        'tx_dashblock' => 'id title actions weight status',
        'tx_notification' => 'id notification_type reference url user_id notify_from content description'
            . ' approval_status read_status create_time update_time verlock',
        'tx_social_account' => 'id user_id provider client_id code email username data created_at',
        'tx_session' => 'id expire data',
        'tx_token' => 'user_id code type created_at',
    ];

    public const RETAINED = [
        'applicant' => 1113, 'applicant_almamater' => 1373, 'applicant_document' => 1370,
        'applicant_family' => 2199, 'applicant_grade' => 10680, 'user' => 1114, 'user_profile' => 1114,
        'rbac_auth_assignment' => 1114, 'rbac_auth_item' => 5, 'rbac_auth_item_child' => 6,
        'rbac_auth_rule' => 1, 'user_token' => 0, 'asset' => 7, 'asset_category' => 1, 'site_link' => 4,
        'article' => 0, 'article_attachment' => 0, 'article_category' => 1, 'file_storage_item' => 0,
        'i18n_message' => 0, 'i18n_source_message' => 0, 'key_storage_item' => 5, 'page' => 7,
        'system_log' => 0, 'timeline_event' => 0, 'widget_carousel' => 1, 'widget_carousel_item' => 0,
        'widget_menu' => 1, 'widget_text' => 1, 'counter' => 7, 'course' => 5, 'document' => 6,
        'educational_stage' => 12, 'employment' => 1, 'event' => 8, 'income' => 6, 'occupation' => 14,
        'office' => 1, 'religion' => 7, 'residence' => 6, 'semester' => 3, 'staff' => 1,
        'transportation' => 9, 'system_db_migration' => 17, 'system_project_migration' => 5,
        'system_rbac_migration' => 4,
    ];

    /** Passed in memory only by the interactive cleanup command. */
    public ?array $approvedSnapshot = null;

    public function up()
    {
        if ($this->approvedSnapshot === null || $this->snapshot() !== $this->approvedSnapshot) {
            return false;
        }

        // Keep FK checks enabled. MariaDB may partially commit a multi-table DROP on failure.
        // Any incomplete cleanup requires recovery from the verified backup, never a blind retry.
        $tables = array_map([$this->db, 'quoteTableName'], array_keys(self::CANDIDATES));
        $this->execute('DROP TABLE ' . implode(', ', $tables));
        $this->db->schema->refresh();
        $expected = array_diff_key($this->approvedSnapshot, self::CANDIDATES);
        if ($this->snapshot(true) !== $expected) {
            throw new RuntimeException('Retained fixture changed during cleanup.');
        }
        return true;
    }

    public function down()
    {
        return false;
    }

    /** Compare all table definitions and data without printing or storing source rows. */
    public function snapshot(bool $removed = false, bool $recorded = false): array
    {
        $db = $this->db;
        if ($db->driverName !== 'mysql' || $db->getTransaction() || $db->tablePrefix !== 't_'
            || (int) $db->createCommand('SELECT @@SESSION.foreign_key_checks')->queryScalar() !== 1) {
            throw new RuntimeException('Expected a MySQL-compatible fixture, t_, no active transaction and enabled foreign key checks.');
        }

        $expected = ['tx_migration' => 8];
        foreach (self::RETAINED as $logical => $count) {
            $expected[$db->schema->getRawTableName('{{%' . $logical . '}}')] = $count;
        }
        $expected[$db->schema->getRawTableName('{{%system_project_legacy_migration}}')] = $recorded ? 10 : 9;
        if (!$removed) {
            $expected += self::CANDIDATES;
        }
        $other = $db->createCommand(
            'SELECT (SELECT COUNT(*) FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA=DATABASE())'
            . ' + (SELECT COUNT(*) FROM information_schema.EVENTS WHERE EVENT_SCHEMA=DATABASE())'
            . ' + (SELECT COUNT(*) FROM information_schema.ROUTINES WHERE ROUTINE_SCHEMA=DATABASE())'
            . ' + (SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE REFERENCED_TABLE_SCHEMA IS NOT NULL'
            . ' AND TABLE_SCHEMA <> REFERENCED_TABLE_SCHEMA'
            . ' AND (TABLE_SCHEMA=DATABASE() OR REFERENCED_TABLE_SCHEMA=DATABASE()))'
        )->queryScalar();
        if ((int) $other !== 0) {
            throw new RuntimeException('Unexpected objects or external dependencies.');
        }
        $tables = (new Query())->select(['TABLE_NAME', 'ENGINE'])->from('information_schema.TABLES')
            ->where('TABLE_SCHEMA = DATABASE()')->all($db);
        $inventory = array_column($tables, 'ENGINE', 'TABLE_NAME');
        if (count($inventory) !== count($expected) || array_diff_key($expected, $inventory)
            || array_diff($inventory, ['InnoDB'])) {
            throw new RuntimeException('Unexpected table inventory or engine.');
        }
        if (!$removed) {
            $this->checkDependencies();
        }
        $result = [];
        foreach ($expected as $name => $count) {
            if ((int) (new Query())->from($name)->count('*', $db) !== $count) {
                throw new RuntimeException("Unexpected row count for $name.");
            }
            $quoted = $db->quoteTableName($name);
            $ddl = $db->createCommand("SHOW CREATE TABLE $quoted")->queryOne();
            $checksum = $db->createCommand("CHECKSUM TABLE $quoted EXTENDED")->queryOne();
            if (!isset($ddl['Create Table'], $checksum['Checksum'])) {
                throw new RuntimeException('Cannot verify fixture integrity.');
            }
            $result[$name] = [hash('sha256', $ddl['Create Table']), $checksum['Checksum']];
        }
        return $result;
    }

    private function checkDependencies(): void
    {
        $db = $this->db;
        $names = array_keys(self::CANDIDATES);
        foreach (self::SOURCE_COLUMNS as $name => $columns) {
            if ($db->schema->getTableSchema($name, true)->columnNames !== explode(' ', $columns)) {
                throw new RuntimeException('Unexpected legacy columns.');
            }
        }
        $links = (new Query())->select(['TABLE_NAME', 'COLUMN_NAME', 'REFERENCED_TABLE_NAME', 'REFERENCED_COLUMN_NAME'])
            ->from('information_schema.KEY_COLUMN_USAGE')
            ->where('TABLE_SCHEMA = DATABASE() AND REFERENCED_TABLE_SCHEMA = DATABASE()')
            ->andWhere(['or', ['TABLE_NAME' => $names], ['REFERENCED_TABLE_NAME' => $names]])
            ->orderBy('TABLE_NAME')->all($db);
        $user = $db->schema->getRawTableName('{{%user}}');
        $applicant = $db->schema->getRawTableName('{{%applicant}}');
        if (array_map('array_values', $links) !== [
            ['tx_applicant_standing', 'applicant_id', $applicant, 'id'],
            ['tx_import_attribute', 'import_data_id', 'tx_import_data', 'id'],
            ['tx_social_account', 'user_id', $user, 'id'],
            ['tx_token', 'user_id', $user, 'id'],
        ]) {
            throw new RuntimeException('Unexpected legacy dependency.');
        }
        if ((new Query())->from('tx_session')->where('expire >= UNIX_TIMESTAMP()')->exists($db)
            || !(new Query())->from('tx_import_data')->where("COALESCE(file_name, '') <> ''")->exists($db)) {
            throw new RuntimeException('Unexpected session or import file state.');
        }
    }
}
