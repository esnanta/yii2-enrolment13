<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use console\components\StarterKitReconciler;
use Yii;

require_once Yii::getAlias('@common/migrations/project/legacy/m261213_130000_reconcile_starter_kit_seed.php');

class ProjectStarterKitReconciliationTest extends Unit
{
    public function testOriginalFixedIdSeedIsNotExecuted(): void
    {
        $run = array_merge(StarterKitReconciler::BEFORE, StarterKitReconciler::AFTER);
        $this->assertNotContains(StarterKitReconciler::SEED,$run);
        $this->assertNotContains(StarterKitReconciler::USER,$run);
        $this->assertNotContains(StarterKitReconciler::PAGE,$run);
        $this->assertCount(13,$run);
        $this->assertCount(16,array_unique(StarterKitReconciler::versions()));
    }

    public function testRequiredSettingsAreExplicit(): void
    {
        $settings = \m261213_130000_reconcile_starter_kit_seed::settings();
        $this->assertCount(5,$settings);
        $this->assertSame('disabled',$settings['frontend.maintenance']);
    }
}
