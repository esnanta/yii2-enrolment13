<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use common\migrations\project\rbac\LegacyRoles;
use common\models\User;
use console\components\LegacyRbacReconciler;
use console\controllers\ProjectController;
use RuntimeException;
use Yii;
use yii\console\ExitCode;
use yii\db\Connection;
use yii\rbac\PhpManager;

require_once Yii::getAlias('@common/migrations/project/legacy/m261214_120000_drop_legacy_rbac.php');

class ProjectLegacyRbacTest extends Unit
{
    private const ROWS = [
        ['id' => 1, 'status' => 2, 'item_name' => 'regular'],
        ['id' => 2, 'status' => 1, 'item_name' => 'regular'],
        ['id' => 3, 'status' => 2, 'item_name' => 'regular'],
        ['id' => 99, 'status' => 2, 'item_name' => 'admin', 'username' => 'operator'],
    ];

    public function testPlanBindsTheDetectedIdentityAndAssignments(): void
    {
        $plan = LegacyRbacReconciler::assignmentPlan(self::ROWS);
        $this->assertSame(['id' => '99', 'username' => 'operator'], $plan['administrator']);
        $this->assertSame(User::ROLE_ADMINISTRATOR, $plan['assignments'][99]);
        $this->assertSame(User::ROLE_USER, $plan['assignments'][1]);
        $changed = self::ROWS;
        $changed[3]['username'] = 'other';
        $this->assertNotSame($plan, LegacyRbacReconciler::assignmentPlan($changed));
        $changed = self::ROWS;
        $changed[3]['id'] = 55;
        $this->assertNotSame($plan, LegacyRbacReconciler::assignmentPlan($changed));
    }

    public function testPlanRejectsAbsentInactiveOrAmbiguousAdministrator(): void
    {
        $admin = self::ROWS[3];
        foreach ([[self::ROWS[0]], [['status' => 1] + $admin], [$admin, ['id' => 77] + $admin]] as $rows) {
            try {
                LegacyRbacReconciler::assignmentPlan($rows);
                $this->fail('Expected administrator detection to fail.');
            } catch (RuntimeException $e) {
                $this->assertStringNotContainsString('operator', $e->getMessage());
            }
        }
    }

    public function testOnlyConfirmedLegacyAdminGetsBackendAccess(): void
    {
        $original = Yii::$app->getAuthManager();
        $auth = new class extends PhpManager {
            protected function loadFromFile($file)
            {
                return [];
            }

            protected function saveToFile($data, $file)
            {
            }
        };
        Yii::$app->set('authManager', $auth);
        try {
            $roles = new LegacyRoles(['assignments' => LegacyRoles::map(self::ROWS, '99')]);
            $roles->up();
            foreach (array_slice(LegacyRbacReconciler::VERSIONS, 1) as $version) {
                require_once Yii::getAlias("@common/migrations/rbac/$version.php");
                (new $version())->up();
            }
            $roles->verify();
            foreach ([1, 2, 3] as $id) {
                $this->assertFalse($auth->checkAccess($id, 'loginToBackend'));
                $this->assertTrue($auth->checkAccess($id, User::ROLE_USER));
            }
            $this->assertTrue($auth->checkAccess(99, 'loginToBackend'));
            $this->assertSame([], $auth->getUserIdsByRole(User::ROLE_MANAGER));
            $this->assertFalse($roles->down());
            $auth->assign($auth->getRole(User::ROLE_MANAGER), 1);
            $this->expectException(RuntimeException::class);
            $roles->verify();
        } finally {
            Yii::$app->set('authManager', $original);
        }
    }

    public function testUnapprovedAssignmentsAreRejected(): void
    {
        $admin = self::ROWS[3];
        foreach ([
            [self::ROWS, '1'], [self::ROWS, '099'], [self::ROWS, ''], [[self::ROWS[0]], '99'],
            [[['status' => 1] + $admin], '99'], [[['status' => 3] + $admin], '99'],
            [[['item_name' => 'manager'] + $admin], '99'], [[$admin, $admin], '99'],
            [[$admin, ['id' => null] + self::ROWS[0]], '99'],
            [[$admin, ['id' => 100] + $admin], '99'],
        ] as [$rows, $id]) {
            try {
                LegacyRoles::map($rows, $id);
                $this->fail('Unexpected role mapping accepted.');
            } catch (RuntimeException $e) {
                $this->assertStringNotContainsString('99', $e->getMessage());
            }
        }
    }

    public function testUnattendedRebuildAndDirectCleanupRefuseBeforeConnecting(): void
    {
        $controller = new ProjectController('project', Yii::$app, ['interactive' => false]);
        $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $controller->runAction('rebuild-rbac'));
        $migration = new \m261214_120000_drop_legacy_rbac(['db' => new Connection(['dsn' => 'mysql:host=invalid'])]);
        $this->assertFalse($migration->up());
        $this->assertFalse($migration->down());
        $this->assertFalse($migration->db->isActive);
    }
}
