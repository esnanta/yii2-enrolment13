<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use RuntimeException;
use Yii;
use m261213_120000_convert_legacy_prefix as PrefixMigration;

require_once Yii::getAlias('@common/migrations/project/legacy/m261213_120000_convert_legacy_prefix.php');

class ProjectPrefixMigrationTest extends Unit
{
    public function testPlanCoversAllLegacyTables(): void
    {
        $this->assertCount(24, PrefixMigration::RETAINED);
        $this->assertCount(14, PrefixMigration::DEFERRED);
        $this->assertCount(38, array_unique(array_merge(PrefixMigration::RETAINED, PrefixMigration::DEFERRED)));
        foreach (['profile', 'auth_item', 'migration', 'session', 'token'] as $name) {
            $this->assertContains($name, PrefixMigration::DEFERRED);
        }
    }

    public function testInventoryRejectsCollision(): void
    {
        $this->expectException(RuntimeException::class);
        PrefixMigration::assertInventory(['tx_user', 't_user'], ['tx_user']);
    }

    public function testInventoryRejectsPartialRename(): void
    {
        $this->expectException(RuntimeException::class);
        PrefixMigration::assertInventory(['t_user'], ['tx_user']);
    }

    public function testPreservationAllowsUpdatedForeignKeyTargets(): void
    {
        $before = [
            'tables' => ['tx_user' => ['rows' => 2], 'tx_profile' => ['rows' => 2]],
            'foreignKeys' => [['child_table' => 'tx_profile', 'parent_table' => 'tx_user']],
        ];
        $after = [
            'tables' => ['t_user' => ['rows' => 2], 'tx_profile' => ['rows' => 2]],
            'foreignKeys' => [['child_table' => 'tx_profile', 'parent_table' => 't_user']],
        ];
        PrefixMigration::assertPreserved($before, $after, ['tx_user' => 't_user']);
        $this->addToAssertionCount(1);
    }

    public function testPreservationRejectsLostRows(): void
    {
        $this->expectException(RuntimeException::class);
        PrefixMigration::assertPreserved(
            ['tables' => ['tx_user' => ['rows' => 2]], 'foreignKeys' => []],
            ['tables' => ['t_user' => ['rows' => 1]], 'foreignKeys' => []],
            ['tx_user' => 't_user']
        );
    }

    public function testPreservationRejectsLostForeignKey(): void
    {
        $this->expectException(RuntimeException::class);
        PrefixMigration::assertPreserved(
            ['tables' => ['tx_user' => ['rows' => 2]], 'foreignKeys' => [['child_table' => 'tx_profile', 'parent_table' => 'tx_user']]],
            ['tables' => ['t_user' => ['rows' => 2]], 'foreignKeys' => []],
            ['tx_user' => 't_user']
        );
    }
}
