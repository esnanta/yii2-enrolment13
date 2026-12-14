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
        $this->assertSame(self::ACTIONS, array_keys($io->steps));
        $this->assertSame(['rebuild-rbac' => '98765'], array_filter($io->steps));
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

    public function testBlankOrInvalidAdminStopsAfterReadOnlyAudit(): void
    {
        foreach (['', 'yes', '0', '01'] as $answer) {
            $io = new ReplayConsole('project', Yii::$app, ['answer' => $answer]);
            $result = (new LegacyFixtureRunner())->run($io, [$io, 'executeStep']);
            $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $result);
            $this->assertSame(array_slice(self::ACTIONS, 0, -1), array_keys($io->steps));
            $this->assertSame(['confirm', 'admin'], $io->questions);
            $this->assertStringNotContainsString('Replay complete', $io->output);
        }
    }

    public function testFailureAtAnyStepStopsImmediatelyAndReportsOnlyTheStep(): void
    {
        foreach (self::ACTIONS as $index => $action) {
            $io = new ReplayConsole('project', Yii::$app, ['failure' => $action]);
            $result = (new LegacyFixtureRunner())->run($io, [$io, 'executeStep']);
            $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $result);
            $this->assertSame(array_slice(self::ACTIONS, 0, $index + 1), array_keys($io->steps));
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
}

final class ReplayConsole extends ProjectController
{
    public bool $approved = true;
    public string $answer = '98765';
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
        $this->questions[] = 'confirm';
        return $this->approved;
    }

    public function prompt($text, $options = [])
    {
        $this->questions[] = 'admin';
        return $this->answer;
    }

    public function executeStep(string $action, ?string $adminId): int
    {
        $this->steps[$action] = $adminId;
        if ($action === $this->failure) {
            if ($action === 'audit-rbac') {
                throw new RuntimeException('driver detail');
            }
            return ExitCode::UNSPECIFIED_ERROR;
        }
        return ExitCode::OK;
    }
}
