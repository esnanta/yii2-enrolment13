<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use console\components\FixtureMigrations;
use console\controllers\ProjectLegacyMigrateController;
use Yii;
use yii\console\ExitCode;

class ProjectFixtureReplayTest extends Unit
{
    public function testApplicantMigrationReceivesApprovalOnlyFromTheConfiguredRunner(): void
    {
        $runner = new class ('project-legacy-migrate', Yii::$app, [
            'migrationPath' => Yii::getAlias('@common/migrations/project/legacy'),
            'db' => Yii::$app->db,
        ]) extends ProjectLegacyMigrateController {
            public function applicantMigration(): \m261213_151000_reconcile_applicant_tables
            {
                return $this->createMigration(FixtureMigrations::APPLICANTS);
            }
        };

        $this->assertFalse($runner->applicantMigration()->applicationConversionApproved);
        $this->assertNotContains('applicationConversionApproved', $runner->options('up'));

        $runner->applicationConversionApproved = true;
        $this->assertTrue($runner->applicantMigration()->applicationConversionApproved);
    }

    public function testReplayAcceptsOnlyAuditedPrefixesWithLaterFilesPresent(): void
    {
        foreach (['legacy' => FixtureMigrations::LEGACY, 'db' => FixtureMigrations::PROJECT] as $stream => $versions) {
            $path = Yii::getAlias('@common/migrations/project/' . $stream);
            $stage = [];
            foreach ($versions as $version) {
                $stage[] = "$path/$version.php";
                $this->assertTrue(FixtureMigrations::matches($path, $stage));
            }
            $this->assertFalse(FixtureMigrations::matches($path, []));
            $this->assertFalse(FixtureMigrations::matches($path, array_slice($stage, 1)));
            $this->assertFalse(FixtureMigrations::matches($path, array_reverse($stage)));
            $this->assertFalse(FixtureMigrations::matches($path, [...$stage, "$path/m999999_999999_unknown.php"]));
        }
    }

    public function testEachBoundedReplayStopsBeforeTheNextStage(): void
    {
        $runner = new class ('project-legacy-migrate', Yii::$app, [
            'migrationPath' => '@common/migrations/project/legacy',
            'interactive' => false,
        ]) extends ProjectLegacyMigrateController {
            public array $applied = [];

            protected function getMigrationHistory($limit)
            {
                return array_fill_keys($this->applied, 1);
            }

            protected function getMigrationNameLimit()
            {
                return null;
            }

            protected function migrateUp($class)
            {
                $this->applied[] = $class;
                return true;
            }
        };
        foreach ([1, 2, 1, 1, 1, 1] as $limit) {
            $end = count($runner->applied) + $limit;
            $this->assertSame(ExitCode::OK, $runner->runAction('up', [$limit]));
            $this->assertSame(array_slice(FixtureMigrations::LEGACY, 0, $end), $runner->applied);
        }
        $this->assertNotContains(FixtureMigrations::CLEANUP, $runner->applied);
        $this->assertSame(ExitCode::OK, $runner->runAction('up', [1]));
        $this->assertSame(FixtureMigrations::AFTER_RBAC, $runner->applied);
        $this->assertNotContains(FixtureMigrations::OBSOLETE, $runner->applied);
    }
}
