<?php

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\models\Applicant;
use common\models\Counter;
use common\models\User;
use DateTimeImmutable;
use DateTimeZone;
use DomainException;
use Yii;
use yii\base\Event;
use yii\db\StaleObjectException;
use yii\db\Transaction;
use yii\web\User as WebUser;

final class ApplicantRecordNumberTest extends Unit
{
    private ?Transaction $transaction = null;
    private mixed $previousUser;
    private string $period;

    protected function _before(): void
    {
        if (env('RUN_ENROLMENT_MODEL_TEST') !== '1') {
            $this->markTestSkipped('Requires a dedicated synthetic model database.');
        }
        $db = Yii::$app->db;
        $this->assertSame(env('TEST_DB_DSN'), $db->dsn);
        $this->assertNotSame(env('DB_DSN'), $db->dsn);
        $this->assertDoesNotMatchRegularExpression('/dbname=enrolment_models_test(?:;|$)/i', env('DB_DSN'));
        $this->assertSame('enrolment_models_test', $db->createCommand('SELECT DATABASE()')->queryScalar());
        $this->assertFalse(Applicant::find()->withDeleted()->exists());
        $this->assertFalse(Counter::find()->withDeleted()->exists());
        $this->period = 'MBA' . (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->format('y');
        $this->previousUser = Yii::$app->getComponents()['user'] ?? null;
        Yii::$app->set('user', [
            'class' => WebUser::class,
            'identityClass' => User::class,
            'enableSession' => false,
        ]);
        $this->transaction = $db->beginTransaction();
        $actor = User::findByUsername('webmaster');
        $this->assertInstanceOf(User::class, $actor);
        Yii::$app->user->setIdentity($actor);
    }

    protected function _after(): void
    {
        if ($this->transaction !== null) {
            $this->transaction->rollBack();
            Yii::$app->set('user', $this->previousUser);
        }
    }

    public function testJakartaYearBoundaryAndCapacity(): void
    {
        $before = new DateTimeImmutable('2026-12-31T16:59:59Z');
        $after = $before->modify('+1 second');
        $this->assertSame('MBA2600001', Counter::getSerialNumber('MBA', $before));
        $this->assertSame('MBA2700001', Counter::getSerialNumber('MBA', $after));
        $counter = Counter::findOne('MBA26');
        $counter->counter = 99999;
        $this->assertTrue($counter->save());
        $this->assertSame('MBA26100000', Counter::getSerialNumber('MBA', $before));
        $counter->refresh();
        $counter->counter = 2147483646;
        $this->assertTrue($counter->save());
        $this->assertSame('MBA262147483647', Counter::getSerialNumber('MBA', $before));
        try {
            Counter::getSerialNumber('MBA', $before);
            $this->fail('Overflow must stop allocation.');
        } catch (DomainException) {
            $this->assertSame(2147483647, (int) Counter::findOne('MBA26')->counter);
        }
    }

    public function testAutomaticNumbersPreserveAuditLockAndExistingValues(): void
    {
        $first = new Applicant();
        $first->setAttributes(['record_number' => 'FORGED']);
        $this->assertNull($first->record_number);
        $this->assertTrue($first->save());
        $this->assertSame($this->period . '00001', Applicant::findOne($first->id)->record_number);
        $stale = Counter::findOne($this->period);
        $this->assertSame(0, (int) $stale->verlock);
        $this->assertNotEmpty($stale->uuid);
        $this->assertNotNull($stale->created_at);
        $this->assertSame(Yii::$app->user->id, $stale->created_by);
        $first->title = 'Edited';
        $first->record_number = '';
        $this->assertTrue($first->save());
        $this->assertSame($this->period . '00001', Applicant::findOne($first->id)->record_number);
        $reserved = new Applicant(['record_number' => $this->period . '00002']);
        $this->assertTrue($reserved->save());
        $this->assertTrue($reserved->softDelete());
        $second = new Applicant();
        $this->assertTrue($second->save());
        $this->assertSame($this->period . '00003', Applicant::findOne($second->id)->record_number);
        $row = Counter::findOne($this->period);
        $this->assertSame(1, (int) $row->verlock);
        $this->assertSame($stale->uuid, $row->uuid);
        $this->assertNotNull($row->updated_at);
        $this->assertSame(Yii::$app->user->id, $row->updated_by);
        $stale->counter = 10;
        try {
            $stale->save();
            $this->fail('A stale counter must not overwrite a newer allocation.');
        } catch (StaleObjectException) {
            $this->assertSame(3, (int) Counter::findOne($this->period)->counter);
        }
    }

    public function testRestrictedWritesAndStaleApplicantRollback(): void
    {
        $draft = new Applicant(['title' => 'Legacy']);
        $this->assertTrue($draft->save(true, ['title']));
        $draft->refresh();
        $stale = Applicant::findOne($draft->id);
        $draft->title = 'Edited';
        $this->assertSame(1, $draft->update(true, ['title']));
        $this->assertNull(Applicant::findOne($draft->id)->record_number);
        $this->assertFalse(Counter::find()->exists());
        try {
            $stale->save();
            $this->fail('A stale submission must fail.');
        } catch (StaleObjectException) {
            $this->assertNull($stale->record_number);
            $this->assertNull($stale->updated_at);
            $this->assertSame(0, (int) $stale->verlock);
            $this->assertFalse(Counter::find()->exists());
        }
        $this->assertSame(1, $draft->update(true, ['record_number']));
        $this->assertSame($this->period . '00001', Applicant::findOne($draft->id)->record_number);
        $legacy = new Applicant(['title' => 'Another draft']);
        $this->assertTrue($legacy->save(true, ['title']));
        $legacy->scenario = Applicant::SCENARIO_ADMIN_EDIT;
        $this->assertTrue($legacy->save());
        $this->assertSame($this->period . '00002', Applicant::findOne($legacy->id)->record_number);
    }

    public function testValidationAndRejectedWritesDoNotConsumeNumbers(): void
    {
        $draft = new Applicant(['gender_status' => -1]);
        $this->assertFalse($draft->save());
        $this->assertFalse(Counter::find()->exists());
        $draft->gender_status = Applicant::GENDER_STATUS_MALE;
        $reject = static function ($event): void {
            $event->isValid = false;
        };
        Event::on(Counter::class, Counter::EVENT_BEFORE_INSERT, $reject);
        try {
            $draft->save();
            $this->fail('A failed counter write must abort the insert.');
        } catch (DomainException) {
            $this->assertNull($draft->record_number);
        } finally {
            Event::off(Counter::class, Counter::EVENT_BEFORE_INSERT, $reject);
        }
        $draft->on(Applicant::EVENT_BEFORE_INSERT, $reject);
        $this->assertFalse($draft->save());
        $this->assertNull($draft->record_number);
        $this->assertNull($draft->uuid);
        $this->assertTrue($draft->isNewRecord);
        $this->assertFalse(Applicant::find()->exists());
        $this->assertFalse(Counter::find()->exists());
        $draft->off(Applicant::EVENT_BEFORE_INSERT, $reject);
        $this->assertTrue($draft->save());
        $this->assertSame($this->period . '00001', $draft->record_number);

        $failed = new Applicant();
        $failed->on(Applicant::EVENT_AFTER_INSERT, static function (): void {
            throw new DomainException('Synthetic failure after insert.');
        });
        try {
            $failed->save();
            $this->fail('The insert must roll back.');
        } catch (DomainException $exception) {
            $this->assertSame('Synthetic failure after insert.', $exception->getMessage());
            $this->assertTrue($failed->isNewRecord);
            $this->assertNull($failed->id);
            $this->assertNull($failed->uuid);
            $this->assertNull($failed->record_number);
            $this->assertSame(1, (int) Applicant::find()->count());
            $this->assertSame(1, (int) Counter::findOne($this->period)->counter);
            $this->assertSame(0, (int) Counter::findOne($this->period)->verlock);
        }
    }

    public function testInvalidOrDeletedSequenceCannotRestart(): void
    {
        $row = new Counter(['id' => $this->period]);
        foreach ([null, -1, 0, 7] as $value) {
            $row->counter = $value;
            $this->assertTrue($row->save());
            if ($value === 7) {
                $this->assertTrue($row->softDelete());
            }
            try {
                (new Applicant())->save();
                $this->fail('An unavailable counter must prevent registration.');
            } catch (DomainException) {
                $this->assertSame($value, Counter::find()->withDeleted()->byId($this->period)->one()->counter);
                $this->assertFalse(Applicant::find()->exists());
            }
        }
    }

    public function testConcurrentFirstAndSubsequentAllocations(): void
    {
        $this->transaction->rollBack();
        $title = 'Concurrent ' . bin2hex(random_bytes(8));
        try {
            foreach ([1, 3] as $next) {
                $this->allocatePair($title, $next);
            }
            $this->assertSame(4, (int) Counter::findOne($this->period)->counter);
            $this->assertSame(3, (int) Counter::findOne($this->period)->verlock);
        } finally {
            Applicant::deleteAll(['title' => $title]);
            Counter::deleteAll(['id' => $this->period]);
        }
    }

    private function allocatePair(string $title, int $next): void
    {
        $worker = <<<'WORKER'
            $_SERVER['SCRIPT_FILENAME'] = getcwd() . '/tests/common/_bootstrap.php';
            $_SERVER['SCRIPT_NAME'] = '/tests/common/_bootstrap.php';
            require 'tests/common/_bootstrap.php';
            $db = Yii::$app->db;
            if (env('RUN_ENROLMENT_MODEL_TEST') !== '1' || $db->dsn === env('DB_DSN')
                || hash('sha256', $db->dsn) !== $argv[1]
                || $db->createCommand('SELECT DATABASE()')->queryScalar() !== 'enrolment_models_test') {
                exit(2);
            }
            Yii::$app->set('user', [
                'class' => yii\web\User::class,
                'identityClass' => common\models\User::class,
                'enableSession' => false,
            ]);
            $transaction = $db->beginTransaction();
            common\models\Counter::find()->count();
            $draft = new common\models\Applicant(['title' => $argv[2]]);
            echo "ready\n";
            if (!$draft->save()) {
                exit(3);
            }
            $transaction->commit();
            echo $draft->record_number;
            WORKER;

        $process = null;
        $pipes = [];
        // Start the competitor before the first INSERT or UPDATE reaches MySQL.
        $start = function () use (&$process, &$pipes, $worker, $title): void {
            $process = proc_open([
                PHP_BINARY, '-d', 'variables_order=EGPCS', '-r', $worker, hash('sha256', Yii::$app->db->dsn), $title,
            ], [1 => ['pipe', 'w']], $pipes, YII_APP_BASE_PATH);
            $this->assertIsResource($process);
            stream_set_timeout($pipes[1], 10);
            $this->assertSame("ready\n", fgets($pipes[1]));
            $read = [$pipes[1]];
            $write = $except = null;
            $this->assertSame(0, stream_select($read, $write, $except, 0, 200000));
        };
        $event = $next === 1 ? Counter::EVENT_BEFORE_INSERT : Counter::EVENT_BEFORE_UPDATE;
        Event::on(Counter::class, $event, $start);
        try {
            $first = new Applicant(['title' => $title]);
            $this->assertTrue($first->save());
            $this->assertSame($this->period . sprintf('%05d', $next), $first->record_number);
            $number = stream_get_contents($pipes[1]);
            $this->assertSame($this->period . sprintf('%05d', $next + 1), $number);
            $this->assertTrue(Applicant::find()->where(['record_number' => $number, 'title' => $title])->exists());
        } finally {
            Event::off(Counter::class, $event, $start);
            if (is_resource($process)) {
                fclose($pipes[1]);
                proc_close($process);
            }
        }
    }
}
