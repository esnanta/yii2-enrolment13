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

    /** Bound to the verified fixture before confirmation. Never exposed as a CLI option. */
    public ?array $cleanupSnapshot = null;

    protected function createMigration($class)
    {
        if ($this->cleanupSnapshot !== null && $class !== \console\components\FixtureMigrations::OBSOLETE) {
            throw new \RuntimeException('Unexpected pending migration during cleanup.');
        }
        $migration = parent::createMigration($class);
        if ($class === \console\components\FixtureMigrations::CLEANUP) {
            $migration->confirmed = $this->rbacRebuilt;
        }
        if ($class === \console\components\FixtureMigrations::OBSOLETE) {
            $migration->approvedSnapshot = $this->cleanupSnapshot;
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
