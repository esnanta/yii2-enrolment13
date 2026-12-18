<?php

namespace console\controllers;

use console\components\FixtureMigrations;
use console\components\ProjectDatabaseInspector;
use console\components\ProjectDatabaseIdentity;
use console\components\ProjectMigrationRunner;
use RuntimeException;
use InvalidArgumentException;
use Symfony\Component\Process\Process;
use Throwable;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

/**
 * Project-specific console operations.
 */
class ProjectController extends Controller
{
    use \console\components\FixtureOutput;

    private const FIXTURE = '@common/migrations/project/seed/sql/zttrhcuc_psb.sql';
    private const FIXTURE_BLOB = 'deb28745cbbc77d4b8ba4ed1bba2410f43bbc096';
    /**
     * @var bool Show detailed migration output during fixture replay.
     */
    public bool $verbose = false;
    private ?array $replayTarget = null;

    /**
     * @var bool Print the migration plan without applying it or creating history.
     */
    public bool $dryRun = false;
    private ?array $conversion = null;

    /**
     * Install project schema and permissions after app/setup.
     */
    public function actionSetup(): int
    {
        return $this->runProject(true);
    }

    /**
     * Update the configured application database or convert the audited legacy source.
     */
    public function actionUpdate(): int
    {
        return $this->runProject(false);
    }

    private function runProject(bool $setup): int
    {
        $db = Yii::$app->db;
        try {
            $inspector = new ProjectDatabaseInspector($db, Yii::$app->controllerMap);
            $plan = $inspector->inspect($setup);
            $target = $plan['target'];
            $this->stdout("Target: {$target['db']} (server {$target['server']})\nState: {$plan['state']}\n");
            if ($plan['state'] === 'raw legacy') {
                return $this->convertSource($inspector, $plan);
            }
            foreach ($plan['pending'] as $route => $versions) {
                $this->stdout("$route: " . count($versions) . " pending\n");
                foreach ($versions as $version) {
                    $this->stdout("  $version\n");
                }
            }
            if (!array_filter($plan['pending'])) {
                $this->stdout("Database is up to date. No changes made.\n");
                return ExitCode::OK;
            }
            if ($this->dryRun) {
                $this->stdout("Dry run. No changes made.\n");
                return ExitCode::OK;
            }
            if (!$this->interactive
                || !$this->confirm('Target verified, backup ready and writers stopped? Apply this plan?', false)) {
                $this->stderr("Cancelled before migration.\n");
                return ExitCode::UNSPECIFIED_ERROR;
            }
            (new ProjectMigrationRunner($inspector, $db))->apply($setup, $plan);
            $this->stdout("Project schema and migration histories verified.\n");
            return ExitCode::OK;
        } catch (\DomainException $e) {
            $this->stderr($e->getMessage() . "\n");
        } catch (Throwable $e) {
            $this->stderr("Project migration failed. Check connectivity, schema and migration history before retrying.\n");
        }
        return ExitCode::UNSPECIFIED_ERROR;
    }

    /** Convert only the known source, never import files or clear the selected database. */
    private function convertSource(ProjectDatabaseInspector $inspector, array $plan): int
    {
        $db = Yii::$app->db;
        if (!in_array(YII_ENV, ['dev', 'test', 'prod'], true)) {
            throw new \DomainException('Raw conversion requires a dev, test or production environment.');
        }
        try {
            $target = self::parseDsn($db->dsn);
        } catch (InvalidArgumentException $e) {
            throw new \DomainException('Conversion requires a MySQL host, optional port and dbname.');
        }
        if ($target['dbname'] !== $plan['target']['db']) {
            throw new \DomainException('Unexpected conversion database.');
        }
        $this->conversion = ['target' => $target, 'server' => $plan['target']['server']];
        try {
            $admin = $this->inspectSource($inspector);
            $this->stdout("Convert accounts, pages, references and applicants, reconcile histories and rebuild RBAC.\n");
            $this->stdout("DROP the following 12 tables. Keep tx_migration and physical files.\n");
            $rbac = FixtureMigrations::CLEANUP;
            require_once Yii::getAlias("@common/migrations/project/legacy/$rbac.php");
            $this->stdout(implode(', ', $rbac::TABLES) . "\n");
            $class = FixtureMigrations::OBSOLETE;
            require_once Yii::getAlias("@common/migrations/project/legacy/$class.php");
            $this->stdout(implode(', ', array_keys($class::CANDIDATES)) . "\n");
            foreach ($plan['pending']['project-rbac-migrate'] as $version) {
                $this->stdout("Apply project RBAC after legacy cleanup: $version\n");
            }
            if ($this->dryRun) {
                $this->stdout("Dry run. Conversion stages will perform additional checks before each migration.\n");
                return ExitCode::OK;
            }
            if (!$this->interactive || !defined('STDIN') || !stream_isatty(STDIN) || !stream_isatty(STDOUT)
                || !$this->confirm('Restorable backup verified, writers stopped and target approved for irreversible conversion?', false)
                || !$this->confirmAdministrator($admin)) {
                throw new \DomainException('Conversion cancelled before changes.');
            }
            if ($inspector->inspect(false) !== $plan || $this->inspectSource($inspector) !== $admin) {
                throw new \DomainException('Legacy source changed after approval.');
            }
            $this->conversion['admin'] = $admin;
            $runner = new \console\components\LegacyFixtureRunner();
            $result = $runner->convert($this, fn (string $action) => $this->executeStage($target, $action));
            if ($result !== ExitCode::OK) {
                return $result;
            }
            $db->schema->refresh();
            $after = $inspector->inspect(false);
            if ($after['state'] !== 'converted legacy' || $after['target'] !== $plan['target']
                || array_filter($after['pending']) !== array_filter($plan['pending'])) {
                throw new \DomainException('Inspect the converted database and pending migrations.');
            }
            if (array_filter($after['pending'])) {
                (new ProjectMigrationRunner($inspector, $db))->apply(false, $after);
            }
            $this->stdout("Legacy conversion and migration histories verified.\n");
            return ExitCode::OK;
        } finally {
            $this->conversion = null;
        }
    }

    private function inspectSource(ProjectDatabaseInspector $inspector): array
    {
        [$target, $arguments, $password] = $this->legacyConnection();
        $objects = $this->inventory($arguments, $password, $target['dbname']);
        if (count($objects) !== count(ProjectDatabaseInspector::LEGACY_TABLES)) {
            throw new \DomainException('Unexpected objects on the legacy database.');
        }
        if ($this->runMysql($arguments, $password,
            'SELECT COUNT(*) FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE();'
        ) !== '39') {
            throw new \DomainException('Unexpected legacy foreign keys.');
        }
        $db = Yii::$app->db;
        $path = Yii::getAlias('@common/migrations/project/legacy');
        if (!FixtureMigrations::matches($path, ["$path/" . FixtureMigrations::LEGACY[0] . '.php'])
            || ProjectDatabaseIdentity::read($db) !== $this->conversion['server']
            || (new \yii\db\Query())->from('tx_session')->where('expire >= UNIX_TIMESTAMP()')->exists($db)) {
            throw new \DomainException('Check migration inventory, server and active legacy sessions.');
        }
        return $inspector->sourceAdministrator();
    }

    public function options($actionID)
    {
        $options = parent::options($actionID);
        if ($actionID === 'replay-legacy') {
            $options[] = 'verbose';
        }
        if (in_array($actionID, ['setup', 'update'], true)) {
            $options[] = 'dryRun';
        }
        return $options;
    }

    /**
     * Import and convert an empty disposable TEST_DB, then request RBAC approval.
     */
    public function actionReplayLegacy(): int
    {
        if (!in_array(YII_ENV, ['dev', 'test'], true) || !$this->interactive
            || !defined('STDIN') || !stream_isatty(STDIN) || !stream_isatty(STDOUT)
            || $this->replayTarget !== null
            || env('DB_TABLE_PREFIX') !== 't_' || env('DB_CHARSET', 'utf8mb4') !== 'utf8mb4') {
            $this->stderr("Replay requires interactive dev/test, t_ prefix and utf8mb4.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }

        try {
            [$target, $arguments, $password] = $this->testConnection();
            $this->assertEmptyTarget($arguments, $password, $target['dbname']);
        } catch (Throwable $e) {
            $this->stderr("Replay requires a verified empty, isolated TEST_DB. No changes made.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $this->stdout("Environment: " . YII_ENV . "\nTarget: {$target['host']}:{$target['port']}/{$target['dbname']}\n");
        $this->stdout("Prefix: tx_ -> t_\n");
        $runner = new \console\components\LegacyFixtureRunner();
        return $runner->run($this, function (string $action) use ($target): int {
            return $this->executeStage($target, $action);
        });
    }

    private function executeStage(array $target, string $action): int
    {
        $this->replayTarget = $target;
        $this->quietFixture = !$this->verbose;
        $level = ob_get_level();
        try {
            if ($this->quietFixture) {
                // Yii migrations also print DDL progress with echo.
                ob_start(static fn ($output) => '', 8192);
            }
            return $this->runAction($action) ?? ExitCode::UNSPECIFIED_ERROR;
        } finally {
            $this->replayTarget = null;
            $this->quietFixture = false;
            while (ob_get_level() > $level) {
                ob_end_clean();
            }
        }
    }

    private function confirmFixture(string $message): bool
    {
        return $this->replayTarget !== null || $this->confirm($message, false);
    }

    /**
     * Imports the audited legacy fixture into an empty, isolated TEST_DB database.
     */
    public function actionImportLegacy(): int
    {
        if (!in_array(YII_ENV, ['dev', 'test'], true) || !$this->interactive
            || !defined('STDIN') || !stream_isatty(STDIN)) {
            $this->stderr("Import requires a dev/test environment and an interactive terminal.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $started = false;
        $stage = 'SQL execution';

        try {
            [$target, $arguments, $password] = $this->testConnection();
            $fixture = Yii::getAlias(self::FIXTURE);
            $sql = is_readable($fixture) ? file_get_contents($fixture) : false;
            if ($sql === false || sha1('blob ' . strlen($sql) . "\0" . $sql) !== self::FIXTURE_BLOB) {
                throw new RuntimeException('Audited fixture is missing or has changed.');
            }

            $this->assertEmptyTarget($arguments, $password, $target['dbname']);
            $this->stdout("Target: {$target['host']}:{$target['port']}/{$target['dbname']}\n");
            $this->stdout("Use only an isolated disposable database with no concurrent writers.\n");
            $this->stdout("The fixture contains sensitive legacy data; restrict access.\n");
            $this->stdout("Legacy foreign key violations will be preserved and audited; do not use this schema operationally.\n");

            if (!$this->confirmFixture('Import legacy fixture into this database?')) {
                $this->stderr("Import cancelled.\n");
                return ExitCode::UNSPECIFIED_ERROR;
            }

            // Recheck after confirmation using exactly the same CLI connection options.
            $this->assertEmptyTarget($arguments, $password, $target['dbname']);
            $started = true;
            if ($this->runMysql($arguments, $password, self::fixtureImportSql($sql)) !== '1') {
                throw new RuntimeException('Foreign key checks were not verified as restored.');
            }
            $stage = 'schema verification';
            $this->verifyImport($arguments, $password, $target['dbname']);
            $stage = 'foreign key orphan audit';
            $this->auditOrphans($arguments, $password);

            return ExitCode::OK;
        } catch (Throwable $exception) {
            // Never print driver/process exceptions, SQL, child output or credentials.
            if ($started) {
                $this->stderr("Import failed during {$stage}. Inspect the disposable target; do not retry on partial data.\n");
            } else {
                $this->stderr("Import refused: check the test DSN, credentials, audited fixture, mysql client and empty target.\n");
            }

            return ExitCode::UNSPECIFIED_ERROR;
        }
    }

    /**
     * Removes all objects from an isolated disposable TEST_DB schema.
     */
    public function actionClearDb(): int
    {
        if (!in_array(YII_ENV, ['dev', 'test'], true) || !$this->interactive
            || !defined('STDIN') || !stream_isatty(STDIN)) {
            $this->stderr("Clear requires a dev/test environment and an interactive terminal.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $started = false;
        try {
            [$target, $arguments, $password] = $this->testConnection();
            $database = $target['dbname'];
            $objects = $this->inventory($arguments, $password, $database);
            $sql = self::clearSql($database, $objects);

            $this->stdout("Target: {$target['host']}:{$target['port']}/{$database}\n");
            $this->stdout('Objects to remove: ' . count($objects) . "\n");
            $this->stdout("All data will be lost. Back up if needed; stop all concurrent writers.\n");
            if (!$this->confirm('Clear all objects from this database?', false)) {
                $this->stderr("Clear cancelled.\n");
                return ExitCode::UNSPECIFIED_ERROR;
            }

            if ($objects !== $this->inventory($arguments, $password, $database)) {
                throw new RuntimeException('Target inventory changed.');
            }
            $started = true;
            $this->runMysql($arguments, $password, $sql, false);
            $this->assertEmptyTarget($arguments, $password, $database);
            $this->stdout("Target verified empty.\n");

            return ExitCode::OK;
        } catch (Throwable $exception) {
            $this->stderr($started
                ? "Clear or verification failed. Inspect partial state before retrying.\n"
                : "Clear refused: check the isolated test target, privileges and schema inventory.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }

    /**
     * Run the Batch 06 migration on the isolated fixture, not the application DB.
     */
    public function actionConvertPrefix(): int
    {
        if (!$this->canRunLegacyStage() || !$this->interactive
            || !defined('STDIN') || !stream_isatty(STDIN)) {
            $this->stderr("Conversion requires a dev/test environment and an interactive terminal.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }

        try {
            [$target, , $password] = $this->legacyConnection();
            if (env('DB_TABLE_PREFIX') !== 't_') {
                throw new RuntimeException('Expected target prefix t_.');
            }
            $path = Yii::getAlias('@common/migrations/project/legacy');
            if (!FixtureMigrations::matches($path, [$path . '/m261213_120000_convert_legacy_prefix.php'])) {
                throw new RuntimeException('Unexpected legacy migration inventory.');
            }

            $this->stdout("Target: {$target['host']}:{$target['port']}/{$target['dbname']}\n");
            $this->stdout("Back up the fixture and stop concurrent writers. Only Batch 06 will run.\n");
            if (!$this->confirmFixture('Convert retained legacy table prefixes?')) {
                $this->stderr("Conversion cancelled.\n");
                return ExitCode::UNSPECIFIED_ERROR;
            }

            $db = $this->legacyDatabase($password);
            try {
                if ($db->createCommand('SELECT DATABASE()')->queryScalar() !== $target['dbname']) {
                    throw new RuntimeException('Unexpected database.');
                }
                if ($db->schema->getTableSchema('{{%system_project_legacy_migration}}', true)) {
                    throw new RuntimeException('Prefix conversion requires an imported fixture without history.');
                }
                $controller = new ProjectLegacyMigrateController('project-legacy-migrate', Yii::$app, [
                    'quietFixture' => $this->quietFixture,
                    'db' => $db,
                    'migrationPath' => $path,
                    'migrationTable' => '{{%system_project_legacy_migration}}',
                    'interactive' => false,
                ]);
                return (int) $controller->runAction('up', [1]);
            } finally {
                $db->close();
            }
        } catch (Throwable $exception) {
            $this->stderr("Conversion refused or failed. Inspect the fixture and migration history before retrying.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }

    /**
     * Run Batch 07 only on the isolated fixture after Batch 06.
     */
    public function actionConvertIdentity(): int
    {
        if (!$this->canRunLegacyStage() || !$this->interactive
            || !defined('STDIN') || !stream_isatty(STDIN)) {
            $this->stderr("Conversion requires a dev/test environment and an interactive terminal.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }

        try {
            [$target, , $password] = $this->legacyConnection();
            if (env('DB_TABLE_PREFIX') !== 't_') {
                throw new RuntimeException('Expected target prefix t_.');
            }
            $path = Yii::getAlias('@common/migrations/project/legacy');
            if (!FixtureMigrations::matches($path, [
                $path . '/m261213_120000_convert_legacy_prefix.php',
                $path . '/m261213_121000_adapt_legacy_user.php',
                $path . '/m261213_122000_adapt_legacy_profile.php',
            ])) {
                throw new RuntimeException('Unexpected legacy migration inventory.');
            }

            $this->stdout("Target: {$target['host']}:{$target['port']}/{$target['dbname']}\n");
            $this->stdout("Back up the fixture and stop concurrent writers. Only Batch 07 will run; legacy-only identity columns will be removed.\n");
            if (!$this->confirmFixture('Convert user and profile to starter-kit schema?')) {
                $this->stderr("Conversion cancelled.\n");
                return ExitCode::UNSPECIFIED_ERROR;
            }

            $db = $this->legacyDatabase($password);
            try {
                if ($db->createCommand('SELECT DATABASE()')->queryScalar() !== $target['dbname']) {
                    throw new RuntimeException('Unexpected database.');
                }
                $history = '{{%system_project_legacy_migration}}';
                if (!$db->schema->getTableSchema($history, true)) {
                    throw new RuntimeException('Batch 06 history required.');
                }
                $versions = (new \yii\db\Query())->select('version')->from($history)->orderBy('version')->column($db);
                $expected = ['m000000_000000_base', 'm261213_120000_convert_legacy_prefix'];
                if ($versions !== $expected) {
                    throw new RuntimeException('Expected only completed Batch 06; inspect history.');
                }
                $tooLong = (new \yii\db\Query())->from('{{%user}}')->where('CHAR_LENGTH([[username]]) > 255')->count('*', $db);
                if ((int) $tooLong !== 0) {
                    $this->stderr("{$tooLong} usernames exceed 255 characters. No migration executed.\n");
                    return ExitCode::UNSPECIFIED_ERROR;
                }
                $controller = new ProjectLegacyMigrateController('project-legacy-migrate', Yii::$app, [
                    'quietFixture' => $this->quietFixture,
                    'db' => $db,
                    'migrationPath' => $path,
                    'migrationTable' => '{{%system_project_legacy_migration}}',
                    'interactive' => false,
                ]);
                return (int) $controller->runAction('up', [2]);
            } finally {
                $db->close();
            }
        } catch (Throwable $exception) {
            $this->stderr("Conversion refused or failed. Inspect the fixture and migration history before retrying.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }


    /**
     * Read-only Batch 08 audit on the isolated fixture.
     */
    public function actionAuditStarterKit(): int
    {
        if (!$this->canRunLegacyStage()) {
            $this->stderr("Audit requires dev/test.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }

        try {
            [$target, $arguments, $password] = $this->legacyConnection();
            if (env('DB_TABLE_PREFIX') !== 't_') {
                throw new RuntimeException('Expected target prefix t_.');
            }
            // Also reject cross-schema foreign keys before reading fixture metadata.
            $this->inventory($arguments, $password, $target['dbname']);
            $sql = file_get_contents(Yii::getAlias('@common/../todo/migration-batch-08-check.sql'));
            if ($sql === false) {
                throw new RuntimeException('Audit SQL unavailable.');
            }
            $this->stdout("Target: {$target['host']}:{$target['port']}/{$target['dbname']}\n");
            $this->stdout($this->runMysql($arguments, $password, $sql) . "\n");
            return ExitCode::OK;
        } catch (Throwable $exception) {
            $this->stderr("Audit failed: inspect the isolated fixture and Batch 07 prerequisites. No migrations executed.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }


    /**
     * Convert only legacy pages on the isolated Batch 07 fixture.
     */
    public function actionReconcilePage(): int
    {
        if (!$this->canRunLegacyStage() || !$this->interactive
            || !defined('STDIN') || !stream_isatty(STDIN)) {
            $this->stderr("Page conversion requires dev/test and an interactive terminal.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
        try {
            [$target, $arguments, $password] = $this->legacyConnection();
            if (env('DB_TABLE_PREFIX') !== 't_') {
                throw new RuntimeException('Expected target prefix t_.');
            }
            $this->inventory($arguments, $password, $target['dbname']);
            $path = Yii::getAlias('@common/migrations/project/legacy');
            $expected = ['m000000_000000_base', 'm261213_120000_convert_legacy_prefix',
                'm261213_121000_adapt_legacy_user', 'm261213_122000_adapt_legacy_profile'];
            $files = array_map(static fn ($v) => $path . '/' . $v . '.php', array_slice($expected, 1));
            $files[] = $path . '/m261213_125000_reconcile_legacy_page.php';
            if (!FixtureMigrations::matches($path, $files)) {
                throw new RuntimeException('Unexpected legacy migration inventory.');
            }
            $db = $this->legacyDatabase($password);
            try {
                if ($db->createCommand('SELECT DATABASE()')->queryScalar() !== $target['dbname']) {
                    throw new RuntimeException('Unexpected database.');
                }
                $history = '{{%system_project_legacy_migration}}';
                $versions = (new \yii\db\Query())->select('version')->from($history)->orderBy('version')->column($db);
                if ($versions !== $expected) {
                    throw new RuntimeException('Expected exactly completed Batch 07.');
                }
                foreach (['{{%system_db_migration}}', '{{%system_rbac_migration}}'] as $table) {
                    if ($db->schema->getTableSchema($table, true)) {
                        throw new RuntimeException('Unexpected starter-kit history.');
                    }
                }
                $this->stdout("Target: {$target['host']}:{$target['port']}/{$target['dbname']}\n");
                $this->stdout("Verify a protected restorable backup, stop concurrent writers. Legacy-only page fields will be removed; all pages become draft.\n");
                if (!$this->confirmFixture('Convert legacy pages with verified backup?')) {
                    return ExitCode::UNSPECIFIED_ERROR;
                }
                $controller = new ProjectLegacyMigrateController('project-legacy-migrate', Yii::$app, [
                    'quietFixture' => $this->quietFixture,
                    'db' => $db, 'migrationPath' => $path, 'migrationTable' => $history, 'interactive' => false,
                ]);
                return (int) $controller->runAction('up', [1]);
            } finally {
                $db->close();
            }
        } catch (Throwable $exception) {
            $this->stderr("Page conversion refused or failed. Inspect partial state; do not retry blindly.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }


    /**
     * Reconcile starter-kit DB history and seed on the isolated post-page fixture.
     */
    public function actionReconcileStarterKit(): int
    {
        if (!$this->canRunLegacyStage() || !$this->interactive
            || !defined('STDIN') || !stream_isatty(STDIN)) {
            $this->stderr("Reconciliation requires dev/test and an interactive terminal.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
        $db = null;
        $targets = [];
        $auth = null;
        $oldAuthDb = null;
        $stage = 'connection and inventory';
        try {
            [$target,$arguments,$password] = $this->legacyConnection();
            if (env('DB_TABLE_PREFIX') !== 't_') {
                throw new RuntimeException('Expected target prefix t_.');
            }
            $this->inventory($arguments,$password,$target['dbname']);
            $db = $this->legacyDatabase($password);
            if ($db->createCommand('SELECT DATABASE()')->queryScalar() !== $target['dbname']) {
                throw new RuntimeException('Unexpected database.');
            }
            $expected = ['m000000_000000_base','m261213_120000_convert_legacy_prefix',
                'm261213_121000_adapt_legacy_user','m261213_122000_adapt_legacy_profile',
                'm261213_125000_reconcile_legacy_page'];
            $actual = (new \yii\db\Query())->select('version')->from('{{%system_project_legacy_migration}}')->orderBy('version')->column($db);
            $path = Yii::getAlias('@common/migrations/project/legacy');
            $files = array_map(static fn ($v)=>$path.'/'.$v.'.php',array_slice($expected,1));
            $files[] = $path.'/m261213_130000_reconcile_starter_kit_seed.php';
            if ($actual !== $expected || !FixtureMigrations::matches($path, $files)) {
                throw new RuntimeException('Unexpected legacy history or inventory.');
            }
            $runner = new \console\components\StarterKitReconciler('reconcile-starter-kit',Yii::$app,[
                'quietFixture' => $this->quietFixture,
                'db'=>$db,'migrationPath'=>Yii::getAlias('@common/migrations/db'),
                'migrationTable'=>'{{%system_db_migration}}','interactive'=>false,
            ]);
            $stage = 'starter-kit schema preflight';
            $runner->preflight();
            $stage = 'RBAC and logging configuration';
            $auth = Yii::$app->getAuthManager();
            if (!$auth instanceof \yii\rbac\DbManager || $auth->ruleTable !== '{{%rbac_auth_rule}}'
                || $auth->itemTable !== '{{%rbac_auth_item}}' || $auth->itemChildTable !== '{{%rbac_auth_item_child}}'
                || $auth->assignmentTable !== '{{%rbac_auth_assignment}}') {
                throw new RuntimeException('Unexpected RBAC configuration.');
            }
            foreach (Yii::$app->getLog()->targets as $logTarget) {
                if ($logTarget instanceof \yii\log\DbTarget) {
                    if ($logTarget->logTable !== '{{%system_log}}') {
                        throw new RuntimeException('Unexpected DB log target.');
                    }
                    $targets[] = [$logTarget,$logTarget->db,$logTarget->enabled];
                }
            }
            if (!$targets) {
                throw new RuntimeException('Missing DB log target.');
            }
            $this->stdout("Target: {$target['host']}:{$target['port']}/{$target['dbname']}\n");
            $this->stdout("Verify protected restorable backup and stop all concurrent writers. No legacy RBAC assignments will be migrated.\n");
            if (!$this->confirmFixture('Reconcile starter-kit DB and seed?')) {
                return ExitCode::UNSPECIFIED_ERROR;
            }
            // Vendor migrations resolve these components rather than their own db.
            $oldAuthDb = $auth->db;
            $auth->db = $db;
            foreach ($targets as [$logTarget]) {
                $logTarget->db = $db;
                $logTarget->enabled = false;
            }
            $stage = 'starter-kit migration and seed reconciliation';
            $runner->reconcile();
            $this->stdout("Starter-kit DB reconciliation complete: 16 versions; RBAC assignments deferred.\n");
            return ExitCode::OK;
        } catch (Throwable $exception) {
            $this->stderr("Reconciliation failed at $stage. " . self::safeMigrationDiagnostic($exception)
                . "Inspect fixture and history; restore backup after partial DDL. Do not retry blindly.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        } finally {
            if ($auth !== null && $oldAuthDb !== null) {
                $auth->db = $oldAuthDb;
            }
            foreach ($targets as [$logTarget,$oldDb,$enabled]) {
                $logTarget->db = $oldDb;
                $logTarget->enabled = $enabled;
            }
            if ($db !== null) {
                $db->close();
            }
        }
    }


    /**
     * Verify the completed Batch 08 fixture without creating history or changing RBAC.
     */
    public function actionVerifyStarterKit(): int
    {
        if (!$this->canRunLegacyStage()) {
            $this->stderr("Verification requires dev/test.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
        try {
            [$target, $arguments, $password] = $this->legacyConnection();
            if (env('DB_TABLE_PREFIX') !== 't_') {
                throw new RuntimeException('Expected target prefix t_.');
            }
            $this->inventory($arguments, $password, $target['dbname']);
            $sql = file_get_contents(Yii::getAlias('@common/../todo/migration-batch-08-verify.sql'));
            if ($sql === false) {
                throw new RuntimeException('Verification SQL unavailable.');
            }
            $output = $this->runMysql($arguments, $password, $sql);
            $this->stdout("Target: {$target['host']}:{$target['port']}/{$target['dbname']}\n");
            $this->stdout($output . "\n");
            $expected = [
                'BASE_HISTORY' => '17', 'BASE_VERSIONS' => '16', 'LEGACY_HISTORY' => '6',
                'LEGACY_VERSIONS' => '5', 'OLD_HISTORY' => '8', 'USERS' => '1114', 'INACTIVE' => '756',
                'ACTIVE' => '358', 'DELETED' => '0', 'PROFILES' => '1114',
                'MISSING_PROFILES' => '0', 'ORPHAN_PROFILES' => '0', 'PAGES' => '7',
                'DRAFT_PAGES' => '7',
                'DUPLICATE_SLUGS' => '0', 'PAGE_BODY_LONGTEXT' => '1',
                'KEY_SETTINGS' => '5', 'EXPECTED_SETTINGS' => '5', 'NEWS' => '1',
                'MENU' => '1', 'WELCOME' => '1', 'CAROUSEL' => '1', 'CAROUSEL_ITEMS' => '0',
                'ADS' => '0', 'TIMELINE' => '0', 'USER_TOKEN' => '0',
                'RBAC_RULES' => '0', 'RBAC_ITEMS' => '0', 'RBAC_CHILDREN' => '0',
                'RBAC_ASSIGNMENTS' => '0', 'RBAC_HISTORY_TABLE' => '0',
                'LEGACY_RBAC_CHILD_ORPHANS' => '6', 'LEGACY_RBAC_PARENT_ORPHANS' => '0',
                'LEGACY_RBAC_ASSIGNMENT_ORPHANS' => '0', 'REQUIRED_INDEXES' => '5',
                'PROFILE_FK' => '1', 'RBAC_FKS' => '4',
            ];
            $actual = [];
            foreach (explode("\n", $output) as $line) {
                $parts = explode("\t", $line);
                if (count($parts) !== 2 || isset($actual[$parts[0]])) {
                    throw new RuntimeException('Unexpected verification output.');
                }
                $actual[$parts[0]] = $parts[1];
            }
            foreach ($expected as $key => $value) {
                if (($actual[$key] ?? null) !== $value) {
                    $this->stderr("Verification mismatch: {$key} (expected {$value}).\n");
                    return ExitCode::UNSPECIFIED_ERROR;
                }
            }
            if (!isset($actual['EMPTY_BODIES'], $actual['LARGE_BODIES'])
                || !ctype_digit($actual['EMPTY_BODIES']) || (int)$actual['EMPTY_BODIES'] < 2
                || !ctype_digit($actual['LARGE_BODIES']) || (int)$actual['LARGE_BODIES'] < 2
                || count($actual) !== count($expected) + 2) {
                throw new RuntimeException('Unexpected verification metrics.');
            }
            $this->stdout("Batch 08 fixture verification passed; RBAC migration deferred to Batch 12.\n");
            return ExitCode::OK;
        } catch (Throwable $exception) {
            $this->stderr("Verification refused or failed. Inspect the isolated fixture; no migration executed.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }


    /**
     * Audit the 14 retained Batch 09 reference tables on the isolated fixture.
     */
    public function actionAuditReferenceTables(): int
    {
        if (!$this->canRunLegacyStage()) {
            $this->stderr("Audit requires dev/test.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
        try {
            [$target, $arguments, $password] = $this->legacyConnection();
            if (env('DB_TABLE_PREFIX') !== 't_' || env('DB_CHARSET', 'utf8mb4') !== 'utf8mb4') {
                throw new RuntimeException('Expected t_ prefix and utf8mb4 charset.');
            }
            $this->inventory($arguments, $password, $target['dbname']);
            $history = $this->runMysql($arguments, $password,
                'SELECT COUNT(*) FROM t_system_db_migration;'
                . 'SELECT COUNT(*) FROM t_system_project_legacy_migration;'
                . "SELECT COUNT(*) FROM t_system_project_legacy_migration WHERE version='m261213_130000_reconcile_starter_kit_seed';");
            if ($history !== "17\n6\n1") {
                throw new RuntimeException('Expected completed Batch 08 fixture history.');
            }
            $sql = file_get_contents(Yii::getAlias('@common/../todo/migration-batch-09-check.sql'));
            if ($sql === false) {
                throw new RuntimeException('Audit SQL unavailable.');
            }
            $this->stdout("Target: {$target['host']}:{$target['port']}/{$target['dbname']}\n");
            $this->stdout($this->runMysql($arguments, $password, $sql) . "\n");
            $this->stdout("Batch 09 reference audit completed; no schema or data changed.\n");
            return ExitCode::OK;
        } catch (Throwable $exception) {
            $this->stderr("Reference audit refused or failed. Inspect the isolated fixture and Batch 08 history.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }


    /**
     * Read-only preflight for Batch 09 legacy conversion; report mapping blockers.
     */
    public function actionPreflightReferences(): int
    {
        if (!$this->canRunLegacyStage()) {
            return ExitCode::UNSPECIFIED_ERROR;
        }
        $db=null;
        try {
            [$target,$arguments,$password]=$this->legacyConnection();
            if (env('DB_TABLE_PREFIX')!=='t_' || env('DB_CHARSET','utf8mb4')!=='utf8mb4') {
                throw new RuntimeException('Unexpected fixture configuration.');
            }
            $this->inventory($arguments,$password,$target['dbname']);
            $db=$this->legacyDatabase($password);
            if ($db->createCommand('SELECT DATABASE()')->queryScalar()!==$target['dbname']) {
                throw new RuntimeException('Unexpected database.');
            }
            $versions=(new \yii\db\Query())->select('version')->from('{{%system_project_legacy_migration}}')->orderBy('version')->column($db);
            if ($versions!==['m000000_000000_base','m261213_120000_convert_legacy_prefix','m261213_121000_adapt_legacy_user',
                'm261213_122000_adapt_legacy_profile','m261213_125000_reconcile_legacy_page','m261213_130000_reconcile_starter_kit_seed']) {
                throw new RuntimeException('Expected exact Batch 08 history.');
            }
            require_once Yii::getAlias('@common/migrations/project/legacy/m261213_141000_reconcile_reference_tables.php');
            $migration=new \m261213_141000_reconcile_reference_tables(['db'=>$db]);
            $migration->preflight();
            $this->stdout("Reference preflight passed; no data or schema changed.\n");
            return ExitCode::OK;
        } catch (Throwable $e) {
            $this->stderr("Reference preflight refused or blocked. No migration executed.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        } finally {
            if ($db!==null) {
                $db->close();
            }
        }
    }


    /**
     * Convert the isolated post-Batch-08 reference fixture only.
     */
    public function actionReconcileReferences(): int
    {
        if (!$this->canRunLegacyStage() || !$this->interactive
            || !defined('STDIN') || !stream_isatty(STDIN)) {
            $this->stderr("Reference conversion requires dev/test and an interactive terminal.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
        $db=null;
        try {
            [$target,$arguments,$password]=$this->legacyConnection();
            if (env('DB_TABLE_PREFIX')!=='t_' || env('DB_CHARSET','utf8mb4')!=='utf8mb4') {
                throw new RuntimeException('Unexpected fixture configuration.');
            }
            $this->inventory($arguments,$password,$target['dbname']);
            $db=$this->legacyDatabase($password);
            if ($db->createCommand('SELECT DATABASE()')->queryScalar()!==$target['dbname']) {
                throw new RuntimeException('Unexpected database.');
            }
            $expected=['m000000_000000_base','m261213_120000_convert_legacy_prefix','m261213_121000_adapt_legacy_user',
                'm261213_122000_adapt_legacy_profile','m261213_125000_reconcile_legacy_page','m261213_130000_reconcile_starter_kit_seed'];
            $versions=(new \yii\db\Query())->select('version')->from('{{%system_project_legacy_migration}}')->orderBy('version')->column($db);
            $path=Yii::getAlias('@common/migrations/project/legacy');
            $next='m261213_141000_reconcile_reference_tables';
            $files=array_map(static fn($v)=>$path.'/'.$v.'.php',array_merge(array_slice($expected,1),[$next]));
            if ($versions!==$expected || !FixtureMigrations::matches($path, $files)
                || (int)(new \yii\db\Query())->from('{{%system_db_migration}}')->count('*',$db)!==17
                || $db->schema->getTableSchema('{{%system_rbac_migration}}',true)
                || $db->schema->getTableSchema('{{%system_project_migration}}',true)) {
                throw new RuntimeException('Unexpected fixture history or inventory.');
            }
            require_once $path.'/'.$next.'.php';
            $migration=new \m261213_141000_reconcile_reference_tables(['db'=>$db]);
            $snapshots=$migration->preflight();
            $counts=array_map('count',$snapshots);
            $expectedCounts=['religion'=>7,'residence'=>6,'transportation'=>9,'occupation'=>14,'income'=>6,
                'educational_stage'=>12,'course'=>5,'semester'=>3,'document'=>6,'office'=>1,'event'=>8,
                'counter'=>7,'employment'=>1,'staff'=>1];
            if ($counts!==$expectedCounts) {
                throw new RuntimeException('Unexpected fixture row counts.');
            }
            unset($snapshots);
            $this->stdout("Target: {$target['host']}:{$target['port']}/{$target['dbname']}\n");
            $this->stdout("Verify a protected restorable backup and stop concurrent writers. UUID and unknown audit dates will be normalized.\n");
            if (!$this->confirmFixture('Reconcile 14 reference tables with verified backup?')) {
                return ExitCode::UNSPECIFIED_ERROR;
            }
            $runner=new ProjectLegacyMigrateController('project-legacy-migrate',Yii::$app,[
                'quietFixture' => $this->quietFixture,
                'db'=>$db,'migrationPath'=>$path,'migrationTable'=>'{{%system_project_legacy_migration}}','interactive'=>false,
            ]);
            if ((int)$runner->runAction('up',[1])!==0) {
                throw new RuntimeException('Reference migration failed.');
            }
            $versions=(new \yii\db\Query())->select('version')->from('{{%system_project_legacy_migration}}')->orderBy('version')->column($db);
            if ($versions!==array_merge($expected,[$next])) {
                throw new RuntimeException('Unexpected resulting legacy history.');
            }
            $this->stdout("Batch 09 legacy references reconciled; 86 rows preserved.\n");
            return ExitCode::OK;
        } catch (Throwable $e) {
            $this->stderr("Reference conversion refused or failed. Inspect fixture and history; restore backup after partial DDL. Do not retry blindly.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        } finally {
            if ($db!==null) {
                $db->close();
            }
        }
    }


    /**
     * Read-only final reference verification, before or after project history reconciliation.
     */
    public function actionVerifyReferences(): int
    {
        return $this->finishReferenceBatch(false);
    }

    /**
     * Record the three verified project schema migrations on the converted fixture.
     */
    public function actionReconcileReferenceHistory(): int
    {
        return $this->finishReferenceBatch(true);
    }

    private function finishReferenceBatch(bool $record): int
    {
        if (!$this->canRunLegacyStage() || ($record && (!$this->interactive
            || !defined('STDIN') || !stream_isatty(STDIN)))) {
            $this->stderr("Reference history requires dev/test; recording requires an interactive terminal.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
        $db=null;
        $stage='fixture guards';
        try {
            [$target,$arguments,$password]=$this->legacyConnection();
            if (env('DB_TABLE_PREFIX')!=='t_' || env('DB_CHARSET','utf8mb4')!=='utf8mb4') {
                throw new RuntimeException('Unexpected fixture configuration.');
            }
            $this->inventory($arguments,$password,$target['dbname']);
            $db=$this->legacyDatabase($password);
            if ($db->createCommand('SELECT DATABASE()')->queryScalar()!==$target['dbname']) {
                throw new RuntimeException('Unexpected database.');
            }
            $this->stdout("Target: {$target['host']}:{$target['port']}/{$target['dbname']}\n");
            $legacy=['m000000_000000_base','m261213_120000_convert_legacy_prefix','m261213_121000_adapt_legacy_user',
                'm261213_122000_adapt_legacy_profile','m261213_125000_reconcile_legacy_page',
                'm261213_130000_reconcile_starter_kit_seed','m261213_141000_reconcile_reference_tables'];
            $versions=(new \yii\db\Query())->select('version')->from('{{%system_project_legacy_migration}}')->orderBy('version')->column($db);
            if ($versions!==$legacy) {
                throw new RuntimeException('Unexpected legacy history.');
            }
            $base=(new \yii\db\Query())->select('version')->from('{{%system_db_migration}}')->orderBy('version')->column($db);
            if ($base!==array_merge(['m000000_000000_base'],\console\components\StarterKitReconciler::versions())
                || $db->schema->getTableSchema('{{%system_rbac_migration}}',true)) {
                throw new RuntimeException('Unexpected base history.');
            }
            $stage='project history inspection';
            $history='{{%system_project_migration}}';
            $expected=['m000000_000000_base','m261213_123000_expand_user_username','m261213_124000_expand_page_body','m261213_140000_create_reference_tables'];
            $actual=$db->schema->getTableSchema($history,true)
                ? (new \yii\db\Query())->select('version')->from($history)->orderBy('version')->column($db) : [];
            // Only the exact observed prefix (username and page already applied) is resumable.
            $resume=array_slice($expected,0,3);
            if ($actual && $actual!==$expected && $actual!==$resume) {
                throw new RuntimeException('Unexpected project history.');
            }
            if ($db->schema->getTableSchema($history,true) && !$actual) {
                throw new RuntimeException('Empty project history requires inspection.');
            }
            $stage='reference schema and data verification';
            $this->verifyReferenceFixture($db);
            if ($actual===$resume) {
                $this->stdout("Verified partial project history: username and page recorded; reference version pending.\n");
            }
            if ($record && $actual!==$expected) {
                $stage='project migration inventory';
                $path=Yii::getAlias('@common/migrations/project/db');
                $files=array_map(static fn($v)=>$path.'/'.$v.'.php',array_slice($expected,1));
                if (!FixtureMigrations::matches($path, $files)) {
                    $this->stderr("Unexpected project migration inventory; expected username, page and reference migrations.\n");
                    return ExitCode::UNSPECIFIED_ERROR;
                }
                $pending=$actual===$resume ? 1 : 3;
                $this->stdout("Verify restorable backup and stop concurrent writers. Pending verified project migrations: $pending.\n");
                if (!$this->confirmFixture('Reconcile verified project schema history?')) {
                    return ExitCode::UNSPECIFIED_ERROR;
                }
                $stage='verified project migration execution';
                $runner=new ProjectMigrateController('project-migrate',Yii::$app,[
                    'quietFixture' => $this->quietFixture,
                    'db'=>$db,'migrationPath'=>$path,'migrationTable'=>$history,'interactive'=>false,
                ]);
                if ((int)$runner->runAction('up',[$pending])!==0) {
                    throw new RuntimeException('Project history reconciliation failed.');
                }
                $stage='resulting project history verification';
                $actual=(new \yii\db\Query())->select('version')->from($history)->orderBy('version')->column($db);
                if ($actual!==$expected) {
                    throw new RuntimeException('Unexpected resulting project history.');
                }
                $this->verifyReferenceFixture($db);
            }
            $this->stdout('PROJECT_HISTORY '.count($actual)."\n");
            $this->stdout($actual===$expected
                ? "Batch 09 fixture verification passed; project schema history reconciled.\n"
                : ($actual===$resume
                    ? "Batch 09 reference schema verified; one project migration pending.\n"
                    : "Batch 09 reference schema verified; project history not yet recorded.\n"));
            return ExitCode::OK;
        } catch (Throwable $e) {
            $this->stderr("Batch 09 refused or failed at $stage (".get_class($e)."). Inspect fixture and history before retrying.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        } finally {
            if ($db!==null) {
                $db->close();
            }
        }
    }

    private function verifyReferenceFixture(\yii\db\Connection $db): void
    {
        require_once Yii::getAlias('@common/migrations/project/ReferenceSchema.php');
        $schema=new \common\migrations\project\ReferenceSchema(['db'=>$db]);
        $expected=['religion'=>[7,0],'residence'=>[6,0],'transportation'=>[9,0],
            'occupation'=>[14,0],'income'=>[6,1],'educational_stage'=>[12,1],
            'course'=>[5,0],'semester'=>[3,1],'document'=>[6,9],'office'=>[1,6],
            'event'=>[8,19],'counter'=>[7,370],'employment'=>[1,0],'staff'=>[1,4]];
        $total=0;
        foreach ($expected as $name=>[$count,$max]) {
            $schema->assertTarget($name);
            $table=$schema::table($name);
            $rows=(new \yii\db\Query())->select(['uuid','verlock','is_deleted','deleted_at','deleted_by'])->from($table)->all($db);
            $uuids=[];
            $highest=0;
            foreach ($rows as $row) {
                $uuid=strtolower((string)$row['uuid']);
                if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/D',$uuid)
                    || isset($uuids[$uuid]) || $row['verlock']===null || (int)$row['verlock']<0
                    || (string)$row['is_deleted']!=='0' || $row['deleted_at']!==null || $row['deleted_by']!==null) {
                    throw new RuntimeException('Unexpected reference metadata: '.$name);
                }
                $uuids[$uuid]=true;
                $highest=max($highest,(int)$row['verlock']);
            }
            if (count($rows)!==$count || $highest!==$max) {
                throw new RuntimeException('Unexpected reference aggregate: '.$name);
            }
            $total+=count($rows);
            $this->stdout("REFERENCE $name $count max_verlock=$max\n");
        }
        foreach (['created_at','updated_at'] as $field) {
            if ((int)(new \yii\db\Query())->from('{{%counter}}')->where([$field=>null])->count('*',$db)!==2) {
                throw new RuntimeException('Unexpected counter timestamp mapping.');
            }
        }
        $user=$db->schema->getTableSchema('{{%user}}',true);
        $username=$user ? ($user->columns['username']??null) : null;
        if (!$username || $username->type!=='string' || !$username->allowNull || (int)$username->size!==255) {
            $this->stderr("Username VARCHAR(255) nullable contract not verified.\n");
            throw new RuntimeException('Unexpected username contract.');
        }
        $this->stdout("USERNAME_WIDTH 255\n");
        $page=$db->schema->getTableSchema('{{%page}}',true);
        if (!$page || $page->primaryKey!==['id'] || count($page->columns)!==8
            || strtolower($page->columns['body']->dbType)!=='longtext' || $page->columns['body']->allowNull) {
            throw new RuntimeException('Unexpected page contract.');
        }
        foreach (['user'=>1114,'user_profile'=>1114,'page'=>7,'key_storage_item'=>5,'timeline_event'=>0,
            'user_token'=>0,'rbac_auth_rule'=>0,'rbac_auth_item'=>0,'rbac_auth_item_child'=>0,'rbac_auth_assignment'=>0] as $name=>$count) {
            if ((int)(new \yii\db\Query())->from('{{%'.$name.'}}')->count('*',$db)!==$count) {
                throw new RuntimeException('Unexpected starter-kit aggregate: '.$name);
            }
        }
        if ((int)(new \yii\db\Query())->from('{{%page}}')->where(['status'=>0])->count('*',$db)!==7) {
            throw new RuntimeException('Unexpected page status.');
        }
        $this->stdout("REFERENCE_TOTAL $total; UUID and metadata verified; 14 schema contracts passed.\n");
    }


    /**
     * Audit applicant and detail tables on the verified Batch 09 fixture without writes.
     */
    public function actionAuditApplicants(): int
    {
        if (!$this->canRunLegacyStage()) {
            $this->stderr("Audit requires dev/test.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
        $stage='fixture guards';
        try {
            [$target,$arguments,$password]=$this->legacyConnection();
            if (env('DB_TABLE_PREFIX')!=='t_' || env('DB_CHARSET','utf8mb4')!=='utf8mb4') {
                throw new RuntimeException('Unexpected fixture configuration.');
            }
            $this->inventory($arguments,$password,$target['dbname']);
            $stage='Batch 09 prerequisite verification';
            if ($this->actionVerifyReferences()!==ExitCode::OK) {
                return ExitCode::UNSPECIFIED_ERROR;
            }
            $history=$this->runMysql($arguments,$password,
                'SELECT version FROM t_system_project_migration ORDER BY version;');
            if ($history!==implode("\n",['m000000_000000_base','m261213_123000_expand_user_username',
                'm261213_124000_expand_page_body','m261213_140000_create_reference_tables'])) {
                throw new RuntimeException('Expected complete Batch 09 project history.');
            }
            $stage='applicant metadata and aggregates';
            $sql=file_get_contents(Yii::getAlias('@common/../todo/migration-batch-10-check.sql'));
            if ($sql===false) {
                throw new RuntimeException('Audit SQL unavailable.');
            }
            $this->stdout($this->runMysql($arguments,$password,$sql)."\n");
            $this->stdout("Batch 10 applicant audit completed; no schema or data changed.\n");
            return ExitCode::OK;
        } catch (Throwable $e) {
            $this->stderr("Applicant audit refused or failed at $stage (".get_class($e)."). No migration executed.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }


    /**
     * Verify the approved applicant mapping without executing migrations.
     */
    public function actionPreflightApplicants(): int
    {
        return $this->runApplicantConversion(false);
    }

    /**
     * Convert only the verified post-Batch-09 isolated fixture.
     */
    public function actionReconcileApplicants(): int
    {
        return $this->runApplicantConversion(true);
    }

    private function runApplicantConversion(bool $execute): int
    {
        if ($execute && (!$this->interactive || !defined('STDIN') || !stream_isatty(STDIN))) {
            $this->stderr("Applicant conversion requires an interactive terminal.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
        $db=null;
        $stage='fixture guards';
        try {
            if (!$this->canRunLegacyStage()) {
                throw new RuntimeException('Expected dev/test.');
            }
            [$target,$arguments,$password]=$this->legacyConnection();
            if (env('DB_TABLE_PREFIX')!=='t_' || env('DB_CHARSET','utf8mb4')!=='utf8mb4') {
                throw new RuntimeException('Unexpected fixture configuration.');
            }
            $this->inventory($arguments,$password,$target['dbname']);
            if ($this->actionVerifyReferences()!==ExitCode::OK) {
                return ExitCode::UNSPECIFIED_ERROR;
            }
            $db=$this->legacyDatabase($password);
            if ($db->createCommand('SELECT DATABASE()')->queryScalar()!==$target['dbname']) {
                throw new RuntimeException('Unexpected database.');
            }
            $history=(new \yii\db\Query())->select('version')->from('{{%system_project_migration}}')->orderBy('version')->column($db);
            if ($history!==['m000000_000000_base','m261213_123000_expand_user_username','m261213_124000_expand_page_body','m261213_140000_create_reference_tables']) {
                throw new RuntimeException('Expected complete Batch 09 project history.');
            }
            $stage='approved applicant mapping';
            require_once Yii::getAlias('@common/migrations/project/legacy/m261213_151000_reconcile_applicant_tables.php');
            $migration = new \m261213_151000_reconcile_applicant_tables([
                'db' => $db,
                'applicationConversionApproved' => $this->isApprovedApplicationConversion(),
            ]);
            $migration->preflight();
            $this->stdout("Applicant preflight passed; no data or schema changed.\n");
            if (!$execute) {
                return ExitCode::OK;
            }
            $stage='legacy migration inventory';
            $historyTable='{{%system_project_legacy_migration}}';
            $expected=['m000000_000000_base','m261213_120000_convert_legacy_prefix','m261213_121000_adapt_legacy_user',
                'm261213_122000_adapt_legacy_profile','m261213_125000_reconcile_legacy_page',
                'm261213_130000_reconcile_starter_kit_seed','m261213_141000_reconcile_reference_tables'];
            $next = FixtureMigrations::APPLICANTS;
            $path=Yii::getAlias('@common/migrations/project/legacy');
            $actual=(new \yii\db\Query())->select('version')->from($historyTable)->orderBy('version')->column($db);
            $files=array_map(static fn($v)=>$path.'/'.$v.'.php',array_merge(array_slice($expected,1),[$next]));
            if ($actual!==$expected || !FixtureMigrations::matches($path, $files)) {
                throw new RuntimeException('Unexpected legacy migration inventory.');
            }
            $this->stdout("Target: {$target['host']}:{$target['port']}/{$target['dbname']}\n");
            $this->stdout("Confirm a protected restorable backup and stop all concurrent writers. MySQL DDL is not transactional.\n");
            if (!$this->confirmFixture('Convert five applicant tables and 16735 rows?')) {
                return ExitCode::UNSPECIFIED_ERROR;
            }
            $stage='legacy migration execution';
            $runner=new ProjectLegacyMigrateController('project-legacy-migrate',Yii::$app,[
                'quietFixture' => $this->quietFixture,
                'applicationConversionApproved' => $this->isApprovedApplicationConversion(),
                'db'=>$db,'migrationPath'=>$path,'migrationTable'=>$historyTable,'interactive'=>false,
            ]);
            if ((int)$runner->runAction('up',[1])!==0) {
                throw new RuntimeException('Applicant conversion failed.');
            }
            $stage='legacy history verification';
            $actual=(new \yii\db\Query())->select('version')->from($historyTable)->orderBy('version')->column($db);
            if ($actual!==array_merge($expected,[$next])) {
                throw new RuntimeException('Unexpected resulting legacy history.');
            }
            $this->stdout("Batch 10 legacy applicants reconciled; 16735 rows preserved.\n");
            return ExitCode::OK;
        } catch (Throwable $e) {
            // These messages contain only schema identifiers, never row values.
            $this->stderr("Applicant operation refused or failed at $stage (".get_class($e).").\n");
            if ($execute) {
                $this->stderr("Inspect fixture and history; after partial DDL restore backup, do not retry blindly.\n");
            }
            if ($stage==='approved applicant mapping' && $e instanceof RuntimeException && !($e instanceof \yii\db\Exception)) {
                $this->stderr($e->getMessage()."\n");
            }
            return ExitCode::UNSPECIFIED_ERROR;
        } finally {
            if ($db!==null) {
                $db->close();
            }
        }
    }


    /**
     * Read-only final verification of the converted Batch 10 fixture.
     */
    public function actionVerifyApplicants(): int
    {
        return $this->finishApplicantBatch(false);
    }

    /**
     * Record only the verified applicant schema migration on TEST_DB.
     */
    public function actionReconcileApplicantHistory(): int
    {
        return $this->finishApplicantBatch(true);
    }

    private function finishApplicantBatch(bool $record): int
    {
        if (!$this->canRunLegacyStage() || ($record && (!$this->interactive
            || !defined('STDIN') || !stream_isatty(STDIN)))) {
            $this->stderr("Applicant verification requires dev/test; recording requires an interactive terminal.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
        $db=null;
        $stage='fixture guards';
        try {
            [$target,$arguments,$password]=$this->legacyConnection();
            if (env('DB_TABLE_PREFIX')!=='t_' || env('DB_CHARSET','utf8mb4')!=='utf8mb4') {
                throw new RuntimeException('Unexpected fixture configuration.');
            }
            $this->inventory($arguments,$password,$target['dbname']);
            $db=$this->legacyDatabase($password);
            if ($db->createCommand('SELECT DATABASE()')->queryScalar()!==$target['dbname']) {
                throw new RuntimeException('Unexpected database.');
            }
            $this->stdout("Target: {$target['host']}:{$target['port']}/{$target['dbname']}\n");
            $stage='migration history inspection';
            $legacy=['m000000_000000_base','m261213_120000_convert_legacy_prefix','m261213_121000_adapt_legacy_user',
                'm261213_122000_adapt_legacy_profile','m261213_125000_reconcile_legacy_page',
                'm261213_130000_reconcile_starter_kit_seed','m261213_141000_reconcile_reference_tables',
                'm261213_151000_reconcile_applicant_tables'];
            $actualLegacy=(new \yii\db\Query())->select('version')->from('{{%system_project_legacy_migration}}')->orderBy('version')->column($db);
            $base=(new \yii\db\Query())->select('version')->from('{{%system_db_migration}}')->orderBy('version')->column($db);
            if ($actualLegacy!==$legacy || $base!==array_merge(['m000000_000000_base'],\console\components\StarterKitReconciler::versions())
                || $db->schema->getTableSchema('{{%system_rbac_migration}}',true)) {
                throw new RuntimeException('Unexpected legacy or base history.');
            }
            $history='{{%system_project_migration}}';
            $previous=['m000000_000000_base','m261213_123000_expand_user_username','m261213_124000_expand_page_body',
                'm261213_140000_create_reference_tables'];
            $expected=array_merge($previous,['m261213_150000_create_applicant_tables']);
            $actual=(new \yii\db\Query())->select('version')->from($history)->orderBy('version')->column($db);
            if ($actual!==$previous && $actual!==$expected) {
                throw new RuntimeException('Unexpected project history.');
            }
            $stage='reference fixture verification';
            $this->verifyReferenceFixture($db);
            $stage='applicant fixture verification';
            $this->verifyApplicantFixture($db);
            if ($record && $actual===$previous) {
                $stage='project migration inventory';
                $path=Yii::getAlias('@common/migrations/project/db');
                $files=array_map(static fn($v)=>$path.'/'.$v.'.php',array_slice($expected,1));
                if (!FixtureMigrations::matches($path, $files)) {
                    throw new RuntimeException('Unexpected project migration inventory.');
                }
                $this->stdout("Confirm a protected restorable backup and stop concurrent writers. Only one verified schema migration is pending.\n");
                if (!$this->confirmFixture('Reconcile verified applicant project history?')) {
                    return ExitCode::UNSPECIFIED_ERROR;
                }
                $stage='project migration execution';
                $runner=new ProjectMigrateController('project-migrate',Yii::$app,[
                    'quietFixture' => $this->quietFixture,
                    'db'=>$db,'migrationPath'=>$path,'migrationTable'=>$history,'interactive'=>false,
                ]);
                if ((int)$runner->runAction('up',[1])!==0) {
                    throw new RuntimeException('Applicant project history reconciliation failed.');
                }
                $stage='resulting history verification';
                $actual=(new \yii\db\Query())->select('version')->from($history)->orderBy('version')->column($db);
                if ($actual!==$expected) {
                    throw new RuntimeException('Unexpected resulting project history.');
                }
                $stage='post-history fixture verification';
                $this->verifyReferenceFixture($db);
                $this->verifyApplicantFixture($db);
            }
            $this->stdout('LEGACY_HISTORY '.count($actualLegacy)."\n");
            $this->stdout('PROJECT_HISTORY '.count($actual)."\n");
            $this->stdout($actual===$expected
                ? "Batch 10 fixture verification passed; project schema history reconciled.\n"
                : "Batch 10 fixture verified; one project migration pending.\n");
            return ExitCode::OK;
        } catch (Throwable $e) {
            $this->stderr("Batch 10 refused or failed at $stage (".get_class($e)."). Inspect fixture and history before retrying.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        } finally {
            if ($db!==null) {
                $db->close();
            }
        }
    }

    private function verifyApplicantFixture(\yii\db\Connection $db): void
    {
        require_once Yii::getAlias('@common/migrations/project/ApplicantSchema.php');
        $schema=new \common\migrations\project\ApplicantSchema(['db'=>$db]);
        $total=0;
        $parents=[];
        $actorNulls=[
            'applicant'=>[1113,382,1113],
            'applicant_almamater'=>[370,126,1373],
            'applicant_document'=>[0,0,1370],
            'applicant_family'=>[0,0,2199],
            'applicant_grade'=>[0,0,10680],
        ];
        foreach ($schema::COUNTS as $name=>$count) {
            $schema->assertSchema($name);
            $table=$schema::table($name);
            $next=(int)$db->createCommand('SELECT AUTO_INCREMENT FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',
                [':t'=>$db->schema->getRawTableName($table)])->queryScalar();
            $rows=(new \yii\db\Query())->from($table)->all($db);
            $seen=[];
            $max=0;
            $nulls=[0,0,0];
            foreach ($rows as $row) {
                $uuid=strtolower((string)$row['uuid']);
                if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/D',$uuid)
                    || isset($seen[$uuid]) || $row['verlock']===null || (int)$row['verlock']<0
                    || (string)$row['is_deleted']!=='0' || $row['deleted_at']!==null || $row['deleted_by']!==null
                    || $row['created_at']===null || $row['updated_at']===null
                    || str_starts_with((string)$row['created_at'],'0000-') || str_starts_with((string)$row['updated_at'],'0000-')) {
                    throw new RuntimeException('Unexpected applicant metadata.');
                }
                $seen[$uuid]=true;
                $max=max($max,(int)$row['verlock']);
                foreach (['created_by','updated_by','deleted_by'] as $i=>$field) {
                    $nulls[$i]+=(int)($row[$field]===null);
                }
                if ($name==='applicant') {
                    if ($row['office_id']===null || $row['event_id']===null || $row['user_id']===null) {
                        throw new RuntimeException('Missing applicant context.');
                    }
                    $parents[$row['id']]=[$row['office_id'],$row['event_id']];
                } elseif (!isset($parents[$row['applicant_id']]) || $parents[$row['applicant_id']]!==[$row['office_id'],$row['event_id']]) {
                    throw new RuntimeException('Applicant detail context mismatch.');
                }
            }
            if (count($rows)!==$count || $max!==$schema::MAX_VERLOCK[$name]
                || $next!==$schema::NEXT_ID[$name] || $nulls!==$actorNulls[$name]) {
                throw new RuntimeException('Applicant aggregate mismatch.');
            }
            foreach ($schema::foreignKeys($name) as [$field,$parent]) {
                $orphans=(new \yii\db\Query())->from(['d'=>$table])
                    ->leftJoin(['p'=>$schema::table($parent)],"[[d.$field]]=[[p.id]]")
                    ->where(['and',['not',['d.'.$field=>null]],['p.id'=>null]])->count('*',$db);
                if ((int)$orphans!==0) {
                    throw new RuntimeException('Applicant orphan reference.');
                }
            }
            $total+=count($rows);
            $this->stdout("APPLICANT $name $count max_verlock=$max next_id=$next\n");
        }
        $metrics=[
            'APPROVAL_DATES'=>["SELECT COUNT(*) FROM {{%applicant}} WHERE date_approval IS NOT NULL",229],
            'APPROVAL_ACTORS'=>["SELECT COUNT(*) FROM {{%applicant}} WHERE approved_by IS NOT NULL",229],
            'APPROVAL_MIN'=>["SELECT MIN(date_approval) FROM {{%applicant}}",'2022-02-23 13:40:47'],
            'APPROVAL_MAX'=>["SELECT MAX(date_approval) FROM {{%applicant}}",'2022-03-03 03:47:32'],
            'BIRTH_NULL'=>["SELECT COUNT(*) FROM {{%applicant}} WHERE date_birth IS NULL",62],
            'BIRTH_ZERO'=>["SELECT COUNT(*) FROM {{%applicant}} WHERE CAST(date_birth AS CHAR) LIKE '0000-%'",0],
            'FILE_APPLICANT'=>["SELECT COUNT(*) FROM {{%applicant}} WHERE file_name IS NOT NULL AND TRIM(file_name)<>''",600],
            'FILE_DOCUMENT'=>["SELECT COUNT(*) FROM {{%applicant_document}} WHERE file_name IS NOT NULL AND TRIM(file_name)<>''",309],
            'GRADE_NULL'=>["SELECT COUNT(*) FROM {{%applicant_grade}} WHERE grade IS NULL",3],
            'GRADE_MIN'=>["SELECT MIN(grade) FROM {{%applicant_grade}}",'0.00'],
            'GRADE_MAX'=>["SELECT MAX(grade) FROM {{%applicant_grade}}",'9594.00'],
            'RECORD_NUMBER_DUPLICATE_GROUPS'=>["SELECT COUNT(*) FROM (SELECT record_number FROM {{%applicant}} WHERE record_number IS NOT NULL AND TRIM(record_number)<>'' GROUP BY record_number HAVING COUNT(*)>1) q",1],
            'EMAIL_DUPLICATE_GROUPS'=>["SELECT COUNT(*) FROM (SELECT email FROM {{%applicant}} WHERE email IS NOT NULL AND TRIM(email)<>'' GROUP BY email HAVING COUNT(*)>1) q",0],
            'USER_DUPLICATE_GROUPS'=>["SELECT COUNT(*) FROM (SELECT user_id FROM {{%applicant}} WHERE user_id IS NOT NULL GROUP BY user_id HAVING COUNT(*)>1) q",0],
            'STANDING_ROWS'=>["SELECT COUNT(*) FROM tx_applicant_standing",0],
        ];
        foreach ($metrics as $label=>[$sql,$expected]) {
            if ((string)$db->createCommand($sql)->queryScalar()!==(string)$expected) {
                throw new RuntimeException('Applicant business aggregate mismatch.');
            }
            $this->stdout("$label $expected\n");
        }
        $groups=$db->createCommand('SELECT final_status,approval_status,COUNT(*) AS n,COUNT(date_approval) AS dates,COUNT(approved_by) AS actors FROM {{%applicant}} GROUP BY final_status,approval_status ORDER BY final_status,approval_status')->queryAll();
        $actual=array_map(static fn($row)=>array_map('intval',array_values($row)),$groups);
        if ($actual!==[[1,1,450,0,0],[1,2,1,1,1],[1,3,1,1,1],[2,1,435,1,1],[2,2,221,221,221],[2,3,5,5,5]]) {
            throw new RuntimeException('Approval status aggregate mismatch.');
        }
        $standing=(int)$db->createCommand("SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE k JOIN information_schema.REFERENTIAL_CONSTRAINTS r ON r.CONSTRAINT_SCHEMA=k.CONSTRAINT_SCHEMA AND r.CONSTRAINT_NAME=k.CONSTRAINT_NAME AND r.TABLE_NAME=k.TABLE_NAME WHERE k.TABLE_SCHEMA=DATABASE() AND k.REFERENCED_TABLE_SCHEMA=DATABASE() AND k.TABLE_NAME='tx_applicant_standing' AND k.CONSTRAINT_NAME='FK_tx_applicant_standing_applicant' AND k.COLUMN_NAME='applicant_id' AND k.REFERENCED_TABLE_NAME=:t AND k.REFERENCED_COLUMN_NAME='id' AND r.UPDATE_RULE='NO ACTION' AND r.DELETE_RULE='NO ACTION'",
            [':t'=>$db->schema->getRawTableName('{{%applicant}}')])->queryScalar();
        if ($standing!==1) {
            throw new RuntimeException('Deferred standing FK mismatch.');
        }
        $this->stdout("APPLICANT_TOTAL $total; 5 schema contracts, 42 outgoing FKs, 1 standing FK, zero context mismatches and orphans.\n");
    }

    /**
     * Audit the isolated Batch 10 fixture without writing RBAC or migration history.
     */
    public function actionAuditRbac(): int
    {
        return $this->runRbac(false);
    }

    /**
     * Rebuild starter-kit RBAC and retire the four legacy auth tables on TEST_DB.
     */
    public function actionRebuildRbac(): int
    {
        return $this->runRbac(true);
    }

    protected function confirmAdministrator(array $admin): bool
    {
        if (isset($this->conversion['admin'])) {
            return $admin === $this->conversion['admin'];
        }
        // Escape terminal control characters. Yii confirm writes directly even in compact replay mode.
        $username = json_encode($admin['username'], JSON_THROW_ON_ERROR);
        return $this->interactive && $this->confirm(
            "Active legacy admin ID {$admin['id']}, username $username.\n"
            . "With backup verified and writers stopped, grant this account administrator access, "
            . ($this->conversion === null
                ? "rebuild RBAC and DROP the four tx_auth_* tables?"
                : "convert legacy records, rebuild RBAC and DROP all 12 listed legacy tables?"),
            false
        );
    }

    private function runRbac(bool $execute): int
    {
        if (!$this->canRunLegacyStage() || env('DB_TABLE_PREFIX') !== 't_'
            || ($execute && (!$this->interactive || !defined('STDIN') || !stream_isatty(STDIN)
                || !stream_isatty(STDOUT)))) {
            $this->stderr("RBAC requires dev/test with t_ prefix and interactive execution for writes.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
        $db = null;
        $stage = 'fixture isolation';
        try {
            [$target, $arguments, $password] = $this->legacyConnection();
            $objects = $this->inventory($arguments, $password, $target['dbname']);
            if (!$objects) {
                $this->stderr("Empty TEST_DB. Import and replay the fixture through Batch 10 first.\n");
                return ExitCode::UNSPECIFIED_ERROR;
            }
            $db = $this->legacyDatabase($password);
            if ($db->createCommand('SELECT DATABASE()')->queryScalar() !== $target['dbname']) {
                throw new RuntimeException('Unexpected database.');
            }
            $this->stdout("Target: {$target['host']}:{$target['port']}/{$target['dbname']}\n");
            $stage = 'Batch 10 verification';
            $path = Yii::getAlias('@common/migrations/project/legacy');
            $versions = FixtureMigrations::AFTER_RBAC;
            $files = array_map(static fn ($v) => "$path/$v.php", $versions);
            if (!FixtureMigrations::matches($path, $files)) {
                throw new RuntimeException('Unexpected legacy inventory.');
            }
            $runner = new \console\components\LegacyRbacReconciler('legacy-rbac', Yii::$app, [
                'quietFixture' => $this->quietFixture,
                'db' => $db, 'migrationPath' => Yii::getAlias('@common/migrations/rbac'),
                'migrationTable' => '{{%system_rbac_migration}}', 'interactive' => false,
            ]);
            $stage = 'RBAC preflight';
            $plan = $runner->preflight();
            $stage = 'reference and applicant verification';
            $this->verifyReferenceFixture($db);
            $this->verifyApplicantFixture($db);
            $this->stdout("Legacy: 1113 regular, 1 active admin, 6 orphan archive links. Target RBAC empty.\n");
            if (!$execute) {
                return ExitCode::OK;
            }
            $stage = 'administrator confirmation';
            if (!$this->confirmAdministrator($plan['administrator'])) {
                $this->stderr("Rebuild cancelled. RBAC and legacy tables unchanged.\n");
                return ExitCode::UNSPECIFIED_ERROR;
            }
            $stage = 'RBAC baseline';
            $runner->reconcile($plan);
            $stage = 'legacy RBAC cleanup';
            $history = '{{%system_project_legacy_migration}}';
            FixtureMigrations::requireHistory($db, $history, FixtureMigrations::LEGACY);
            $cleanup = new ProjectLegacyMigrateController('project-legacy-migrate', Yii::$app, [
                'quietFixture' => $this->quietFixture,
                'db' => $db, 'migrationPath' => $path, 'migrationTable' => $history,
                'interactive' => false, 'rbacRebuilt' => true,
            ]);
            if ((int) $cleanup->runAction('up', [1]) !== ExitCode::OK) {
                throw new RuntimeException('Cleanup failed.');
            }
            FixtureMigrations::requireHistory($db, $history, $versions);
            $this->stdout("RBAC verified: 1113 users, 1 administrator, 0 manager assignments. Legacy RBAC removed.\n");
            return ExitCode::OK;
        } catch (Throwable $e) {
            $this->stderr("RBAC refused or failed at $stage. Inspect history before retrying.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        } finally {
            $db?->close();
        }
    }

    /**
     * Inspect the post-RBAC fixture before or after legacy cleanup without applying migrations.
     */
    public function actionAuditLegacyCleanup(): int
    {
        return $this->runLegacyCleanup(false);
    }

    /**
     * Remove only the eight obsolete tables on the isolated, backed-up Batch 12 fixture.
     */
    public function actionCleanupLegacy(): int
    {
        return $this->runLegacyCleanup(true);
    }

    private function runLegacyCleanup(bool $execute): int
    {
        if (!$this->canRunLegacyStage() || env('DB_TABLE_PREFIX') !== 't_'
            || ($execute && (!$this->interactive || !defined('STDIN') || !stream_isatty(STDIN)))) {
            $this->stderr("Cleanup requires dev/test with t_ prefix and an interactive terminal for writes.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
        $db = null;
        $stage = 'fixture isolation';
        try {
            [$target, $arguments, $password] = $this->legacyConnection();
            $db = $this->legacyDatabase($password);
            if ($db->createCommand('SELECT DATABASE()')->queryScalar() !== $target['dbname']
                || ProjectDatabaseIdentity::read($db)
                    !== $this->runMysql($arguments, $password, ProjectDatabaseIdentity::sql($db) . ';')) {
                throw new RuntimeException('Unexpected fixture connection.');
            }
            $this->stdout("Target: {$target['host']}:{$target['port']}/{$target['dbname']}\n");
            $stage = 'migration inventory and history';
            $path = Yii::getAlias('@common/migrations/project/legacy');
            $files = array_map(static fn ($v) => "$path/$v.php", FixtureMigrations::AFTER_CLEANUP);
            if (!FixtureMigrations::matches($path, $files)) {
                throw new RuntimeException('Unexpected legacy migration inventory.');
            }
            $history = '{{%system_project_legacy_migration}}';
            FixtureMigrations::requireHistory($db, '{{%system_db_migration}}', \console\components\StarterKitReconciler::versions());
            FixtureMigrations::requireHistory($db, '{{%system_project_migration}}', FixtureMigrations::PROJECT);
            FixtureMigrations::requireHistory($db, '{{%system_rbac_migration}}', \console\components\LegacyRbacReconciler::VERSIONS);
            $done = (new \yii\db\Query())->from($history)->where(['version' => FixtureMigrations::OBSOLETE])->exists($db);
            FixtureMigrations::requireHistory($db, $history, $done ? FixtureMigrations::AFTER_CLEANUP : FixtureMigrations::AFTER_RBAC);
            $stage = 'schema, dependencies and row counts';
            $class = FixtureMigrations::OBSOLETE;
            require_once "$path/$class.php";
            $migration = new $class(['db' => $db]);
            $snapshot = $migration->snapshot($done, $done);
            if ($done) {
                $this->stdout("Cleanup already recorded. Verified 48 retained tables and 10 legacy history rows.\n");
                return $execute ? ExitCode::UNSPECIFIED_ERROR : ExitCode::OK;
            }
            foreach ($class::CANDIDATES as $table => $rows) {
                $this->stdout("DROP candidate $table ($rows rows)\n");
            }
            $this->stdout("Verified 56 tables. Retain tx_migration, all target tables and physical files.\n");
            if (!$execute) {
                return ExitCode::OK;
            }
            if (!isset($this->conversion['admin'])
                && !$this->confirm('Restorable backup verified and all writers stopped? DROP 8 tables (1211 rows)?', false)) {
                $this->stderr("Cleanup cancelled. No tables changed.\n");
                return ExitCode::UNSPECIFIED_ERROR;
            }
            $stage = 'final history check';
            FixtureMigrations::requireHistory($db, $history, FixtureMigrations::AFTER_RBAC);
            $runner = new ProjectLegacyMigrateController('project-legacy-migrate', Yii::$app, [
                'db' => $db, 'migrationPath' => $path, 'migrationTable' => $history,
                'interactive' => false, 'cleanupSnapshot' => $snapshot,
            ]);
            $stage = 'cleanup and retained data verification';
            if ($runner->runAction('up', [1]) !== ExitCode::OK) {
                throw new RuntimeException('Cleanup refused.');
            }
            FixtureMigrations::requireHistory($db, $history, FixtureMigrations::AFTER_CLEANUP);
            $this->stdout("Removed 8 obsolete tables. Verified 48 retained tables and 10 legacy history rows.\n");
            return ExitCode::OK;
        } catch (Throwable $e) {
            $this->stderr("Cleanup refused or failed at $stage. Inspect schema and history before retrying.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        } finally {
            $db?->close();
        }
    }

    private function canRunLegacyStage(): bool
    {
        return $this->isApprovedApplicationConversion() || in_array(YII_ENV, ['dev', 'test'], true);
    }

    private function isApprovedApplicationConversion(): bool
    {
        return $this->replayTarget !== null && isset($this->conversion['admin']);
    }

    private function testConnection(): array
    {
        $target = self::validateTarget((string) env('TEST_DB_DSN'), (string) env('DB_DSN'));
        if ($this->replayTarget !== null && $target !== $this->replayTarget) {
            throw new RuntimeException('Replay target changed.');
        }
        return $this->mysqlConnection($target, (string) env('TEST_DB_USERNAME'), env('TEST_DB_PASSWORD'));
    }

    private function legacyConnection(): array
    {
        if ($this->conversion === null) {
            return $this->testConnection();
        }
        $db = Yii::$app->db;
        $connection = $this->mysqlConnection($this->conversion['target'], $db->username, $db->password);
        if ($this->runMysql($connection[1], $connection[2], ProjectDatabaseIdentity::sql($db) . ';') !== $this->conversion['server']) {
            throw new RuntimeException('Unexpected mysql client server.');
        }
        return $connection;
    }

    private function legacyDatabase(string $password): \yii\db\Connection
    {
        $source = $this->conversion === null ? null : Yii::$app->db;
        $db = new \yii\db\Connection([
            'dsn' => $source ? $source->dsn : (string) env('TEST_DB_DSN'),
            'username' => $source ? $source->username : (string) env('TEST_DB_USERNAME'),
            'password' => $password, 'charset' => 'utf8mb4', 'tablePrefix' => env('DB_TABLE_PREFIX'),
        ]);
        if ($source && ProjectDatabaseIdentity::read($db) !== $this->conversion['server']) {
            throw new RuntimeException('Unexpected migration server.');
        }
        return $db;
    }

    private function mysqlConnection(array $target, string $username, $password): array
    {

        if ($username === '' || !is_string($password) || preg_match('/[\x00\r\n]/', $username . $password)) {
            throw new InvalidArgumentException('Invalid test database credentials.');
        }

        $arguments = [
            'mysql', '--no-defaults', '--protocol=TCP',
            '--host=' . $target['host'], '--port=' . $target['port'],
            '--user=' . $username, '--database=' . $target['dbname'],
            '--connect-timeout=5', '--skip-reconnect', '--default-character-set=utf8mb4',
            '--batch', '--skip-column-names', '--raw', '--binary-mode', '--local-infile=0',
        ];

        return [$target, $arguments, $password];
    }

    /**
     * Inventory with hex-encoded names to avoid interpreting mysql output delimiters.
     * Refuse foreign keys from or to another schema.
     */
    private function inventory(array $arguments, string $password, string $database): array
    {
        $query = 'SELECT DATABASE();'
            . 'SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE'
            . ' WHERE REFERENCED_TABLE_SCHEMA IS NOT NULL AND ('
            . ' (TABLE_SCHEMA = DATABASE() AND REFERENCED_TABLE_SCHEMA <> DATABASE()) OR'
            . ' (TABLE_SCHEMA <> DATABASE() AND REFERENCED_TABLE_SCHEMA = DATABASE()));'
            . "SELECT CONCAT(TABLE_TYPE, ':', HEX(TABLE_NAME)) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()"
            . " UNION ALL SELECT CONCAT(ROUTINE_TYPE, ':', HEX(ROUTINE_NAME)) FROM information_schema.ROUTINES WHERE ROUTINE_SCHEMA = DATABASE()"
            . " UNION ALL SELECT CONCAT('EVENT:', HEX(EVENT_NAME)) FROM information_schema.EVENTS WHERE EVENT_SCHEMA = DATABASE()"
            . " UNION ALL SELECT CONCAT('TRIGGER:', HEX(TRIGGER_NAME)) FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA = DATABASE()"
            . ' ORDER BY 1;';
        $lines = explode("\n", $this->runMysql($arguments, $password, $query));
        if (array_shift($lines) !== $database || array_shift($lines) !== '0') {
            throw new RuntimeException('Unexpected target or cross-schema foreign keys.');
        }

        return $lines;
    }

    /**
     * Build only schema-qualified DDL for recognized object types.
     */
    protected static function clearSql(string $database, array $objects): string
    {
        $types = [
            'EVENT' => 'EVENT', 'TRIGGER' => 'TRIGGER', 'VIEW' => 'VIEW',
            'PROCEDURE' => 'PROCEDURE', 'FUNCTION' => 'FUNCTION', 'BASE TABLE' => 'TABLE',
        ];
        $statements = array_fill_keys(array_keys($types), []);
        foreach ($objects as $object) {
            $parts = explode(':', $object, 2);
            if (count($parts) !== 2 || !isset($types[$parts[0]])
                || !ctype_xdigit($parts[1]) || strlen($parts[1]) % 2 !== 0) {
                throw new RuntimeException('Unrecognized schema object.');
            }
            $name = hex2bin($parts[1]);
            if ($name === false || $name === '' || preg_match('/[\x00-\x1f\x7f]/', $name)) {
                throw new RuntimeException('Unsupported schema object name.');
            }
            $qualified = self::quoteIdentifier($database) . '.' . self::quoteIdentifier($name);
            $statements[$parts[0]][] = 'DROP ' . $types[$parts[0]] . ' ' . $qualified . ';';
        }

        return "SET SESSION FOREIGN_KEY_CHECKS=0;\n"
            . implode("\n", array_merge(...array_values($statements)))
            . "\nSET SESSION FOREIGN_KEY_CHECKS=1;\n";
    }

    private static function quoteIdentifier(string $name): string
    {
        return chr(96) . str_replace(chr(96), str_repeat(chr(96), 2), $name) . chr(96);
    }

    /**
     * Require a distinct, explicitly named test schema. Reject ambiguous DSNs.
     */
    protected static function validateTarget(string $testDsn, string $applicationDsn): array
    {
        $target = self::parseDsn($testDsn);
        $application = self::parseDsn($applicationDsn);

        if (!preg_match('/[-_]test$/iD', $target['dbname'])
            || strcasecmp($target['dbname'], $application['dbname']) === 0) {
            throw new InvalidArgumentException('A distinct test database is required.');
        }

        return $target;
    }

    private static function parseDsn(string $dsn): array
    {
        if (!str_starts_with($dsn, 'mysql:')) {
            throw new InvalidArgumentException('Only MySQL TCP DSNs are supported.');
        }

        $parts = [];
        foreach (explode(';', substr($dsn, 6)) as $entry) {
            $pair = explode('=', $entry, 2);
            if (count($pair) !== 2 || !in_array($pair[0], ['host', 'port', 'dbname'], true)
                || array_key_exists($pair[0], $parts)) {
                throw new InvalidArgumentException('Unsupported or ambiguous DSN.');
            }
            $parts[$pair[0]] = $pair[1];
        }

        $parts['port'] ??= '3306';
        if (!preg_match('/^[A-Za-z0-9][A-Za-z0-9.-]*$/D', $parts['host'] ?? '')
            || !preg_match('/^[A-Za-z0-9_][A-Za-z0-9_-]{0,63}$/D', $parts['dbname'] ?? '')
            || !preg_match('/^[0-9]{1,5}$/D', $parts['port'])
            || (int) $parts['port'] < 1 || (int) $parts['port'] > 65535) {
            throw new InvalidArgumentException('Invalid DSN host, database or port.');
        }

        return $parts;
    }

    private function assertEmptyTarget(array $arguments, string $password, string $database): void
    {
        $query = 'SELECT DATABASE();'
            . 'SELECT (SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE())'
            . ' + (SELECT COUNT(*) FROM information_schema.ROUTINES WHERE ROUTINE_SCHEMA = DATABASE())'
            . ' + (SELECT COUNT(*) FROM information_schema.EVENTS WHERE EVENT_SCHEMA = DATABASE())'
            . ' + (SELECT COUNT(*) FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA = DATABASE());';

        if ($this->runMysql($arguments, $password, $query) !== $database . "\n0") {
            throw new RuntimeException('Target is not empty or cannot be verified.');
        }
    }

    private function verifyImport(array $arguments, string $password, string $database): void
    {
        $counts = array_map(
            static fn (string $table): string => 'SELECT COUNT(*) AS n FROM ' . chr(96) . $table . chr(96),
            ProjectDatabaseInspector::LEGACY_TABLES
        );
        $query = 'SELECT DATABASE();'
            . 'SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ORDER BY TABLE_NAME;'
            . 'SELECT COUNT(*) FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE();'
            . 'SELECT SUM(n) FROM (' . implode(' UNION ALL ', $counts) . ') AS counts;';

        $lines = explode("\n", $this->runMysql($arguments, $password, $query));
        $actualDatabase = array_shift($lines);
        $rowCount = array_pop($lines);
        $foreignKeys = array_pop($lines);
        sort($lines, SORT_STRING);

        if ($actualDatabase !== $database || $lines !== ProjectDatabaseInspector::LEGACY_TABLES || $foreignKeys !== '39'
            || !is_string($rowCount) || !ctype_digit($rowCount)) {
            throw new RuntimeException('Fixture schema verification failed.');
        }

        $this->stdout("Fixture schema verified: 38 tables, 39 foreign keys, {$rowCount} total rows.\n");
    }

    /**
     * Preserve the audited fixture bytes; change foreign key checks only in the import session.
     */
    protected static function fixtureImportSql(string $sql): string
    {
        return "SET SESSION FOREIGN_KEY_CHECKS=0;\n" . $sql
            . "\nSET SESSION FOREIGN_KEY_CHECKS=1;\nSELECT @@SESSION.FOREIGN_KEY_CHECKS;\n";
    }

    /**
     * Re-enabling foreign key checks does not validate existing rows.
     * Audit every declared relationship, including nullable reference columns.
     */
    private function auditOrphans(array $arguments, string $password): void
    {
        $metadata = 'SELECT CONSTRAINT_NAME, TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME'
            . ' FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE()'
            . ' AND REFERENCED_TABLE_SCHEMA = DATABASE() ORDER BY CONSTRAINT_NAME, TABLE_NAME, ORDINAL_POSITION;';
        $definitions = explode("\n", $this->runMysql($arguments, $password, $metadata));
        $query = self::orphanAuditSql($definitions);
        $results = explode("\n", $this->runMysql($arguments, $password, $query));
        $counts = self::orphanAuditCounts($definitions, $results);
        $affected = 0;
        $total = 0;

        foreach ($counts as $constraint => $count) {
            if ($count > 0) {
                $this->stdout("Orphan references: {$constraint}: {$count}\n");
                $affected++;
                $total += $count;
            }
        }

        $this->stdout("Orphan audit: 39 foreign keys, {$affected} affected constraints, {$total} orphan references.\n");
        if ($affected > 0) {
            $this->stderr("WARNING: Legacy inconsistencies preserved. Resolve before operational use; do not assign privileges from this fixture.\n");
        }
        $this->stdout("Fixture import and audit completed.\n");
    }

    /**
     * The pinned fixture has exactly 39 single-column, local foreign keys.
     * Reject unexpected metadata instead of silently skipping a relationship.
     */
    protected static function orphanAuditSql(array $definitions): string
    {
        if (count($definitions) !== 39) {
            throw new RuntimeException('Unexpected foreign key metadata count.');
        }

        $queries = [];
        foreach ($definitions as $definition) {
            $parts = explode("\t", $definition);
            if (count($parts) !== 5) {
                throw new RuntimeException('Invalid foreign key metadata.');
            }
            foreach ($parts as $part) {
                if (!preg_match('/^[A-Za-z0-9_]+$/D', $part)) {
                    throw new RuntimeException('Unexpected foreign key identifier.');
                }
            }

            [$constraint, $child, $column, $parent, $reference] = $parts;
            if (isset($queries[$constraint]) || !in_array($child, ProjectDatabaseInspector::LEGACY_TABLES, true)
                || !in_array($parent, ProjectDatabaseInspector::LEGACY_TABLES, true)) {
                throw new RuntimeException('Unexpected or composite foreign key.');
            }

            $childColumn = 'c.' . self::quoteIdentifier($column);
            $parentColumn = 'p.' . self::quoteIdentifier($reference);
            $queries[$constraint] = "SELECT '{$constraint}', COUNT(*) FROM "
                . self::quoteIdentifier($child) . ' AS c WHERE ' . $childColumn . ' IS NOT NULL'
                . ' AND NOT EXISTS (SELECT 1 FROM ' . self::quoteIdentifier($parent)
                . ' AS p WHERE ' . $parentColumn . ' = ' . $childColumn . ');';
        }

        return implode("\n", $queries);
    }

    /**
     * Accept one numeric count for each audited constraint and no other output.
     */
    protected static function orphanAuditCounts(array $definitions, array $results): array
    {
        $expected = array_map(static fn (string $definition): string => explode("\t", $definition)[0], $definitions);
        $counts = [];
        if (count($results) !== count($expected)) {
            throw new RuntimeException('Incomplete orphan audit.');
        }
        foreach ($results as $index => $result) {
            $parts = explode("\t", $result);
            if (count($parts) !== 2 || $parts[0] !== $expected[$index]
                || !ctype_digit($parts[1]) || isset($counts[$parts[0]])) {
                throw new RuntimeException('Invalid orphan audit result.');
            }
            $counts[$parts[0]] = (int) $parts[1];
        }

        return $counts;
    }

    /**
     * Extract only numeric MySQL diagnostics, never raw SQL or error text.
     */
    protected static function safeMigrationDiagnostic(Throwable $exception): string
    {
        // Only project-owned contract labels or numeric driver diagnostics; never raw SQL or data.
        if ($exception instanceof \yii\db\Exception) {
            $state = $exception->errorInfo[0] ?? '';
            $code = $exception->errorInfo[1] ?? '';
            if (preg_match('/^[A-Z0-9]{5}$/D', (string) $state)
                && preg_match('/^[0-9]{1,5}$/D', (string) $code)) {
                return "SQLSTATE $state, driver code $code. ";
            }
        }
        if ($exception instanceof RuntimeException && preg_match(
            '/^(?:Unexpected (?:column contract|table contract|existing starter-kit table): [a-z_]+(?:\.[a-z_]+)?|Unexpected identity\/page defaults\.|Identity or page verification failed\.|Unexpected starter-kit migration inventory\.|Starter-kit migration failed: m[0-9_]+[a-z_]+|Replacement seed failed\.|Incomplete starter-kit history\.)$/D',
            $exception->getMessage()
        )) {
            return $exception->getMessage() . ' ';
        }
        return '';
    }

    protected static function mysqlDiagnostic(string $stderr): string
    {
        if (!preg_match('/^ERROR ([0-9]{1,5})(?: \([A-Z0-9]{5}\))?(?: at line ([0-9]+))?:/m', $stderr, $matches)) {
            return '';
        }

        return 'MySQL error code: ' . $matches[1]
            . (isset($matches[2]) ? ', SQL line: ' . $matches[2] : '');
    }

    /**
     * Use the same CLI connection for checks and import; never echo raw child output.
     */
    protected function runMysql(array $arguments, string $password, string $input, bool $capture = true): string
    {
        $process = new Process($arguments, null, [
            'MYSQL_PWD' => $password,
            'MYSQL_TEST_LOGIN_FILE' => PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null',
        ]);
        $process->setInput($input);
        $process->setTimeout(300);

        if ($process->run() !== 0) {
            $diagnostic = self::mysqlDiagnostic($process->getErrorOutput());
            if ($diagnostic !== '') {
                $this->stderr($diagnostic . "\n");
            }
            throw new RuntimeException('MySQL command failed.');
        }

        return $capture ? trim(str_replace("\r\n", "\n", $process->getOutput())) : '';
    }
}
