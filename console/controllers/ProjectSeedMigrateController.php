<?php

namespace console\controllers;

use yii\console\controllers\MigrateController;

/**
 * Runs the independent project seed migration stream.
 */
class ProjectSeedMigrateController extends MigrateController
{
    /**
     * Refuse a full-schema reset on a project migration stream.
     */
    public function actionFresh()
    {
        $this->stderr("Fresh is disabled for project migration streams.\n");
        return \yii\console\ExitCode::UNSPECIFIED_ERROR;
    }
}
