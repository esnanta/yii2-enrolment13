<?php

namespace console\controllers;

use yii\console\controllers\MigrateController;

/**
 * Runs the independent project legacy migration stream.
 */
class ProjectLegacyMigrateController extends MigrateController
{
    use \console\components\FixtureOutput;

    /** Set only by the interactive RBAC rebuild after verifying its committed baseline. */
    public bool $rbacRebuilt = false;

    protected function createMigration($class)
    {
        $migration = parent::createMigration($class);
        if ($class === \console\components\FixtureMigrations::CLEANUP) {
            $migration->confirmed = $this->rbacRebuilt;
        }
        return $migration;
    }

    /**
     * Refuse a full-schema reset on a project migration stream.
     */
    public function actionFresh()
    {
        $this->stderr("Fresh is disabled for project migration streams.\n");
        return \yii\console\ExitCode::UNSPECIFIED_ERROR;
    }
}
