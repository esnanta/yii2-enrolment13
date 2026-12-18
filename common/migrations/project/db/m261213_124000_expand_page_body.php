<?php

use yii\db\Migration;

/**
 * Align the starter-kit page body with the approved non-truncating legacy width.
 */
class m261213_124000_expand_page_body extends Migration
{
    public function up()
    {
        $table = '{{%page}}';
        $schema = $this->db->schema->getTableSchema($table, true);
        $expected = ['id', 'slug', 'title', 'body', 'view', 'status', 'created_at', 'updated_at'];
        $actual = $schema ? array_keys($schema->columns) : [];
        sort($expected);
        sort($actual);
        if ($this->db->driverName !== 'mysql' || $expected !== $actual
            || $schema->primaryKey !== ['id']) {
            throw new RuntimeException('Reconciled starter-kit page schema required.');
        }
        $body = $schema->columns['body'];
        if ($body->allowNull || !in_array(strtolower($body->dbType), ['text', 'longtext'], true)) {
            throw new RuntimeException('Unexpected page body definition.');
        }
        if (strtolower($body->dbType) === 'text') {
            $this->alterColumn($table, 'body', $this->db->getSchema()->createColumnSchemaBuilder('longtext')->notNull());
        }
        $body = $this->db->schema->getTableSchema($table, true)->columns['body'];
        if ($body->allowNull || strtolower($body->dbType) !== 'longtext') {
            throw new RuntimeException('Page body width verification failed.');
        }
        return true;
    }

    public function down()
    {
        echo "Page body narrowing is unsupported; it may truncate retained content.\n";
        return false;
    }
}
