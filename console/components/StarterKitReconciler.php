<?php

namespace console\components;

use common\migrations\project\SchemaMetadata;
use RuntimeException;
use Yii;
use yii\db\Connection;
use yii\db\Query;
use yii\console\controllers\MigrateController;

/**
 * One-time fixture reconciliation. Never runs the original fixed-ID seed.
 */
final class StarterKitReconciler extends MigrateController
{
    use \console\components\FixtureOutput;

    public const USER = 'm140703_123000_user';
    public const PAGE = 'm140703_123104_page';
    public const SEED = 'm150725_192740_seed_data';
    public const TIMELINE = 'm150414_195800_timeline_event';

    public const BEFORE = [
        'm140703_123055_log', 'm140703_123803_article', 'm140703_123813_rbac',
        'm140709_173306_widget_menu', 'm140709_173333_widget_text',
        'm140712_123329_widget_carousel', 'm140805_084745_key_storage_item',
        'm141012_101932_i18n_tables', 'm150318_213934_file_storage_item',
        self::TIMELINE,
    ];
    public const AFTER = [
        'm150929_074021_article_attachment_order', 'm160203_095604_user_token',
        'm190130_155645_add_article_slug_index',
    ];

    private const NEW_TABLES = [
        'system_log','article_category','article','article_attachment',
        'rbac_auth_rule','rbac_auth_item','rbac_auth_item_child','rbac_auth_assignment',
        'widget_menu','widget_text','widget_carousel','widget_carousel_item','key_storage_item',
        'i18n_source_message','i18n_message','file_storage_item','timeline_event','user_token',
    ];

    public static function versions(): array
    {
        $versions = array_merge([self::USER,self::PAGE,self::SEED], self::BEFORE, self::AFTER);
        sort($versions);
        return $versions;
    }

    private function schemaFor(string $name)
    {
        return $this->db->schema->getTableSchema('{{%' . $name . '}}', true);
    }

    private function assertColumns(string $name, array $definitions, array $pk): void
    {
        $schema = $this->schemaFor($name);
        if (!$schema || $schema->primaryKey !== $pk || count($schema->columns) !== count($definitions)) {
            throw new RuntimeException('Unexpected table contract: ' . $name);
        }
        foreach ($definitions as $column => [$type,$nullable]) {
            $actual = $schema->columns[$column] ?? null;
            if (!$actual || !SchemaMetadata::sameType($actual->dbType, $type) || $actual->allowNull !== $nullable) {
                throw new RuntimeException('Unexpected column contract: ' . $name . '.' . $column);
            }
        }
    }

    public function preflight(): void
    {
        $files = glob(Yii::getAlias($this->migrationPath) . '/m*.php');
        $versions = array_map(static fn ($path) => basename($path, '.php'), $files);
        sort($versions);
        if ($versions !== self::versions() || $this->db->tablePrefix !== 't_'
            || $this->db->driverName !== 'mysql') {
            throw new RuntimeException('Unexpected starter-kit migration inventory.');
        }
        foreach (array_merge(self::NEW_TABLES, ['system_db_migration','system_rbac_migration']) as $name) {
            if ($this->schemaFor($name)) {
                throw new RuntimeException('Unexpected existing starter-kit table: ' . $name);
            }
        }
        $this->assertColumns('user', [
            'id'=>['int',false], 'username'=>['varchar(255)',true], 'email'=>['varchar(255)',false],
            'password_hash'=>['varchar(255)',false], 'auth_key'=>['varchar(32)',false],
            'access_token'=>['varchar(40)',false], 'oauth_client'=>['varchar(255)',true],
            'oauth_client_user_id'=>['varchar(255)',true], 'status'=>['smallint',false],
            'created_at'=>['int',true], 'updated_at'=>['int',true], 'logged_at'=>['int',true],
        ], ['id']);
        $this->assertColumns('user_profile', [
            'user_id'=>['int',false], 'firstname'=>['varchar(255)',true], 'middlename'=>['varchar(255)',true],
            'lastname'=>['varchar(255)',true], 'avatar_path'=>['varchar(255)',true],
            'avatar_base_url'=>['varchar(255)',true], 'locale'=>['varchar(32)',false], 'gender'=>['smallint',true],
        ], ['user_id']);
        $this->assertColumns('page', [
            'id'=>['int',false], 'slug'=>['varchar(2048)',false], 'title'=>['varchar(512)',false],
            'body'=>['longtext',false], 'view'=>['varchar(255)',true], 'status'=>['smallint',false],
            'created_at'=>['int',true], 'updated_at'=>['int',true],
        ], ['id']);
        if (!$this->schemaFor('user')->columns['id']->autoIncrement
            || !$this->schemaFor('user_profile')->columns['user_id']->autoIncrement
            || !$this->schemaFor('page')->columns['id']->autoIncrement
            || (int) $this->schemaFor('user')->columns['status']->defaultValue !== 2) {
            throw new RuntimeException('Unexpected identity/page defaults.');
        }
        $fk = $this->db->createCommand(
            "SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE k JOIN information_schema.REFERENTIAL_CONSTRAINTS r"
            . " ON r.CONSTRAINT_SCHEMA=k.CONSTRAINT_SCHEMA AND r.CONSTRAINT_NAME=k.CONSTRAINT_NAME AND r.TABLE_NAME=k.TABLE_NAME"
            . " WHERE k.TABLE_SCHEMA=DATABASE() AND k.TABLE_NAME=:profile AND k.COLUMN_NAME='user_id'"
            . " AND k.REFERENCED_TABLE_SCHEMA=DATABASE() AND k.REFERENCED_TABLE_NAME=:user AND k.REFERENCED_COLUMN_NAME='id'"
            . " AND r.UPDATE_RULE='CASCADE' AND r.DELETE_RULE='CASCADE'",
            [':profile'=>$this->schemaFor('user_profile')->name, ':user'=>$this->schemaFor('user')->name]
        )->queryScalar();
        $missing = $this->db->createCommand('SELECT COUNT(*) FROM {{%user}} u LEFT JOIN {{%user_profile}} p ON p.user_id=u.id WHERE p.user_id IS NULL')->queryScalar();
        $orphan = $this->db->createCommand('SELECT COUNT(*) FROM {{%user_profile}} p LEFT JOIN {{%user}} u ON u.id=p.user_id WHERE u.id IS NULL')->queryScalar();
        if ((int)$fk !== 1 || (int)$missing || (int)$orphan
            || (int)(new Query())->from('{{%page}}')->where('[[status]] <> 0 OR [[slug]] <> CONCAT(\'legacy-page-\', [[id]])')->count('*',$this->db)) {
            throw new RuntimeException('Identity or page verification failed.');
        }
    }

    public function reconcile(): void
    {
        $this->preflight();
        $this->createMigrationHistoryTable();
        foreach ([self::USER,self::PAGE] as $version) {
            $this->addMigrationHistory($version);
        }
        foreach (self::BEFORE as $version) {
            if (!$this->migrateUp($version)) {
                throw new RuntimeException('Starter-kit migration failed: ' . $version);
            }
        }
        // Timeline migration inserts three demo signups for fixed user IDs.
        // The table was absent at preflight; only these newly inserted rows may exist.
        $events = (new Query())->from('{{%timeline_event}}')->orderBy('id')->all($this->db);
        if (count($events) !== 3) {
            throw new RuntimeException('Unexpected timeline seed.');
        }
        foreach ($events as $i => $event) {
            $data = json_decode($event['data'], true, 512, JSON_THROW_ON_ERROR);
            if ($event['application'] !== 'frontend' || $event['category'] !== 'user'
                || $event['event'] !== 'signup' || ($data['user_id'] ?? null) !== $i+1
                || ($data['public_identity'] ?? null) !== ['webmaster','manager','user'][$i]) {
                throw new RuntimeException('Unexpected timeline seed identity.');
            }
        }
        $this->db->createCommand()->delete('{{%timeline_event}}', ['id'=>array_column($events,'id')])->execute();

        $path = Yii::getAlias('@common/migrations/project/legacy');
        $legacy = new \console\controllers\ProjectLegacyMigrateController('project-legacy-migrate', Yii::$app, [
            'quietFixture' => $this->quietFixture,
            'db'=>$this->db,'migrationPath'=>$path,'migrationTable'=>'{{%system_project_legacy_migration}}','interactive'=>false,
        ]);
        if ((int)$legacy->runAction('up',[1]) !== 0) {
            throw new RuntimeException('Replacement seed failed.');
        }
        if (!(new Query())->from('{{%system_project_legacy_migration}}')->where(['version'=>'m261213_130000_reconcile_starter_kit_seed'])->exists($this->db)) {
            throw new RuntimeException('Replacement seed history missing.');
        }
        $this->addMigrationHistory(self::SEED);
        foreach (self::AFTER as $version) {
            if (!$this->migrateUp($version)) {
                throw new RuntimeException('Starter-kit migration failed: ' . $version);
            }
        }
        $actual = (new Query())->select('version')->from($this->migrationTable)->orderBy('version')->column($this->db);
        if ($actual !== array_merge([self::BASE_MIGRATION], self::versions())) {
            throw new RuntimeException('Incomplete starter-kit history.');
        }
        foreach (['rbac_auth_rule','rbac_auth_item','rbac_auth_item_child','rbac_auth_assignment','timeline_event','user_token'] as $name) {
            if ((int)(new Query())->from('{{%'.$name.'}}')->count('*',$this->db) !== 0) {
                throw new RuntimeException('Unexpected records in new infrastructure table.');
            }
        }
    }
}
