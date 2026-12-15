<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use console\components\FixtureMigrations;
use console\controllers\ProjectLegacyMigrateController;
use m261214_130000_drop_obsolete_legacy_tables as Cleanup;
use RuntimeException;
use Yii;
use yii\console\ExitCode;
use yii\db\Connection;

require_once Yii::getAlias('@common/migrations/project/legacy/' . FixtureMigrations::OBSOLETE . '.php');

/** Opt-in MySQL test. Build only synthetic tables in a separate, initially empty schema. */
class ProjectLegacyCleanupIsolationTest extends Unit
{
    private const HISTORY = '{{%system_project_legacy_migration}}';

    public function testOnlyTheAuditedSnapshotCanBeRemoved(): void
    {
        if (env('RUN_LEGACY_CLEANUP_TEST') !== '1') {
            $this->markTestSkipped('Requires a dedicated empty enrolment_cleanup_test schema.');
        }
        $db = Yii::$app->db;
        $this->assertTrue(YII_ENV_TEST);
        $this->assertSame(env('TEST_DB_DSN'), $db->dsn);
        $this->assertMatchesRegularExpression('/(?:^mysql:|;)dbname=([^;]+)/i', (string) env('DB_DSN'));
        $this->assertStringNotContainsString('enrolment_cleanup_test', strtolower(env('DB_DSN')));
        $this->assertSame('t_', $db->tablePrefix);
        $this->assertNull($db->getTransaction());
        $this->assertSame('enrolment_cleanup_test', $db->createCommand('SELECT DATABASE()')->queryScalar());
        $this->assertSame([], $db->schema->getTableNames('', true));
        $this->createTables($db);
        $migration = new Cleanup(['db' => $db]);
        $before = $migration->snapshot();
        $this->assertCount(56, $before);

        $db->createCommand()->addForeignKey('unexpected', '{{%page}}', 'id', 'tx_session', 'id')->execute();
        $this->assertRefused($migration, 'Unexpected legacy dependency.');
        $db->createCommand()->dropForeignKey('unexpected', '{{%page}}')->execute();

        $db->createCommand()->update('tx_session', ['expire' => 2147483647], ['id' => 1])->execute();
        $this->assertRefused($migration, 'Unexpected session or import file state.');
        $db->createCommand()->update('tx_session', ['expire' => 0], ['id' => 1])->execute();

        $runner = new ProjectLegacyMigrateController('project-legacy-migrate', Yii::$app, [
            'db' => $db, 'interactive' => false, 'migrationPath' => '@common/migrations/project/legacy',
            'migrationTable' => self::HISTORY,
        ]);
        $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $runner->runAction('up', [1]));
        $runner->cleanupSnapshot = $before;
        $db->createCommand()->update('tx_import_data', ['file_name' => 'changed'])->execute();
        $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $runner->runAction('up', [1]));
        FixtureMigrations::requireHistory($db, self::HISTORY, FixtureMigrations::AFTER_RBAC);
        $this->assertCount(56, $db->schema->getTableNames('', true));

        $db->createCommand()->update('tx_import_data', ['file_name' => 'synthetic'])->execute();
        $this->assertSame(ExitCode::OK, $runner->runAction('up', [1]));
        FixtureMigrations::requireHistory($db, self::HISTORY, FixtureMigrations::AFTER_CLEANUP);
        $after = $migration->snapshot(true, true);
        $this->assertCount(48, $after);
        $history = $db->schema->getRawTableName(self::HISTORY);
        unset($before[$history], $after[$history]);
        $this->assertSame(array_diff_key($before, Cleanup::CANDIDATES), $after);
        $this->assertRefused($migration, 'Unexpected table inventory or engine.');
    }

    private function assertRefused(Cleanup $migration, string $reason): void
    {
        try {
            $migration->snapshot();
            $this->fail('Unexpected fixture accepted.');
        } catch (RuntimeException $e) {
            $this->assertSame($reason, $e->getMessage());
        }
    }

    private function createTables(Connection $db): void
    {
        $db->createCommand()->createTable(self::HISTORY, [
            'version' => 'varchar(180) primary key', 'apply_time' => 'int',
        ], 'ENGINE=InnoDB')->execute();
        foreach (['m000000_000000_base', ...FixtureMigrations::AFTER_RBAC] as $version) {
            $db->createCommand()->insert(self::HISTORY, ['version' => $version, 'apply_time' => 1])->execute();
        }
        $tables = ['tx_migration' => 8] + Cleanup::CANDIDATES;
        foreach (Cleanup::RETAINED as $name => $count) {
            $tables['{{%' . $name . '}}'] = $count;
        }
        foreach ($tables as $table => $count) {
            $columns = array_fill_keys(explode(' ', Cleanup::SOURCE_COLUMNS[$table] ?? 'id'), 'int');
            if (isset($columns['id'])) {
                $columns['id'] = 'int primary key';
            }
            if (isset($columns['file_name'])) {
                $columns['file_name'] = 'varchar(32)';
            }
            $db->createCommand()->createTable($table, $columns, 'ENGINE=InnoDB')->execute();
            if ($count) {
                $key = array_key_first($columns);
                $rows = array_map(static fn ($id) => [$id], range(1, $count));
                $db->createCommand()->batchInsert($table, [$key], $rows)->execute();
            }
        }
        $db->createCommand()->update('tx_import_data', ['file_name' => 'synthetic'])->execute();
        $db->createCommand()->update('tx_import_attribute', ['import_data_id' => 1])->execute();
        $db->createCommand()->update('tx_session', ['expire' => 0])->execute();
        foreach ([
            ['tx_import_attribute', 'import_data_id', 'tx_import_data'],
            ['tx_applicant_standing', 'applicant_id', '{{%applicant}}'],
            ['tx_social_account', 'user_id', '{{%user}}'],
            ['tx_token', 'user_id', '{{%user}}'],
        ] as [$child, $field, $parent]) {
            $db->createCommand()->addForeignKey('fk_' . $child, $child, $field, $parent, 'id')->execute();
        }
    }
}
