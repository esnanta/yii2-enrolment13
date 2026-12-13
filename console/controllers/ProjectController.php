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

            if (!$this->confirm('Import legacy fixture into this database?', false)) {
                $this->stderr("Import cancelled.\n");
                return ExitCode::UNSPECIFIED_ERROR;
            }

            // Recheck after confirmation using exactly the same CLI connection options.
            $this->assertEmptyTarget($arguments, $password, $target['dbname']);
            $started = true;
            $this->runMysql($arguments, $password, $sql, false);
            $stage = 'schema verification';
            $this->verifyImport($arguments, $password, $target['dbname']);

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

    private function testConnection(): array
    {
        $target = self::validateTarget((string) env('TEST_DB_DSN'), (string) env('DB_DSN'));
        $username = (string) env('TEST_DB_USERNAME');
        $password = env('TEST_DB_PASSWORD');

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
     * Extract only numeric MySQL diagnostics, never raw SQL or error text.
     */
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
