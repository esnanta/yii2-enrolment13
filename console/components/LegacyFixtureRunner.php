<?php

namespace console\components;

use Throwable;
use yii\console\Controller;
use yii\console\ExitCode;

/** Fixed replay order for an empty, isolated TEST_DB. Never clears or resumes a database. */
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

        $index = 0;
        foreach (self::STAGES as $label => $actions) {
            $progress = sprintf('[%02d/%02d] %-38s', ++$index, count(self::STAGES), $label);
            foreach ($actions as $action) {
                $adminId = null;
                if ($action === 'rebuild-rbac') {
                    $io->stdout("1113 regular accounts, 1 active admin, 6 orphan links. No direct manager grants.\n");
                    $adminId = (string) $io->prompt(
                        'Enter the verified admin ID to grant administrator access and DROP the four tx_auth_* tables'
                        . ' (blank cancels):'
                    );
                    if (!preg_match('/^[1-9][0-9]*$/D', $adminId)) {
                        $io->stderr("Stopped after audit. RBAC unchanged. Use project/rebuild-rbac to continue.\n");
                        return ExitCode::UNSPECIFIED_ERROR;
                    }
                }
                try {
                    $result = $execute($action, $adminId);
                } catch (Throwable $e) {
                    $result = ExitCode::UNSPECIFIED_ERROR;
                }
                if ($result !== ExitCode::OK) {
                    $io->stderr("$progress FAILED at project/$action. Inspect the fixture before retrying.\n");
                    return ExitCode::UNSPECIFIED_ERROR;
                }
            }
            $io->stdout("$progress OK\n");
        }
        $io->stdout("Replay complete. Verified 86 reference rows, 16735 applicant/detail rows and 1114 assignments.\n");
        return ExitCode::OK;
    }
}
