<?php

use yii\db\Migration;

/** Only the guarded fixture rebuild may authorize this irreversible MySQL DDL. */
final class m261214_120000_drop_legacy_rbac extends Migration
{
    public bool $confirmed = false;
    public const TABLES = ['tx_auth_assignment', 'tx_auth_item_child', 'tx_auth_item', 'tx_auth_rule'];

    public function up()
    {
        if (!$this->confirmed || $this->db->getTransaction()) {
            return false;
        }
        foreach (self::TABLES as $table) {
            $this->dropTable($table);
        }
        foreach (self::TABLES as $table) {
            if ($this->db->schema->getTableSchema($table, true)) {
                throw new RuntimeException('Legacy table still present.');
            }
        }
        return true;
    }

    public function down()
    {
        return false;
    }
}
