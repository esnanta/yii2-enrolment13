<?php

namespace console\components;

use common\migrations\project\rbac\LegacyRoles;
use console\controllers\RbacMigrateController;
use RuntimeException;
use Yii;
use yii\db\Query;
use yii\rbac\DbManager;

/** Reconcile only the audited Batch 10 fixture. No legacy rules are deserialized. */
final class LegacyRbacReconciler extends RbacMigrateController
{
    use \console\components\FixtureOutput;

    public const VERSIONS = [
        'm150625_214101_roles',
        'm150625_215624_init_permissions',
        'm151223_074604_edit_own_model',
    ];

    public function preflight(): array
    {
        $db = $this->db;
        FixtureMigrations::requireHistory($db, '{{%system_db_migration}}', StarterKitReconciler::versions());
        FixtureMigrations::requireHistory($db, '{{%system_project_migration}}', FixtureMigrations::PROJECT);
        FixtureMigrations::requireHistory($db, '{{%system_project_legacy_migration}}', FixtureMigrations::LEGACY);
        $files = array_map(fn ($version) => "$this->migrationPath/$version.php", self::VERSIONS);
        if (glob($this->migrationPath . '/[mM]*.php') !== $files || $db->getTransaction()
            || $db->schema->getTableSchema($this->migrationTable, true)
            || $db->schema->getTableSchema('{{%system_project_rbac_migration}}', true)) {
            throw new RuntimeException('Unexpected RBAC history or inventory.');
        }
        foreach (['item', 'item_child', 'assignment', 'rule'] as $suffix) {
            $table = '{{%rbac_auth_' . $suffix . '}}';
            $engine = (new Query())->select('ENGINE')->from('information_schema.TABLES')
                ->where('TABLE_SCHEMA = DATABASE()')->andWhere(['TABLE_NAME' => $db->schema->getRawTableName($table)])
                ->scalar($db);
            if ($engine !== 'InnoDB' || (new Query())->from($table)->exists($db)) {
                throw new RuntimeException('Expected empty InnoDB RBAC tables.');
            }
        }
        foreach (['tx_auth_item' => 140, 'tx_auth_item_child' => 148, 'tx_auth_rule' => 0,
            'tx_auth_assignment' => 1114, '{{%user}}' => 1114] as $table => $count) {
            if ((int) (new Query())->from($table)->count('*', $db) !== $count) {
                throw new RuntimeException('Unexpected legacy inventory.');
            }
        }
        $tables = ['tx_auth_item', 'tx_auth_item_child', 'tx_auth_assignment', 'tx_auth_rule'];
        $external = (new Query())->from('information_schema.KEY_COLUMN_USAGE')
            ->where('REFERENCED_TABLE_SCHEMA = DATABASE()')
            ->andWhere(['REFERENCED_TABLE_NAME' => $tables])
            ->andWhere(['not in', 'TABLE_NAME', $tables]);
        if ($external->exists($db)) {
            throw new RuntimeException('Other tables still depend on legacy RBAC.');
        }
        $orphans = (new Query())->select(['c.parent', 'c.child'])->from(['c' => 'tx_auth_item_child'])
            ->leftJoin(['i' => 'tx_auth_item'], 'i.name = c.child')->where(['i.name' => null])
            ->orderBy('c.parent')->all($db);
        $expected = [];
        foreach (['create', 'delete', 'index', 'report', 'update', 'view'] as $action) {
            $expected[] = ['parent' => "$action-transaction", 'child' => "$action-archive"];
        }
        if ($orphans !== $expected) {
            throw new RuntimeException('Unexpected legacy orphan set.');
        }
        $rows = $this->source();
        if (count($rows) !== 1114) {
            throw new RuntimeException('Unexpected legacy assignments.');
        }
        return self::assignmentPlan($rows);
    }

    /** Bind approval to the exact identity shown and every proposed assignment. */
    public static function assignmentPlan(array $rows): array
    {
        $admins = array_filter($rows, static fn ($row) => $row['item_name'] === 'admin');
        if (count($admins) !== 1) {
            throw new RuntimeException('Expected exactly one legacy administrator.');
        }
        $admin = reset($admins);
        $id = (string) $admin['id'];
        return [
            'administrator' => ['id' => $id, 'username' => $admin['username']],
            'assignments' => LegacyRoles::map($rows, $id),
        ];
    }

    private function source(bool $lock = false): array
    {
        $command = (new Query())->select([
            'u.id', 'u.status', 'a.item_name',
            'username' => new \yii\db\Expression("CASE WHEN a.item_name = 'admin' THEN u.username END"),
        ])->from(['a' => 'tx_auth_assignment'])
            ->innerJoin(['u' => '{{%user}}'], 'CAST(u.id AS BINARY) = CAST(a.user_id AS BINARY)')
            ->innerJoin(['i' => 'tx_auth_item'], 'i.name = a.item_name AND i.type = 1')
            ->orderBy('u.id')->createCommand($this->db);
        if ($lock) {
            $command->setSql($command->getSql() . ' FOR UPDATE');
        }
        return $command->queryAll();
    }

    public function reconcile(array $approvedPlan): void
    {
        if ($this->preflight() !== $approvedPlan) {
            throw new RuntimeException('Administrator or assignments changed after confirmation.');
        }
        $original = Yii::$app->getAuthManager();
        if (!$original instanceof DbManager || $original->defaultRoles !== []) {
            throw new RuntimeException('Unexpected auth manager.');
        }
        $config = ['class' => DbManager::class, 'db' => $this->db];
        foreach (['itemTable' => 'item', 'itemChildTable' => 'item_child', 'assignmentTable' => 'assignment',
            'ruleTable' => 'rule'] as $property => $suffix) {
            if ($original->$property !== '{{%rbac_auth_' . $suffix . '}}') {
                throw new RuntimeException('Unexpected RBAC table.');
            }
            $config[$property] = $original->$property;
        }
        $auth = Yii::createObject($config);
        Yii::$app->set('authManager', $auth);
        try {
            // MySQL DDL commits implicitly. Only the base marker can precede verified effects.
            $this->createMigrationHistoryTable();
            $engine = (new Query())->select('ENGINE')->from('information_schema.TABLES')
                ->where('TABLE_SCHEMA = DATABASE()')
                ->andWhere(['TABLE_NAME' => $this->db->schema->getRawTableName($this->migrationTable)])
                ->scalar($this->db);
            if ($engine !== 'InnoDB') {
                throw new RuntimeException('RBAC history requires InnoDB.');
            }
            $this->db->transaction(function () use ($auth, $approvedPlan) {
                if (self::assignmentPlan($this->source(true)) !== $approvedPlan) {
                    throw new RuntimeException('Assignment source changed.');
                }
                $confirmedId = $approvedPlan['administrator']['id'];
                $assignments = $approvedPlan['assignments'];
                $roles = new LegacyRoles(['assignments' => $assignments]);
                $roles->up();
                foreach (array_slice(self::VERSIONS, 1) as $version) {
                    if ($this->createMigration($version)->up() === false) {
                        throw new RuntimeException('Permission migration failed.');
                    }
                }
                $roles->verify();
                if (!$auth->checkAccess($confirmedId, 'loginToBackend')
                    || (int) (new Query())->from($auth->assignmentTable)->count('*', $this->db) !== count($assignments)
                    || (int) (new Query())->from($auth->itemChildTable)->count('*', $this->db) !== 6) {
                    throw new RuntimeException('RBAC verification failed.');
                }
                foreach (self::VERSIONS as $version) {
                    $this->addMigrationHistory($version);
                }
                FixtureMigrations::requireHistory($this->db, $this->migrationTable, self::VERSIONS);
            });
        } finally {
            Yii::$app->set('authManager', $original);
            $auth->invalidateCache();
        }
    }
}
