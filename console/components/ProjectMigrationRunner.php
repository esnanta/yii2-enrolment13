<?php

namespace console\components;

use DomainException;
use Yii;
use yii\console\ExitCode;
use yii\db\Connection;
use yii\rbac\DbManager;

/** Apply only the approved streams, stopping on the first error or changed plan. */
final class ProjectMigrationRunner
{
    public function __construct(private ProjectDatabaseInspector $inspector, private Connection $db)
    {
    }

    public function apply(bool $setup, array $plan): void
    {
        if ($plan !== $this->inspector->inspect($setup)) {
            throw new DomainException('Database or migration plan changed. Run the preflight again.');
        }
        $expected = $plan['pending'];
        $initialSetup = $setup;
        foreach ($plan['pending'] as $route => $versions) {
            if (!$versions) {
                continue;
            }
            $current = $this->inspector->inspect($initialSetup);
            if ($current['target'] !== $plan['target']
                || array_intersect_key($current['pending'], $expected) !== $expected) {
                throw new DomainException('Migration plan changed between streams. Inspect the migration history.');
            }
            if (in_array($route, ['rbac-migrate', 'project-rbac-migrate'], true)) {
                $auth = Yii::$app->getAuthManager();
                if (!$auth instanceof DbManager || $auth->db !== $this->db) {
                    throw new DomainException('RBAC must use the same database connection as the migration.');
                }
            }
            $config = Yii::$app->controllerMap[$route];
            $config['db'] = $this->db;
            $controller = Yii::createObject($config, [$route, Yii::$app]);
            $controller->interactive = false;
            if ($controller->runAction('up', [count($versions)]) !== ExitCode::OK) {
                throw new DomainException("Failed at $route. Inspect the schema and migration history before retrying.");
            }
            $initialSetup = false;
            $expected[$route] = [];
        }
        $result = $this->inspector->inspect(false);
        if ($result['target'] !== $plan['target'] || array_filter($result['pending'])) {
            throw new DomainException('Final verification failed. Inspect the database before retrying.');
        }
    }
}
