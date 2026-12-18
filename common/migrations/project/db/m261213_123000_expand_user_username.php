<?php

use yii\db\Migration;

/**
 * Keep the approved username width consistent for fresh and upgraded databases.
 */
class m261213_123000_expand_user_username extends Migration
{
    public function up()
    {
        $table = '{{%user}}';
        $schema = $this->db->schema->getTableSchema($table, true);
        if (!$schema || !isset($schema->columns['username'])) {
            throw new RuntimeException('Starter-kit user schema required.');
        }

        $column = $schema->columns['username'];
        if ($column->type !== 'string' || !$column->allowNull
            || !in_array((int) $column->size, [32, 255], true)) {
            throw new RuntimeException('Unexpected username column definition.');
        }

        if ((int) $column->size === 32) {
            $this->alterColumn($table, 'username', $this->string(255));
        }
        $column = $this->db->schema->getTableSchema($table, true)->columns['username'];
        if ((int) $column->size !== 255 || !$column->allowNull) {
            throw new RuntimeException('Username width verification failed.');
        }
        return true;
    }

    public function down()
    {
        echo "Username narrowing is unsupported; it may truncate retained identities.\n";
        return false;
    }
}
