<?php

namespace console\controllers;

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
    private const FIXTURE = '@common/migrations/project/seed/sql/zttrhcuc_psb.sql';
    private const FIXTURE_BLOB = 'deb28745cbbc77d4b8ba4ed1bba2410f43bbc096';
    private const TABLES = [
        'tx_applicant', 'tx_applicant_almamater', 'tx_applicant_document',
        'tx_applicant_family', 'tx_applicant_grade', 'tx_applicant_standing',
        'tx_asset', 'tx_asset_category', 'tx_auth_assignment', 'tx_auth_item',
        'tx_auth_item_child', 'tx_auth_rule', 'tx_counter', 'tx_course',
        'tx_dashblock', 'tx_document', 'tx_educational_stage', 'tx_employment',
        'tx_event', 'tx_import_attribute', 'tx_import_data', 'tx_income',
        'tx_migration', 'tx_notification', 'tx_occupation', 'tx_office',
        'tx_page', 'tx_profile', 'tx_religion', 'tx_residence', 'tx_semester',
        'tx_session', 'tx_site_link', 'tx_social_account', 'tx_staff',
        'tx_token', 'tx_transportation', 'tx_user',
    ];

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

        try {
            $target = self::validateTarget((string) env('TEST_DB_DSN'), (string) env('DB_DSN'));
            $username = (string) env('TEST_DB_USERNAME');
            $password = env('TEST_DB_PASSWORD');

            if ($username === '' || !is_string($password) || preg_match('/[\x00\r\n]/', $username . $password)) {
                throw new InvalidArgumentException('Invalid test database credentials.');
            }

            $fixture = Yii::getAlias(self::FIXTURE);
            $sql = is_readable($fixture) ? file_get_contents($fixture) : false;
            if ($sql === false || sha1('blob ' . strlen($sql) . "\0" . $sql) !== self::FIXTURE_BLOB) {
                throw new RuntimeException('Audited fixture is missing or has changed.');
            }

            $arguments = [
                'mysql', '--no-defaults', '--protocol=TCP',
                '--host=' . $target['host'], '--port=' . $target['port'],
                '--user=' . $username, '--database=' . $target['dbname'],
                '--connect-timeout=5', '--skip-reconnect', '--default-character-set=utf8mb4',
                '--batch', '--skip-column-names', '--raw', '--binary-mode', '--local-infile=0',
            ];

            $this->assertEmptyTarget($arguments, $password, $target['dbname']);
            $this->stdout("Target: {$target['host']}:{$target['port']}/{$target['dbname']}\n");
            $this->stdout("Use only an isolated disposable database with no concurrent writers.\n");
            $this->stdout("The fixture contains sensitive legacy data; restrict access.\n");

            if ($this->prompt('Type the exact target database name to import:') !== $target['dbname']) {
                $this->stderr("Import cancelled.\n");
                return ExitCode::UNSPECIFIED_ERROR;
            }

            // Recheck after confirmation using exactly the same CLI connection options.
            $this->assertEmptyTarget($arguments, $password, $target['dbname']);
            $started = true;
            $this->runMysql($arguments, $password, $sql, false);
            $this->verifyImport($arguments, $password, $target['dbname']);

            return ExitCode::OK;
        } catch (Throwable $exception) {
            // Never print driver/process exceptions, SQL, child output or credentials.
            if ($started) {
                $this->stderr("Import or verification failed. Inspect the disposable target; do not retry on partial data.\n");
            } else {
                $this->stderr("Import refused: check the test DSN, credentials, audited fixture, mysql client and empty target.\n");
            }

            return ExitCode::UNSPECIFIED_ERROR;
        }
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
            . ' + (SELECT COUNT(*) FROM information_schema.EVENTS WHERE EVENT_SCHEMA = DATABASE());';

        if ($this->runMysql($arguments, $password, $query) !== $database . "\n0") {
            throw new RuntimeException('Target is not empty or cannot be verified.');
        }
    }

    private function verifyImport(array $arguments, string $password, string $database): void
    {
        $counts = array_map(
            static fn (string $table): string => 'SELECT COUNT(*) AS n FROM ' . chr(96) . $table . chr(96),
            self::TABLES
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

        if ($actualDatabase !== $database || $lines !== self::TABLES || $foreignKeys !== '39'
            || !is_string($rowCount) || !ctype_digit($rowCount)) {
            throw new RuntimeException('Fixture schema verification failed.');
        }

        $this->stdout("Import verified: 38 tables, 39 foreign keys, {$rowCount} total rows.\n");
    }

    /**
     * Use the same CLI connection for checks and import; never echo child output.
     */
    protected function runMysql(array $arguments, string $password, string $input, bool $capture = true): string
    {
        $process = new Process($arguments, null, [
            'MYSQL_PWD' => $password,
            'MYSQL_TEST_LOGIN_FILE' => PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null',
        ]);
        $process->setInput($input);
        $process->setTimeout(300);

        if (!$capture) {
            $process->disableOutput();
        }

        if ($process->run() !== 0) {
            throw new RuntimeException('MySQL command failed.');
        }

        return $capture ? trim(str_replace("\r\n", "\n", $process->getOutput())) : '';
    }
}
