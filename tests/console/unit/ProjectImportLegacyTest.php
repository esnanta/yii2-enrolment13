<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use console\controllers\ProjectController;
use InvalidArgumentException;
use RuntimeException;
use yii\base\Module;
use yii\console\ExitCode;

class ProjectImportLegacyTest extends Unit
{
    public function testAcceptsDistinctTestSchema(): void
    {
        $target = ImportTargetProbe::target(
            'mysql:host=db;dbname=enrolment-test',
            'mysql:host=db;port=3306;dbname=enrolment'
        );

        $this->assertSame('enrolment-test', $target['dbname']);
        $this->assertSame('3306', $target['port']);
    }

    public function testRejectsApplicationSchemaEvenWithDifferentHost(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ImportTargetProbe::target(
            'mysql:host=other;dbname=enrolment-test',
            'mysql:host=db;dbname=enrolment-test'
        );
    }

    public function testRejectsDatabaseWithoutTestSuffix(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ImportTargetProbe::target(
            'mysql:host=db;dbname=enrolment',
            'mysql:host=db;dbname=production'
        );
    }

    public function testRejectsAmbiguousDsn(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ImportTargetProbe::target(
            'mysql:host=db;dbname=enrolment-test;dbname=production',
            'mysql:host=db;dbname=enrolment'
        );
    }

    public function testRejectsSocketDsn(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ImportTargetProbe::target(
            'mysql:unix_socket=/tmp/mysql.sock;dbname=enrolment-test',
            'mysql:host=db;dbname=enrolment'
        );
    }

    public function testMysqlDiagnosticDoesNotExposeErrorText(): void
    {
        $this->assertSame(
            'MySQL error code: 1062, SQL line: 42',
            ImportTargetProbe::diagnostic("ERROR 1062 (23000) at line 42: Duplicate entry 'private value'")
        );
        $this->assertSame('MySQL error code: 1045', ImportTargetProbe::diagnostic(
            "ERROR 1045 (28000): Access denied for user 'private user'"
        ));
        $this->assertSame('', ImportTargetProbe::diagnostic('unrecognized private output'));
    }

    public function testImportSqlRestoresSessionForeignKeyChecks(): void
    {
        $fixture = "INSERT INTO synthetic VALUES (1);\n";
        $this->assertSame(
            "SET SESSION FOREIGN_KEY_CHECKS=0;\n" . $fixture
            . "\nSET SESSION FOREIGN_KEY_CHECKS=1;\nSELECT @@SESSION.FOREIGN_KEY_CHECKS;\n",
            ImportTargetProbe::importSql($fixture)
        );
    }

    public function testAuditQueriesExcludeNullReferences(): void
    {
        $definitions = $this->syntheticDefinitions();
        $sql = ImportTargetProbe::auditSql($definitions);
        $q = chr(96);
        $this->assertStringContainsString(
            "SELECT 'fk_0', COUNT(*) FROM {$q}tx_auth_item_child{$q} AS c WHERE c.{$q}parent{$q} IS NOT NULL"
            . " AND NOT EXISTS (SELECT 1 FROM {$q}tx_auth_item{$q} AS p WHERE p.{$q}name{$q} = c.{$q}parent{$q});",
            $sql
        );
        $this->assertSame(39, substr_count($sql, 'COUNT(*)'));
    }

    public function testAuditRejectsDuplicateConstraintMetadata(): void
    {
        $definitions = $this->syntheticDefinitions();
        $definitions[38] = $definitions[0];
        $this->expectException(RuntimeException::class);
        ImportTargetProbe::auditSql($definitions);
    }

    public function testAuditCountsAcceptLegacyOrphans(): void
    {
        $definitions = $this->syntheticDefinitions();
        $results = array_map(static fn (int $i): string => "fk_{$i}\t" . ($i === 0 ? '2' : '0'), range(0, 38));
        $counts = ImportTargetProbe::auditCounts($definitions, $results);
        $this->assertCount(39, $counts);
        $this->assertSame(2, $counts['fk_0']);
        $this->assertSame(0, $counts['fk_38']);
    }

    public function testAuditRejectsIncompleteResults(): void
    {
        $this->expectException(RuntimeException::class);
        ImportTargetProbe::auditCounts($this->syntheticDefinitions(), ['fk_0' . "\t0"]);
    }

    private function syntheticDefinitions(): array
    {
        return array_map(
            static fn (int $i): string => "fk_{$i}\ttx_auth_item_child\tparent\ttx_auth_item\tname",
            range(0, 38)
        );
    }

    public function testRejectsNoninteractiveInvocation(): void
    {
        $controller = new ProjectController('project', new Module('test'), [
            'interactive' => false,
        ]);

        $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $controller->actionImportLegacy());
    }
}

class ImportTargetProbe extends ProjectController
{
    public static function importSql(string $fixture): string
    {
        return parent::fixtureImportSql($fixture);
    }

    public static function auditSql(array $definitions): string
    {
        return parent::orphanAuditSql($definitions);
    }

    public static function auditCounts(array $definitions, array $results): array
    {
        return parent::orphanAuditCounts($definitions, $results);
    }

    public static function diagnostic(string $stderr): string
    {
        return parent::mysqlDiagnostic($stderr);
    }

    public static function target(string $testDsn, string $applicationDsn): array
    {
        return parent::validateTarget($testDsn, $applicationDsn);
    }
}
