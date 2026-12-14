<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use common\migrations\project\ReferenceSchema;
use console\controllers\ProjectSeedMigrateController;
use Yii;
use yii\console\ExitCode;
use yii\db\Connection;
use yii\db\Query;

require_once Yii::getAlias('@common/migrations/project/seed/m261214_120000_seed_reference_tables.php');

/** Opt-in persistence verification. Leaves synthetic evidence in a disposable schema. */
class ProjectReferenceSeedIsolationTest extends Unit
{
    private const DATABASE = 'yii2_enrolment_test';

    private function connection(): Connection
    {
        $dsn = (string) env('TEST_DB_DSN');
        $appDsn = (string) env('DB_DSN');
        if (!YII_ENV_TEST || env('RUN_PROJECT_SEED_ISOLATION') !== '1'
            || !preg_match('/^mysql:host=[a-zA-Z0-9._-]+(?:;port=[0-9]+)?;dbname=' . self::DATABASE . '$/D', $dsn)
            || !preg_match('/(?:^|;)dbname=([^;]+)/', $appDsn, $matches)
            || strcasecmp($matches[1], self::DATABASE) === 0
            || env('DB_TABLE_PREFIX') !== 't_') {
            throw new \RuntimeException('Refusing seed isolation target; confirm dedicated test DSN, application DSN and t_ prefix.');
        }

        return new Connection([
            'dsn' => $dsn,
            'username' => env('TEST_DB_USERNAME'),
            'password' => env('TEST_DB_PASSWORD'),
            'tablePrefix' => 't_',
            'charset' => 'utf8mb4',
            'enableSchemaCache' => false,
        ]);
    }

    private function rows(Connection $db, string $name): array
    {
        return (new Query())->from(ReferenceSchema::table($name))->orderBy('id')->all($db);
    }

    private function snapshot(Connection $db, array $names): array
    {
        $result = [];
        foreach ($names as $name) {
            $result[$name] = $this->rows($db, $name);
        }

        return $result;
    }

    private function controller(Connection $db): ProjectSeedMigrateController
    {
        return new ProjectSeedMigrateController('project-seed-migrate', Yii::$app, [
            'db' => $db,
            'interactive' => false,
            'migrationPath' => '@common/migrations/project/seed',
            'migrationTable' => '{{%system_project_seed_migration}}',
        ]);
    }

    private function assertSeedRows(Connection $db, string $name, array $expected): void
    {
        $rows = $this->rows($db, $name);
        $this->assertCount(count($expected), $rows);
        foreach ($rows as $index => $row) {
            foreach ($expected[$index] as $column => $value) {
                $this->assertSame($value, $column === 'sequence' ? (int) $row[$column] : $row[$column]);
            }
            $this->assertGreaterThan(0, (int) $row['id']);
            $this->assertMatchesRegularExpression('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/iD', $row['uuid']);
            $this->assertSame(0, (int) $row['verlock']);
            $this->assertSame(0, (int) $row['is_deleted']);
            $this->assertSame($row['created_at'], $row['updated_at']);
            $this->assertNotEmpty($row['created_at']);
            foreach (['created_by', 'updated_by', 'deleted_at', 'deleted_by'] as $column) {
                $this->assertNull($row[$column]);
            }
        }
    }

    public function testSeedIsolationOnExplicitDisposableSchema(): void
    {
        if (env('RUN_PROJECT_SEED_ISOLATION') !== '1') {
            $this->markTestSkipped('Explicit opt-in and empty dedicated seed schema required.');
        }

        $db = $this->connection();
        try {
            $db->open();
            $this->assertNull($db->getTransaction(), 'Run this test with Yii2 module transaction: false.');
            $this->assertSame(self::DATABASE, $db->createCommand('SELECT DATABASE()')->queryScalar());
            $this->assertSame(1, (int) $db->createCommand('SELECT @@session.foreign_key_checks')->queryScalar());
            // No automatic reset, drop, or use of an existing schema.
            foreach (['TABLES' => 'TABLE_SCHEMA', 'ROUTINES' => 'ROUTINE_SCHEMA', 'EVENTS' => 'EVENT_SCHEMA', 'TRIGGERS' => 'TRIGGER_SCHEMA'] as $table => $column) {
                $this->assertSame(0, (int) $db->createCommand("SELECT COUNT(*) FROM information_schema.$table WHERE $column=DATABASE()")->queryScalar(), 'Disposable schema must be empty.');
            }

            $class = \m261214_120000_seed_reference_tables::class;
            $dataset = $class::dataset();
            $names = array_keys($dataset);
            $contract = new ReferenceSchema(['db' => $db]);
            // Minimal synthetic actor parent, not a copy of any real user table.
            $db->createCommand()->createTable('{{%user}}', ['id' => 'int NOT NULL PRIMARY KEY'], ReferenceSchema::OPTIONS)->execute();
            $db->createCommand()->insert('{{%user}}', ['id' => 1])->execute();
            foreach (array_slice($names, 0, -1) as $name) {
                $contract->freshTable($name);
            }

            // Last target missing: no earlier table may receive rows.
            $this->assertFalse((new $class(['db' => $db]))->up());
            foreach (array_slice($names, 0, -1) as $name) {
                $this->assertSame([], $this->rows($db, $name));
            }
            $contract->freshTable('course');
            $contract->freshTable('document');
            $db->createCommand()->insert('{{%document}}', ['title' => 'Excluded sentinel', 'uuid' => '00000000-0000-4000-8000-000000000001'])->execute();

            // Actual database collation duplicate validation, no writes.
            $probe = new class(['db' => $db]) extends \m261214_120000_seed_reference_tables {
                public function duplicateProbe(): void
                {
                    $this->assertUniqueTitles('religion', [['title' => 'Islam'], ['title' => 'ISLAM']]);
                }
            };
            try {
                $probe->duplicateProbe();
                $this->fail('Duplicate title was accepted.');
            } catch (\RuntimeException $e) {
                $this->assertSame('Duplicate seed titles: religion', $e->getMessage());
            }

            // Force a real database insertion failure on the last table.
            $db->createCommand('ALTER TABLE {{%course}} ADD CONSTRAINT ck_seed_test_failure CHECK (title <> \'IPA\')')->execute();
            $this->assertFalse((new $class(['db' => $db]))->up());
            foreach ($names as $name) {
                $this->assertSame([], $this->rows($db, $name));
            }
            $db->createCommand('ALTER TABLE {{%course}} DROP CHECK ck_seed_test_failure')->execute();

            // Empty tables with noncanonical AUTO_INCREMENT values.
            $db->createCommand('ALTER TABLE {{%educational_stage}} AUTO_INCREMENT=100')->execute();
            $before = time();
            $this->assertTrue((new $class(['db' => $db]))->up());
            $after = time();
            $uuids = [];
            foreach ($dataset as $name => $expected) {
                $this->assertSeedRows($db, $name, $expected);
                foreach ($this->rows($db, $name) as $row) {
                    $created = strtotime($row['created_at'] . ' UTC');
                    $this->assertGreaterThanOrEqual($before, $created);
                    $this->assertLessThanOrEqual($after, $created);
                    $uuids[] = $row['uuid'];
                }
            }
            $this->assertCount(62, array_unique($uuids));
            $this->assertGreaterThanOrEqual(100, (int) $this->rows($db, 'educational_stage')[0]['id']);

            // All-populated skip, byte-for-byte rows unchanged.
            $snapshot = $this->snapshot($db, $names);
            $this->assertTrue((new $class(['db' => $db]))->up());
            $this->assertSame($snapshot, $this->snapshot($db, $names));

            // Mixed: one empty table and one soft-deleted-only table.
            // Deletes are restricted to this synthetic disposable test schema.
            $db->createCommand()->delete('{{%course}}')->execute();
            $db->createCommand()->update('{{%religion}}', ['is_deleted' => 1, 'deleted_at' => '2000-01-01 00:00:00', 'verlock' => 9])->execute();
            $preserved = $this->snapshot($db, array_diff($names, ['course']));
            $this->assertTrue((new $class(['db' => $db]))->up());
            $this->assertSame($preserved, $this->snapshot($db, array_diff($names, ['course'])));
            $this->assertSeedRows($db, 'course', $dataset['course']);

            // Synthetic non-seed histories: must not be touched by the seed stream.
            // Dispatch through runAction so Yii resolves migrationPath in beforeAction.
            $histories = ['system_db_migration', 'system_rbac_migration', 'system_project_migration', 'system_project_rbac_migration', 'system_project_legacy_migration'];
            foreach ($histories as $history) {
                $db->createCommand()->createTable(ReferenceSchema::table($history), ['version' => 'varchar(180) NOT NULL PRIMARY KEY', 'apply_time' => 'int NULL'], ReferenceSchema::OPTIONS)->execute();
                $db->createCommand()->insert(ReferenceSchema::table($history), ['version' => 'synthetic_baseline', 'apply_time' => 1])->execute();
            }
            $historySnapshot = [];
            foreach ($histories as $history) {
                $historySnapshot[$history] = (new Query())->from(ReferenceSchema::table($history))->all($db);
            }
            $snapshot = $this->snapshot($db, array_merge($names, ['document', 'user']));
            $this->assertSame(ExitCode::OK, $this->controller($db)->runAction('up', [0]));
            $seedHistory = (new Query())->from('{{%system_project_seed_migration}}')->orderBy('version')->all($db);
            $this->assertCount(2, $seedHistory);
            $this->assertContains($class, array_column($seedHistory, 'version'));
            $this->assertSame(ExitCode::OK, $this->controller($db)->runAction('up', [0]));
            $this->assertNotSame(ExitCode::OK, $this->controller($db)->runAction('down', [1]));
            $this->assertSame($seedHistory, (new Query())->from('{{%system_project_seed_migration}}')->orderBy('version')->all($db));
            $this->assertSame($snapshot, $this->snapshot($db, array_merge($names, ['document', 'user'])));
            foreach ($histories as $history) {
                $this->assertSame($historySnapshot[$history], (new Query())->from(ReferenceSchema::table($history))->all($db));
            }
            $this->assertSame(1, (int) $db->createCommand('SELECT @@session.foreign_key_checks')->queryScalar());
        } finally {
            $db->close();
        }
    }
}
