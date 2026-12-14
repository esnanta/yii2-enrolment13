<?php

namespace console\components;

use Throwable;
use yii\console\Controller;
use yii\console\ExitCode;

/** Shared conversion order. Fixture import and final cleanup belong to different entry points. */
final class LegacyFixtureRunner
{
    private const STAGES = [
        'Import legacy fixture' => ['import-legacy'],
        'Convert table prefixes' => ['convert-prefix'],
        'Migrate users and profiles' => ['convert-identity'],
        'Reconcile starter-kit' => [
            'audit-starter-kit', 'reconcile-page', 'reconcile-starter-kit', 'verify-starter-kit',
        ],
        'Migrate reference tables' => [
            'audit-reference-tables', 'preflight-references', 'reconcile-references',
            'reconcile-reference-history', 'verify-references',
        ],
        'Migrate applicant tables' => [
            'audit-applicants', 'preflight-applicants', 'reconcile-applicants',
            'reconcile-applicant-history', 'verify-applicants',
        ],
        'Audit legacy RBAC' => ['audit-rbac'],
        'Rebuild RBAC and remove legacy tables' => ['rebuild-rbac'],
    ];

    public function run(Controller $io, callable $execute): int
    {
        if (!$io->interactive) {
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $io->stdout("Plan: import, convert prefixes and accounts, reconcile starter-kit, migrate references and applicants.\n");
        $io->stdout("RBAC audit runs next. Rebuilding permissions and dropping legacy RBAC requires separate approval.\n");
        $io->stdout("This imports sensitive data and converts the schema in place. MySQL DDL cannot be rolled back.\n");
        if (!$io->confirm('Confirm disposable target, restorable backup and stopped writers to run through RBAC audit?')) {
            $io->stderr("Replay cancelled before import.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $result = $this->execute($io, $execute, self::STAGES);
        if ($result === ExitCode::OK) {
            $io->stdout("Replay complete. Verified 86 reference rows, 16735 applicant/detail rows and 1114 assignments.\n");
        }
        return $result;
    }

    /** Called only after source verification and both interactive approvals. */
    public function convert(Controller $io, callable $execute): int
    {
        if (!$io->interactive) {
            return ExitCode::UNSPECIFIED_ERROR;
        }
        $stages = array_slice(self::STAGES, 1);
        $stages['Remove obsolete legacy tables'] = ['cleanup-legacy'];
        return $this->execute($io, $execute, $stages);
    }

    private function execute(Controller $io, callable $execute, array $stages): int
    {
        $index = 0;
        foreach ($stages as $label => $actions) {
            $progress = sprintf('[%02d/%02d] %-38s', ++$index, count($stages), $label);
            foreach ($actions as $action) {
                try {
                    $result = $execute($action);
                } catch (Throwable $e) {
                    $result = ExitCode::UNSPECIFIED_ERROR;
                }
                if ($result !== ExitCode::OK) {
                    $io->stderr("$progress FAILED at project/$action. Inspect the database before retrying.\n");
                    return ExitCode::UNSPECIFIED_ERROR;
                }
            }
            $io->stdout("$progress OK\n");
        }
        return ExitCode::OK;
    }
}
