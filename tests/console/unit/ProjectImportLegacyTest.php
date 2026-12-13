<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use console\controllers\ProjectController;
use InvalidArgumentException;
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
    public static function target(string $testDsn, string $applicationDsn): array
    {
        return parent::validateTarget($testDsn, $applicationDsn);
    }
}
