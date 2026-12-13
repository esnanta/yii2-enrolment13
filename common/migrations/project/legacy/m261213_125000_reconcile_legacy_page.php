<?php

use yii\db\Migration;
use yii\db\Query;

/**
 * Adapt retained pages in place, after a verified backup of legacy metadata.
 */
class m261213_125000_reconcile_legacy_page extends Migration
{
    public static function mapRow(array $row): array
    {
        $id = (int) $row['id'];
        if ($id <= 0 || $row['title'] === null || trim($row['title']) === '') {
            throw new RuntimeException('Unexpected page identity or title.');
        }
        if ($row['file_name'] !== null && $row['file_name'] !== '') {
            throw new RuntimeException('Page attachment requires explicit mapping.');
        }
        // IDs are stable, ASCII slugs do not depend on locale or transliteration.
        return [
            'id' => $id,
            'slug' => 'legacy-page-' . $id,
            'title' => $row['title'],
            'body' => $row['content'] ?? '',
            'view' => null,
            'status' => 0,
            'created_at' => $row['created_at'],
            'updated_at' => $row['updated_at'],
        ];
    }

    public function up()
    {
        $table = '{{%page}}';
        $schema = $this->db->schema;
        $history = '{{%system_project_legacy_migration}}';
        if ($this->db->driverName !== 'mysql' || $this->db->tablePrefix !== 't_'
            || !$schema->getTableSchema($history, true)
            || !(new Query())->from($history)->where(['version' => 'm261213_122000_adapt_legacy_profile'])->exists($this->db)) {
            throw new RuntimeException('Completed identity conversion required.');
        }
        $source = $schema->getTableSchema($table, true);
        $expected = ['id','page_type','title','content','file_name','description','created_at','updated_at',
            'created_by','updated_by','is_deleted','deleted_at','deleted_by','verlock','uuid'];
        $actual = $source ? array_keys($source->columns) : [];
        sort($expected);
        sort($actual);
        if ($actual !== $expected || $source->primaryKey !== ['id']
            || strtolower($source->columns['content']->dbType) !== 'longtext'
            || $source->columns['created_at']->type !== 'integer'
            || $source->columns['updated_at']->type !== 'integer') {
            throw new RuntimeException('Unexpected legacy page schema.');
        }
        $raw = $schema->getRawTableName($table);
        $dependencies = $this->db->createCommand(
            'SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE REFERENCED_TABLE_SCHEMA IS NOT NULL'
            . ' AND ((TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:outgoing)'
            . ' OR (REFERENCED_TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_NAME=:incoming))',
            [':outgoing' => $raw, ':incoming' => $raw]
        )->queryScalar();
        if ((int) $dependencies !== 0) {
            throw new RuntimeException('Unexpected page foreign key dependencies.');
        }
        $before = (new Query())->from($table)->orderBy('id')->all($this->db);
        $mapped = array_map([self::class, 'mapRow'], $before);

        // Retain the existing table and primary key. Use UTF-8 for the target
        // fields only after MySQL has decoded the original latin1 values.
        $this->addColumn($table, 'slug', 'varchar(2048) CHARACTER SET utf8mb4 NULL');
        $this->addColumn($table, 'body', 'longtext CHARACTER SET utf8mb4 NULL');
        $this->addColumn($table, 'view', 'varchar(255) CHARACTER SET utf8mb4 NULL');
        $this->addColumn($table, 'status', $this->smallInteger());
        foreach ($mapped as $row) {
            $this->db->createCommand()->update($table, [
                'slug' => $row['slug'], 'body' => $row['body'], 'status' => $row['status'],
            ], ['id' => $row['id']])->execute();
        }
        $this->alterColumn($table, 'title', 'varchar(512) CHARACTER SET utf8mb4 NOT NULL');
        $this->alterColumn($table, 'slug', 'varchar(2048) CHARACTER SET utf8mb4 NOT NULL');
        $this->alterColumn($table, 'body', 'longtext CHARACTER SET utf8mb4 NOT NULL');
        $this->alterColumn($table, 'status', $this->smallInteger()->notNull());
        $this->verifyRows($table, $mapped);
        foreach (['page_type','content','file_name','description','created_by','updated_by',
            'is_deleted','deleted_at','deleted_by','verlock','uuid'] as $column) {
            $this->dropColumn($table, $column);
        }
        $columns = array_keys($schema->getTableSchema($table, true)->columns);
        $target = ['id','slug','title','body','view','status','created_at','updated_at'];
        sort($columns);
        sort($target);
        if ($columns !== $target) {
            throw new RuntimeException('Unexpected final page schema.');
        }
        $this->verifyRows($table, $mapped);
        echo 'Pages preserved: ' . count($mapped) . "; all draft; NULL content mapped to empty string.\n";
        return true;
    }

    private function verifyRows(string $table, array $expected): void
    {
        $actual = (new Query())->select(['id','slug','title','body','view','status','created_at','updated_at'])
            ->from($table)->orderBy('id')->all($this->db);
        foreach ($actual as &$row) {
            $row['id'] = (int) $row['id'];
            $row['status'] = (int) $row['status'];
        }
        unset($row);
        if ($actual !== $expected) {
            throw new RuntimeException('Page content or identity verification failed.');
        }
    }

    public function down()
    {
        echo "Restore the verified backup; automatic page rollback is unsupported.\n";
        return false;
    }
}
