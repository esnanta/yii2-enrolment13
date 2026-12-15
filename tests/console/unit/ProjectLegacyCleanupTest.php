<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use console\components\FixtureMigrations;
use console\controllers\ProjectController;
use console\controllers\ProjectLegacyMigrateController;
use m261214_130000_drop_obsolete_legacy_tables as Cleanup;
use Yii;
use yii\console\ExitCode;
use yii\db\Connection;

require_once Yii::getAlias('@common/migrations/project/legacy/' . FixtureMigrations::OBSOLETE . '.php');

class ProjectLegacyCleanupTest extends Unit
{
    public function testOnlyApprovedSourcesAreRemovedInDependencyOrder(): void
    {
        $this->assertSame([
            'tx_import_attribute' => 18, 'tx_import_data' => 1, 'tx_applicant_standing' => 0,
            'tx_dashblock' => 0, 'tx_notification' => 0, 'tx_social_account' => 0,
            'tx_session' => 367, 'tx_token' => 825,
        ], Cleanup::CANDIDATES);
        $this->assertSame(array_keys(Cleanup::CANDIDATES), array_keys(Cleanup::SOURCE_COLUMNS));
        $this->assertSame(1211, array_sum(Cleanup::CANDIDATES));
        $this->assertCount(46, Cleanup::RETAINED);
        $this->assertSame([...FixtureMigrations::AFTER_RBAC, Cleanup::class], FixtureMigrations::AFTER_CLEANUP);
    }

    public function testRawAndUnattendedCleanupRefuseWithoutConnecting(): void
    {
        $db = new Connection(['dsn' => 'mysql:host=invalid']);
        $migration = new Cleanup(['db' => $db]);
        $this->assertFalse($migration->up());
        $this->assertFalse($migration->down());
        $controller = new ProjectController('project', Yii::$app, ['interactive' => false]);
        $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $controller->runAction('cleanup-legacy'));
        $runner = new ProjectLegacyMigrateController('project-legacy-migrate', Yii::$app, ['db' => $db]);
        $this->assertNotContains('cleanupSnapshot', $runner->options('up'));
        $this->assertFalse($db->isActive);
    }
}
