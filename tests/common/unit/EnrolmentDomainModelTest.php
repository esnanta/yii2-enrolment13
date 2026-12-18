<?php

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\migrations\project\ApplicantSchema;
use common\migrations\project\ReferenceSchema;
use common\models\Applicant;
use common\models\ApplicantAlmamater;
use common\models\EducationalStage;
use common\models\Event;
use common\models\Religion;
use common\models\User;
use DateTimeImmutable;
use DomainException;
use Yii;
use yii\base\Event as YiiEvent;
use yii\db\Connection;
use yii\db\StaleObjectException;
use yii\mutex\MysqlMutex;
use yii\web\User as WebUser;

class EnrolmentDomainModelTest extends Unit
{
    private mixed $previousUser = null;
    private bool $restoreUser = false;

    protected function _before(): void
    {
        if (env('RUN_ENROLMENT_MODEL_TEST') !== '1') {
            $this->markTestSkipped('Use a fresh, isolated enrolment_models_test database.');
        }

        $db = Yii::$app->db;
        $this->assertSame(env('TEST_DB_DSN'), $db->dsn);
        $this->assertNotSame(env('DB_DSN'), $db->dsn);
        $this->assertStringContainsString('dbname=enrolment_models_test', $db->dsn);
        $this->assertSame('enrolment_models_test', $db->createCommand('SELECT DATABASE()')->queryScalar());

        $this->previousUser = Yii::$app->getComponents()['user'] ?? null;
        Yii::$app->set('user', [
            'class' => WebUser::class,
            'identityClass' => User::class,
            'enableSession' => false,
        ]);
        $this->restoreUser = true;
    }

    protected function _after(): void
    {
        if ($this->restoreUser) {
            Yii::$app->set('user', $this->previousUser);
        }
    }

    public function testAllProjectTablesHaveAnIntegerLockWithDefaultZero(): void
    {
        $tables = array_keys(ReferenceSchema::BUSINESS + ApplicantSchema::BUSINESS);
        $this->assertCount(19, $tables);
        foreach ($tables as $table) {
            $column = Yii::$app->db->schema->getTableSchema(ReferenceSchema::table($table))->getColumn('verlock');
            $this->assertNotNull($column, $table);
            $this->assertSame('bigint', $column->type, $table);
            $this->assertFalse($column->allowNull, $table);
            $this->assertSame('0', (string) $column->defaultValue, $table);
        }
    }

    public function testEventDateInputAndRegistrationBoundaries(): void
    {
        $event = new Event([
            'date_start' => '2026-07-15',
            'date_end' => '2026-07-15',
            'days_for_comingsoon' => 30,
            'is_open_registration' => Event::IS_OPEN_REGISTRATION_ENABLED,
        ]);

        $this->assertTrue($event->validate(), json_encode($event->errors));
        $this->assertSame('2026-07-14 17:00:00', $event->date_start);
        $this->assertSame('2026-07-15 16:59:59', $event->date_end);
        $this->assertFalse($event->isRegistrationOpen(new DateTimeImmutable('2026-07-15T00:00:00+07:00')));

        $event->is_active = Event::IS_ACTIVE_ENABLED;
        $this->assertFalse($event->isRegistrationOpen(new DateTimeImmutable('2026-07-14T23:59:59+07:00')));
        $this->assertTrue($event->isRegistrationOpen(new DateTimeImmutable('2026-07-15T00:00:00+07:00')));
        $this->assertTrue($event->isRegistrationOpen(new DateTimeImmutable('2026-07-15T23:59:59+07:00')));
        $this->assertFalse($event->isRegistrationOpen(new DateTimeImmutable('2026-07-16T00:00:00+07:00')));

        $event->date_end = '2026-07-14';
        $event->days_for_comingsoon = 31;
        $this->assertFalse($event->validate());
        $this->assertArrayHasKey('date_end', $event->errors);
        $this->assertArrayHasKey('days_for_comingsoon', $event->errors);
        $event->date_end = '2026-02-30';
        $this->assertFalse($event->validate(['date_end']));
        $event->is_active = Event::IS_ACTIVE_DISABLED;
        $event->days_for_comingsoon = 30;
        $event->date_start = '2026-07-15';
        $event->date_end = '2026-07-15';
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $this->assertTrue($event->save());
            $event->date_start = '2026-07-16';
            $this->assertFalse($event->save(true, ['date_start']));
            $this->assertArrayHasKey('date_start', $event->errors);
            $this->assertSame('2026-07-14 17:00:00', Event::findOne($event->id)->date_start);
            $this->assertSame(0, (int) $event->verlock);
        } finally {
            $transaction->rollBack();
        }
    }

    public function testActivationSwitchesEventAndRollsBackWhenTargetSaveFails(): void
    {
        $this->assertFalse(Event::find()->withDeleted()->exists(), 'Use an empty synthetic event table.');
        $first = new Event(['title' => 'Batch 20 first event']);
        $second = new Event([
            'title' => 'Batch 20 second event',
            'date_start' => '2026-07-15',
            'date_end' => '2026-07-15',
            'is_open_registration' => Event::IS_OPEN_REGISTRATION_ENABLED,
        ]);

        try {
            $this->assertTrue($first->save());
            $this->assertTrue($second->save());
            $this->assertSame(0, (int) $first->view_counter);
            $first->is_active = Event::IS_ACTIVE_ENABLED;
            $this->assertFalse($first->save());
            $first->refresh();
            $this->assertTrue($first->activate(0));
            $this->assertFalse($first->softDelete());
            $this->assertActivationWaitsForOtherConnection($first, $second);

            $rejectTarget = static function ($event) use ($second): void {
                if ($event->sender->id === $second->id) {
                    $event->isValid = false;
                }
            };
            YiiEvent::on(Event::class, Event::EVENT_BEFORE_UPDATE, $rejectTarget);
            try {
                $second->activate(0);
                $this->fail('Activation must fail when the target update fails.');
            } catch (DomainException $exception) {
                $this->assertSame('Could not save the event activation status.', $exception->getMessage());
            } finally {
                YiiEvent::off(Event::class, Event::EVENT_BEFORE_UPDATE, $rejectTarget);
            }

            $this->assertSame($first->id, Event::findCurrent()?->id);
            $this->assertSame(1, (int) Event::findOne($first->id)->verlock);
            $this->assertSame(0, (int) Event::findOne($second->id)->verlock);

            $this->assertTrue($second->activate(0));
            $this->assertSame($second->id, Event::findCurrent()?->id);
            $this->assertSame(Event::IS_ACTIVE_DISABLED, (int) Event::findOne($first->id)->is_active);
            $this->assertSame(2, (int) Event::findOne($first->id)->verlock);
            try {
                $first->activate(1);
                $this->fail('The previous event instance must be stale.');
            } catch (StaleObjectException) {
                $this->assertSame($second->id, Event::findCurrent()?->id);
            }

            $owner = User::findByUsername('user');
            $this->assertInstanceOf(User::class, $owner);
            $applicant = Applicant::newForRegistration($owner, new DateTimeImmutable('2026-07-15T12:00:00+07:00'));
            $this->assertTrue($applicant->getIsNewRecord());
            $this->assertSame($second->id, $applicant->event_id);
            $this->assertSame($owner->id, $applicant->user_id);
            $this->assertSame($owner->email, $applicant->email);

            $this->assertTrue($second->deactivate(1));
            $this->assertNull(Event::findCurrent());
            $this->assertTrue($second->softDelete());
            $this->assertTrue($second->restore());
            $this->assertNull(Event::findCurrent());
            try {
                Applicant::newForRegistration($owner, new DateTimeImmutable('2026-07-15T12:00:00+07:00'));
                $this->fail('A draft cannot be initialized when there is no active event.');
            } catch (DomainException $exception) {
                $this->assertSame('Registration is closed.', $exception->getMessage());
            }
        } finally {
            foreach ([$first, $second] as $event) {
                if (!$event->getIsNewRecord()) {
                    Event::deleteAll(['id' => $event->id]);
                }
            }
        }
    }

    public function testApplicantWorkflowValidatesActorAndPreservesExpectedVersion(): void
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $actor = User::findByUsername('webmaster');
            $this->assertInstanceOf(User::class, $actor);
            Yii::$app->user->setIdentity($actor);
            $applicant = new Applicant(['title' => 'Synthetic applicant']);
            $applicant->setAttributes([
                'final_status' => Applicant::FINAL_STATUS_YES,
                'approval_status' => Applicant::APPROVAL_STATUS_APPROVE,
                'user_id' => $actor->id,
                'verlock' => 99,
                'date_birth' => '2015-11-21',
            ]);
            $this->assertSame(Applicant::FINAL_STATUS_NO, $applicant->final_status);
            $this->assertSame(Applicant::APPROVAL_STATUS_UNCONFIRM, $applicant->approval_status);
            $this->assertNull($applicant->user_id);
            $this->assertTrue($applicant->save(), json_encode($applicant->errors));
            $this->assertSame('2015-11-21 12:00:00', $applicant->date_birth);
            $this->assertSame(0, (int) $applicant->verlock);

            $stale = Applicant::findOne($applicant->id);
            $at = new DateTimeImmutable('2026-07-15T12:00:00+07:00');
            $this->assertTrue($applicant->setFinalized(true, '0', $at));
            $this->assertTrue($applicant->isFinalized());
            $this->assertSame('2026-07-15 05:00:00', $applicant->date_final);
            $this->assertFalse($applicant->setApprovalDecision(Applicant::APPROVAL_STATUS_APPROVE, 999999, 1, $at));
            $this->assertArrayHasKey('approved_by', $applicant->errors);
            $this->assertSame(Applicant::APPROVAL_STATUS_UNCONFIRM, (int) $applicant->approval_status);
            $this->assertTrue($applicant->setApprovalDecision(Applicant::APPROVAL_STATUS_APPROVE, $actor->id, 1, $at));
            try {
                $stale->setApprovalDecision(Applicant::APPROVAL_STATUS_REJECT, $actor->id, 0, $at);
                $this->fail('A stale applicant cannot overwrite an approval decision.');
            } catch (StaleObjectException) {
                $this->assertSame(Applicant::APPROVAL_STATUS_UNCONFIRM, (int) $stale->approval_status);
            }

            $persisted = Applicant::findOne($applicant->id);
            $this->assertSame(Applicant::APPROVAL_STATUS_APPROVE, (int) $persisted->approval_status);
            $this->assertSame($actor->id, $persisted->approved_by);
            $this->assertSame($actor->id, $persisted->updated_by);
            $this->assertSame('2026-07-15 05:00:00', $persisted->date_approval);
            $this->assertSame(2, (int) $persisted->verlock);
            $this->assertTrue($persisted->setFinalized(false, 2));
            $this->assertFalse($persisted->isFinalized());
            $this->assertNull($persisted->date_final);
        } finally {
            $transaction->rollBack();
        }
    }

    public function testRestrictedWritesPreservePersistedVersionAndAudit(): void
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $actor = User::findByUsername('webmaster');
            $this->assertInstanceOf(User::class, $actor);
            Yii::$app->user->setIdentity($actor);
            $record = new Religion(['title' => 'Synthetic audit record']);
            $record->setAttributes(['verlock' => 99, 'created_by' => 2, 'updated_by' => 2, 'is_deleted' => 1]);
            $this->assertTrue($record->save(true, ['title']));
            $this->assertSame($actor->id, $record->created_by);
            $this->assertNotNull($record->created_at);
            $this->assertSame(0, (int) $record->verlock);
            $this->assertFalse((bool) $record->is_deleted);

            $record->description = 'Unsaved edit';
            $this->assertSame(0, $record->update(false, ['title']));
            $fresh = Religion::findOne($record->id);
            $this->assertNull($fresh->updated_by);
            $this->assertNull($fresh->updated_at);
            $this->assertSame(0, (int) $fresh->verlock);
            $fresh->title = 'Changed by current session';
            $this->assertTrue($fresh->save(true, ['title']));
            $this->assertSame($actor->id, $fresh->updated_by);
            $record->title = 'Change from stale instance';
            try {
                $record->save(true, ['title']);
                $this->fail('A stale instance must not overwrite a newer version.');
            } catch (StaleObjectException) {
                $this->assertFalse($record->softDelete());
                $this->assertSame('Changed by current session', Religion::findOne($record->id)->title);
            }
            $this->assertTrue($fresh->softDelete());
            $this->assertSame($actor->id, $fresh->deleted_by);
            $this->assertSame(2, (int) $fresh->verlock);
            $this->assertTrue($fresh->restore());
            $this->assertNull($fresh->deleted_by);
            $this->assertSame($actor->id, $fresh->updated_by);
            $this->assertSame(3, (int) $fresh->verlock);
            $this->assertNull(Religion::findOne($record->id)->description);
        } finally {
            $transaction->rollBack();
        }
    }

    public function testPreviousSchoolUsesReferenceRelationWithArbitraryIds(): void
    {
        $this->assertFalse(EducationalStage::find()->withDeleted()->exists(), 'Use a fresh database without optional seeds.');
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $sd = new EducationalStage(['id' => 80, 'title' => 'SD Sederajat', 'sequence' => 42]);
            $smp = new EducationalStage(['id' => 91, 'title' => 'SMP Sederajat', 'sequence' => 12]);
            $this->assertTrue($sd->save());
            $this->assertTrue($smp->save());
            $applicant = new Applicant(['title' => 'Synthetic applicant']);
            $this->assertTrue($applicant->save());
            $school = new ApplicantAlmamater([
                'applicant_id' => $applicant->id, 'educational_stage_id' => $sd->id, 'title' => 'Synthetic school',
            ]);
            $this->assertTrue($school->save(), json_encode($school->errors));
            $this->assertSame($school->id, $applicant->findPreviousSchool(EducationalStage::LEVEL_SD)?->id);
            $this->assertSame($smp->id, EducationalStage::findPreviousSchoolStage(EducationalStage::LEVEL_SMP)?->id);
            $this->assertNull($applicant->findPreviousSchool(EducationalStage::LEVEL_SMP));
            $this->assertTrue($school->softDelete());
            $this->assertNull($applicant->findPreviousSchool(EducationalStage::LEVEL_SD));
            $this->assertTrue($smp->softDelete());
            $this->assertNull(EducationalStage::findPreviousSchoolStage(EducationalStage::LEVEL_SMP));

            $duplicate = new EducationalStage(['title' => 'SD Sederajat']);
            $this->assertTrue($duplicate->save());
            $this->expectException(DomainException::class);
            EducationalStage::findPreviousSchoolStage(EducationalStage::LEVEL_SD);
        } finally {
            $transaction->rollBack();
        }
    }

    private function assertActivationWaitsForOtherConnection(Event $first, Event $second): void
    {
        $db = Event::getDb();
        $other = new Connection(['dsn' => $db->dsn, 'username' => $db->username, 'password' => $db->password]);
        $mutex = new MysqlMutex(['db' => $other]);
        $lock = $db->schema->getRawTableName(Event::tableName()) . ':activation';
        $this->assertTrue($mutex->acquire($lock));
        try {
            $second->activate(0);
            $this->fail('Activation must stop when another database connection holds the lock.');
        } catch (DomainException $exception) {
            $this->assertSame('The current event is being changed. Try again.', $exception->getMessage());
            $this->assertSame($first->id, Event::findCurrent()?->id);
            $this->assertSame(0, (int) Event::findOne($second->id)->verlock);
        } finally {
            $mutex->release($lock);
            $other->close();
        }
    }
}
