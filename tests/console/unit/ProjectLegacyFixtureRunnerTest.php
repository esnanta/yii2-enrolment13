<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use console\components\LegacyFixtureRunner;
use console\controllers\ProjectController;
use RuntimeException;
use Yii;
use yii\console\ExitCode;

class ProjectLegacyFixtureRunnerTest extends Unit
{
    private const ACTIONS = [
        'import-legacy', 'convert-prefix', 'convert-identity', 'audit-starter-kit',
        'reconcile-page', 'reconcile-starter-kit', 'verify-starter-kit',
        'audit-reference-tables', 'preflight-references', 'reconcile-references',
        'reconcile-reference-history', 'verify-references', 'audit-applicants',
        'preflight-applicants', 'reconcile-applicants', 'reconcile-applicant-history',
        'verify-applicants', 'audit-rbac', 'rebuild-rbac',
    ];

    public function testTwoPromptsCoverOnlyTheApprovedSequence(): void
    {
        $io = new ReplayConsole('project', Yii::$app);
        $result = (new LegacyFixtureRunner())->run($io, [$io, 'executeStep']);
        $this->assertSame(ExitCode::OK, $result);
        $this->assertSame(self::ACTIONS, $io->steps);
        $this->assertTrue($io->rebuilt);
        $this->assertSame(['confirm', 'admin'], $io->questions);
        $this->assertSame(8, substr_count($io->output, " OK\n"));
        $this->assertStringNotContainsString('98765', $io->output);
        foreach (self::ACTIONS as $action) {
            $this->assertNotNull($io->createAction($action));
        }
    }

    public function testFirstDeclineStopsBeforeImport(): void
    {
        $io = new ReplayConsole('project', Yii::$app, ['approved' => false]);
        $this->assertSame(ExitCode::UNSPECIFIED_ERROR, (new LegacyFixtureRunner())->run($io, [$io, 'executeStep']));
        $this->assertSame([], $io->steps);
        $this->assertSame(['confirm'], $io->questions);
    }

    public function testDecliningAdministratorConfirmationStopsBeforeRebuild(): void
    {
        $io = new ReplayConsole('project', Yii::$app, ['approveAdmin' => false]);
        $result = (new LegacyFixtureRunner())->run($io, [$io, 'executeStep']);
        $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $result);
        $this->assertSame(['confirm', 'admin'], $io->questions);
        $this->assertFalse($io->rebuilt);
        $this->assertStringNotContainsString('Replay complete', $io->output);
    }

    public function testStandaloneApprovalShowsEscapedIdentityOnceAndDefaultsToNo(): void
    {
        $io = new ReplayConsole('project', Yii::$app, ['quietFixture' => true]);
        $this->assertTrue($io->confirmAdministrator(['id' => '98765', 'username' => "operator\n\x1b[2J"]));
        $this->assertSame(['admin'], $io->questions);
        $this->assertStringContainsString('98765', $io->adminQuestion);
        $this->assertStringContainsString('operator\n\u001b[2J', $io->adminQuestion);
        $this->assertStringNotContainsString("\x1b", $io->adminQuestion);
        $this->assertStringContainsString('DROP', $io->adminQuestion);
        $this->assertFalse($io->adminDefault);
    }

    public function testFailureAtAnyStepStopsImmediatelyAndReportsOnlyTheStep(): void
    {
        foreach (self::ACTIONS as $index => $action) {
            $io = new ReplayConsole('project', Yii::$app, ['failure' => $action]);
            $result = (new LegacyFixtureRunner())->run($io, [$io, 'executeStep']);
            $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $result);
            $this->assertSame(array_slice(self::ACTIONS, 0, $index + 1), $io->steps);
            $this->assertSame($action === 'rebuild-rbac' ? ['confirm', 'admin'] : ['confirm'], $io->questions);
            $this->assertStringContainsString("FAILED at project/$action", $io->output);
            $this->assertStringNotContainsString('driver detail', $io->output);
            $this->assertStringNotContainsString('Replay complete', $io->output);
        }
    }

    public function testNoninteractiveRefusalAndOptionsAreScopedToReplay(): void
    {
        $io = new ReplayConsole('project', Yii::$app, ['interactive' => false]);
        $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $io->runAction('replay-legacy', ['verbose' => '1']));
        $this->assertTrue($io->verbose);
        $this->assertNotContains('verbose', $io->options('import-legacy'));
        $this->assertNotContains('quietFixture', $io->options('replay-legacy'));
        $this->assertSame(ExitCode::UNSPECIFIED_ERROR, (new LegacyFixtureRunner())->run($io, [$io, 'executeStep']));
        $this->assertSame([], $io->questions);
        $this->assertSame([], $io->steps);
    }

    public function testApprovedConversionStartsWithExistingTablesAndEndsWithCleanup(): void
    {
        $io = new ReplayConsole('project', Yii::$app);
        $steps = [];
        $result = (new LegacyFixtureRunner())->convert($io, static function (string $action) use (&$steps): int {
            $steps[] = $action;
            return ExitCode::OK;
        });
        $this->assertSame(ExitCode::OK, $result);
        $this->assertSame([...array_slice(self::ACTIONS, 1), 'cleanup-legacy'], $steps);
        $this->assertSame([], $io->questions);
    }

    public function testFailedRbacConversionSkipsObsoleteTableRemoval(): void
    {
        $io = new ReplayConsole('project', Yii::$app);
        $steps = [];
        $result = (new LegacyFixtureRunner())->convert($io, static function (string $action) use (&$steps): int {
            $steps[] = $action;
            return $action === 'rebuild-rbac' ? ExitCode::UNSPECIFIED_ERROR : ExitCode::OK;
        });
        $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $result);
        $this->assertSame(array_slice(self::ACTIONS, 1), $steps);
        $this->assertStringContainsString('FAILED at project/rebuild-rbac', $io->output);
    }
}

final class ReplayConsole extends ProjectController
{
    public bool $approved = true;
    public bool $approveAdmin = true;
    public bool $rebuilt = false;
    public string $adminQuestion = '';
    public ?bool $adminDefault = null;
    public string $failure = '';
    public array $questions = [];
    public array $steps = [];
    public string $output = '';

    public function stdout($string)
    {
        $this->output .= $string;
        return strlen($string);
    }

    public function stderr($string)
    {
        return $this->stdout($string);
    }

    public function confirm($message, $default = false)
    {
        if (str_contains($message, 'administrator access')) {
            $this->questions[] = 'admin';
            $this->adminQuestion = $message;
            $this->adminDefault = $default;
            return $this->approveAdmin;
        }
        $this->questions[] = 'confirm';
        return $this->approved;
    }

    public function confirmAdministrator(array $admin): bool
    {
        return parent::confirmAdministrator($admin);
    }

    public function executeStep(string $action): int
    {
        $this->steps[] = $action;
        if ($action === 'rebuild-rbac'
            && !$this->confirmAdministrator(['id' => '98765', 'username' => 'operator'])) {
            return ExitCode::UNSPECIFIED_ERROR;
        }
        if ($action === $this->failure) {
            if ($action === 'audit-rbac') {
                throw new RuntimeException('driver detail');
            }
            return ExitCode::UNSPECIFIED_ERROR;
        }
        if ($action === 'rebuild-rbac') {
            $this->rebuilt = true;
        }
        return ExitCode::OK;
    }
}
