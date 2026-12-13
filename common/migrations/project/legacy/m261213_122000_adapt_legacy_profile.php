<?php

use yii\db\Migration;
use yii\db\Query;

/**
 * Convert profile rows to the starter-kit contract after a verified backup.
 */
class m261213_122000_adapt_legacy_profile extends Migration
{
    public function up()
    {
        $schema = $this->db->schema;
        $history = '{{%system_project_legacy_migration}}';
        $target = '{{%user_profile}}';
        if ($this->db->driverName !== 'mysql' || $this->db->tablePrefix !== 't_'
            || !$schema->getTableSchema($history, true)
            || !(new Query())->from($history)->where(['version' => 'm261213_121000_adapt_legacy_user'])->exists($this->db)) {
            throw new RuntimeException('Verified user migration required.');
        }
        $source = $schema->getTableSchema('tx_profile', true);
        $expected = ['user_id','name','public_email','gravatar_email','gravatar_id','location','website','timezone','bio','file_name'];
        $actual = $source ? array_keys($source->columns) : [];
        sort($expected);
        sort($actual);
        if ($expected !== $actual || $schema->getTableSchema($target, true)
            || $source->primaryKey !== ['user_id']) {
            throw new RuntimeException('Unexpected profile schema or partial migration.');
        }

        $locale = Yii::$app->language;
        if (!is_string($locale) || strlen($locale) > 32
            || !isset(Yii::$app->params['availableLocales'][$locale])) {
            throw new RuntimeException('Application locale is not configured for profiles.');
        }
        $before = (new Query())->from('tx_profile')->orderBy('user_id')->all($this->db);
        $users = (new Query())->select('id')->from('{{%user}}')->orderBy('id')->column($this->db);
        if (array_map('strval', array_column($before, 'user_id')) !== array_map('strval', $users)) {
            throw new RuntimeException('Missing or orphan profile; review before conversion.');
        }

        $this->renameTable('tx_profile', $target);
        $this->addColumn($target, 'firstname', $this->string());
        $this->addColumn($target, 'middlename', $this->string());
        $this->addColumn($target, 'lastname', $this->string());
        $this->addColumn($target, 'avatar_path', $this->string());
        $this->addColumn($target, 'avatar_base_url', $this->string());
        $this->addColumn($target, 'locale', $this->string(32));
        $this->addColumn($target, 'gender', $this->smallInteger(1));
        $this->db->createCommand()->update($target, [
            'firstname' => new \yii\db\Expression('[[name]]'),
            'locale' => $locale,
        ])->execute();
        $this->alterColumn($target, 'locale', $this->string(32)->notNull());

        // Verify source data before removing fields that are not in the starter-kit.
        $after = (new Query())->select(array_keys($source->columns))->from($target)
            ->orderBy('user_id')->all($this->db);
        if ($before !== $after) {
            throw new RuntimeException('Original profile data changed; inspect partial schema.');
        }
        $mismatches = $this->db->createCommand(
            'SELECT COUNT(*) FROM {{%user_profile}} WHERE NOT ([[firstname]] <=> [[name]]) OR [[locale]] IS NULL'
        )->queryScalar();
        if ((int) $mismatches !== 0) {
            throw new RuntimeException('Profile mapping verification failed.');
        }
        // Verify the original FK still links to the renamed user table.
        $foreignKeys = $this->db->createCommand(
            'SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE()'
            . ' AND TABLE_NAME=:profile AND COLUMN_NAME=:column AND REFERENCED_TABLE_SCHEMA=DATABASE()'
            . ' AND REFERENCED_TABLE_NAME=:user AND REFERENCED_COLUMN_NAME=:id',
            [':profile' => $schema->getRawTableName($target), ':column' => 'user_id',
             ':user' => $schema->getRawTableName('{{%user}}'), ':id' => 'id']
        )->queryColumn();
        if (count($foreignKeys) !== 1) {
            throw new RuntimeException('Profile foreign key verification failed.');
        }
        $this->dropForeignKey($foreignKeys[0], $target);
        $this->addForeignKey('fk_user', $target, 'user_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');
        foreach (['name', 'public_email', 'gravatar_email', 'gravatar_id', 'location', 'website',
            'timezone', 'bio', 'file_name'] as $column) {
            $this->dropColumn($target, $column);
        }
        $actual = array_keys($schema->getTableSchema($target, true)->columns);
        $expected = ['user_id','firstname','middlename','lastname','avatar_path','avatar_base_url','locale','gender'];
        sort($actual);
        sort($expected);
        if ($actual !== $expected) {
            throw new RuntimeException('Unexpected final starter-kit profile columns.');
        }
        $final = (new Query())->select(['user_id', 'firstname'])->from($target)->orderBy('user_id')->all($this->db);
        $mapped = array_map(static fn ($row) => ['user_id' => $row['user_id'], 'firstname' => $row['name']], $before);
        if ($final !== $mapped) {
            throw new RuntimeException('Final profile mapping verification failed.');
        }
        echo "Profiles preserved: " . count($before) . "; starter-kit profile columns only.\n";
        return true;
    }

    public function down()
    {
        echo "Restore the verified backup; automatic profile rollback is unsupported.\n";
        return false;
    }
}
