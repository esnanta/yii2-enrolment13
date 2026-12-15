<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use console\components\FixtureMigrations;
use console\controllers\ProjectController;
use Yii;
use yii\console\ExitCode;
use yii\db\Query;
use yii\helpers\FileHelper;

/** Explicitly opt in after installing only the starter-kit migrations on a disposable test schema. */
class ProjectSetupIsolationTest extends Unit
{
    public function testSetupAndRepeatUpdate(): void
    {
        if (env('RUN_PROJECT_SETUP_TEST') !== '1') {
            $this->markTestSkipped('Requires a dedicated starter-kit enrolment_setup_test database.');
        }
        $db = Yii::$app->db;
        $this->assertTrue(YII_ENV_TEST);
        $this->assertSame(env('TEST_DB_DSN'), $db->dsn);
        $this->assertMatchesRegularExpression('/(?:^mysql:|;)dbname=([^;]+)/i', (string) env('DB_DSN'));
        $this->assertStringNotContainsString('enrolment_setup_test', strtolower(env('DB_DSN')));
        $this->assertSame('enrolment_setup_test', $db->createCommand('SELECT DATABASE()')->queryScalar());
        $this->assertNull($db->getTransaction());
        $this->assertSame('t_', $db->tablePrefix);
        $map = Yii::$app->controllerMap;
        Yii::$app->controllerMap = (require Yii::getAlias('@console/config/console.php'))['controllerMap'];
        try {
            $before = $db->schema->getTableNames('', true);
            $users = (new Query())->from('{{%user}}')->select('id')->orderBy('id')->column($db);
            $io = new class ('project', Yii::$app) extends ProjectController {
                public int $questions = 0;
                public bool $approve = false;

                public function confirm($message, $default = false)
                {
                    ++$this->questions;
                    return $this->approve && !$default;
                }
            };
            $error = ExitCode::UNSPECIFIED_ERROR;
            $this->assertSame($error, $io->actionUpdate());
            $this->assertSame(ExitCode::OK, $io->runAction('setup', ['dry-run' => true]));
            $this->assertSame(0, $io->questions);
            $io->dryRun = false;
            $this->assertSame($error, $io->actionSetup());
            $this->assertSame(1, $io->questions);
            $io->interactive = false;
            $this->assertSame($error, $io->actionSetup());
            $this->assertSame($before, $db->schema->getTableNames('', true));
            $io->interactive = true;
            $io->approve = true;
            $this->assertSame(ExitCode::OK, $io->actionSetup());
            $this->assertSame(2, $io->questions);
            $this->assertSame($error, $io->actionSetup());
            $this->assertSame(ExitCode::OK, $io->actionUpdate());
            $this->assertSame(2, $io->questions);
            $this->assertSame($users, (new Query())->from('{{%user}}')->select('id')->orderBy('id')->column($db));
            $this->assertSame('0', (string) (new Query())->from('{{%applicant}}')->count('*', $db));
            $this->assertNull($db->schema->getTableSchema('{{%system_project_seed_migration}}', true));
            $this->assertNull($db->schema->getTableSchema('{{%system_project_legacy_migration}}', true));
            $history = '{{%system_project_migration}}';
            FixtureMigrations::requireHistory($db, $history, FixtureMigrations::PROJECT);
            $entry = (new Query())->from($history)->where(['version' => FixtureMigrations::PROJECT[1]])->one($db);
            try {
                $db->createCommand()->delete($history, ['version' => FixtureMigrations::PROJECT[1]])->execute();
                $io->dryRun = true;
                $this->assertSame($error, $io->actionUpdate());
            } finally {
                $db->createCommand()->insert($history, $entry)->execute();
            }
            FixtureMigrations::requireHistory($db, $history, FixtureMigrations::PROJECT);
            $io->dryRun = false;
            $this->verifyPendingUpdate($io);
        } finally {
            Yii::$app->controllerMap = $map;
        }
    }

    private function verifyPendingUpdate(ProjectController $io): void
    {
        $map = Yii::$app->controllerMap;
        $db = Yii::$app->db;
        $directory = sys_get_temp_dir() . '/enrolment-update-' . bin2hex(random_bytes(8));
        $migration = 'm991201_000000_test_project_update';
        $permission = 'm991201_000001_test_project_permission';
        $history = '{{%system_project_rbac_migration}}';
        $hadRbacHistory = $db->schema->getTableSchema($history, true) !== null;
        $installedPermissions = $hadRbacHistory
            ? (new Query())->select('version')->from($history)->where(['<>', 'version', 'm000000_000000_base'])
                ->orderBy('version')->column($db)
            : [];
        try {
            FileHelper::createDirectory($directory . '/db');
            FileHelper::createDirectory($directory . '/rbac');
            $schemaDirectory = Yii::getAlias($map['project-migrate']['migrationPath']);
            foreach (FixtureMigrations::PROJECT as $version) {
                copy("$schemaDirectory/$version.php", "$directory/db/$version.php");
            }
            $rbacDirectory = Yii::getAlias($map['project-rbac-migrate']['migrationPath']);
            foreach ($installedPermissions as $version) {
                copy("$rbacDirectory/$version.php", "$directory/rbac/$version.php");
            }
            file_put_contents("$directory/db/$migration.php", <<<'PHPFILE'
<?php
class m991201_000000_test_project_update extends \yii\db\Migration
{
    public static bool $allow = false;

    public function up()
    {
        if (!self::$allow) {
            return false;
        }
        $this->createTable('{{%test_project_update}}', ['id' => $this->primaryKey()]);
        return true;
    }
}
PHPFILE
            );
            file_put_contents("$directory/rbac/$permission.php", <<<'PHPFILE'
<?php
class m991201_000001_test_project_permission extends \common\rbac\Migration
{
    public function up()
    {
        $this->auth->add($this->auth->createPermission('testProject.update'));
    }
}
PHPFILE
            );
            Yii::$app->controllerMap['project-migrate']['migrationPath'] = "$directory/db";
            Yii::$app->controllerMap['project-rbac-migrate']['migrationPath'] = "$directory/rbac";
            $table = '{{%test_project_update}}';
            $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $io->actionUpdate());
            $this->assertNull($db->schema->getTableSchema($table, true));
            if ($hadRbacHistory) {
                FixtureMigrations::requireHistory($db, $history, $installedPermissions);
            } else {
                $this->assertNull($db->schema->getTableSchema($history, true));
            }
            $this->assertNull(Yii::$app->authManager->getPermission('testProject.update'));
            $this->assertSame(3, $io->questions);

            \m991201_000000_test_project_update::$allow = true;
            $this->assertSame(ExitCode::OK, $io->actionUpdate());
            $this->assertNotNull($db->schema->getTableSchema($table, true));
            $this->assertNotNull(Yii::$app->authManager->getPermission('testProject.update'));
            FixtureMigrations::requireHistory($db, $history, [...$installedPermissions, $permission]);
            FixtureMigrations::requireHistory($db, '{{%system_project_migration}}', [...FixtureMigrations::PROJECT, $migration]);
            $this->assertSame(ExitCode::OK, $io->actionUpdate());
            $this->assertSame(4, $io->questions);
        } finally {
            Yii::$app->controllerMap = $map;
            FileHelper::removeDirectory($directory);
        }
    }
}
