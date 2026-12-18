<?php

namespace console\controllers;

/**
 * Runs the independent project rbac migration stream.
 */
class ProjectRbacMigrateController extends RbacMigrateController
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
