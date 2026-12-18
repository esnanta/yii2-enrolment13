<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use console\controllers\ProjectMigrateController;
use console\controllers\ProjectSeedMigrateController;
use console\controllers\ProjectRbacMigrateController;
use console\controllers\ProjectLegacyMigrateController;
use console\controllers\RbacMigrateController;
use Yii;
use yii\base\Module;
use yii\console\controllers\MigrateController;
use yii\console\ExitCode;
use yii\db\Connection;

class ProjectMigrationStreamsTest extends Unit
{
    private function definitions(): array
    {
        return [
            'project-migrate' => [ProjectMigrateController::class, 'db', 'system_project_migration'],
            'project-seed-migrate' => [ProjectSeedMigrateController::class, 'seed', 'system_project_seed_migration'],
            'project-rbac-migrate' => [ProjectRbacMigrateController::class, 'rbac', 'system_project_rbac_migration'],
            'project-legacy-migrate' => [ProjectLegacyMigrateController::class, 'legacy', 'system_project_legacy_migration'],
        ];
    }

    public function testStreamsHaveDistinctPathsAndHistories(): void
    {
        $config = require Yii::getAlias('@console/config/console.php');
        $map = $config['controllerMap'];
        $histories = [];
        foreach ($this->definitions() as $route => [$class, $directory, $history]) {
            $this->assertSame($class, $map[$route]['class']);
            $this->assertSame('@common/migrations/project/' . $directory, $map[$route]['migrationPath']);
            $this->assertDirectoryExists(Yii::getAlias($map[$route]['migrationPath']));
            $this->assertSame('{{%' . $history . '}}', $map[$route]['migrationTable']);
            $histories[] = $map[$route]['migrationTable'];
        }
        $this->assertSame('{{%system_db_migration}}', $map['migrate']['migrationTable']);
        $this->assertSame('{{%system_rbac_migration}}', $map['rbac-migrate']['migrationTable']);
        $histories[] = $map['migrate']['migrationTable'];
        $histories[] = $map['rbac-migrate']['migrationTable'];
        $this->assertCount(6, array_unique($histories));
        $this->assertSame('@common/migrations/db', $map['migrate']['migrationPath']);
        $this->assertSame('@common/migrations/rbac/', $map['rbac-migrate']['migrationPath']);
        $this->assertSame('@common/rbac/views/migration.php', $map['project-rbac-migrate']['templateFile']);
        $this->assertSame(MigrateController::class, $map['migrate']['class']);
        $this->assertSame(RbacMigrateController::class, $map['rbac-migrate']['class']);
    }

    public function testProjectControllersRejectFreshWithoutConnecting(): void
    {
        $module = new Module('test');
        $db = new Connection();
        foreach ($this->definitions() as $route => [$class, $directory, $history]) {
            $controller = new $class($route, $module, [
                'db' => $db,
                'interactive' => false,
                'migrationPath' => '@common/migrations/project/' . $directory,
                'migrationTable' => '{{%' . $history . '}}',
            ]);
            $this->assertInstanceOf(MigrateController::class, $controller);
            $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $controller->actionFresh());
            $this->assertFalse($db->getIsActive());
        }
    }

    public function testRbacStreamUsesExistingRbacController(): void
    {
        $this->assertTrue(is_subclass_of(ProjectRbacMigrateController::class, RbacMigrateController::class));
    }
}
