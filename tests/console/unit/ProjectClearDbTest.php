<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use console\controllers\ProjectController;
use RuntimeException;
use yii\base\Module;
use yii\console\ExitCode;

class ProjectClearDbTest extends Unit
{
    public function testRejectsNoninteractiveInvocation(): void
    {
        $controller = new ProjectController('project', new Module('test'), [
            'interactive' => false,
        ]);

        $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $controller->actionClearDb());
    }

    public function testBuildsQualifiedDropsInDependencyOrder(): void
    {
        $sql = ClearDbProbe::sql('enrolment-test', [
            'BASE TABLE:' . bin2hex('child'),
            'VIEW:' . bin2hex('a' . chr(96) . 'b'),
            'TRIGGER:' . bin2hex('audit'),
            'EVENT:' . bin2hex('scheduled'),
            'FUNCTION:' . bin2hex('calculate'),
            'PROCEDURE:' . bin2hex('refresh'),
        ]);
        $q = chr(96);
        $prefix = $q . 'enrolment-test' . $q . '.';
        $expected = [
            'SET SESSION FOREIGN_KEY_CHECKS=0;',
            'DROP EVENT ' . $prefix . $q . 'scheduled' . $q . ';',
            'DROP TRIGGER ' . $prefix . $q . 'audit' . $q . ';',
            'DROP VIEW ' . $prefix . $q . 'a' . $q . $q . 'b' . $q . ';',
            'DROP PROCEDURE ' . $prefix . $q . 'refresh' . $q . ';',
            'DROP FUNCTION ' . $prefix . $q . 'calculate' . $q . ';',
            'DROP TABLE ' . $prefix . $q . 'child' . $q . ';',
            'SET SESSION FOREIGN_KEY_CHECKS=1;',
        ];
        $this->assertSame(implode("\n", $expected) . "\n", $sql);
    }

    public function testRejectsUnknownObjectType(): void
    {
        $this->expectException(RuntimeException::class);
        ClearDbProbe::sql('enrolment-test', ['UNKNOWN:6162']);
    }

    public function testRejectsMalformedObjectName(): void
    {
        $this->expectException(RuntimeException::class);
        ClearDbProbe::sql('enrolment-test', ['BASE TABLE:0a']);
    }

    public function testEmptyInventoryDoesNotDropAnything(): void
    {
        $this->assertStringNotContainsString('DROP', ClearDbProbe::sql('enrolment-test', []));
    }
}

class ClearDbProbe extends ProjectController
{
    public static function sql(string $database, array $objects): string
    {
        return parent::clearSql($database, $objects);
    }
}
