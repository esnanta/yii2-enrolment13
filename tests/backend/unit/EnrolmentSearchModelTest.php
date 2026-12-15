<?php

namespace tests\backend\unit;

use backend\models\search\ApplicantSearch;
use backend\models\search\DateRange;
use backend\models\search\EducationalStageSearch;
use backend\models\search\EventSearch;
use Codeception\Test\Unit;
use common\models\Applicant;
use common\models\EducationalStage;
use common\models\Event;
use common\models\User;
use Yii;
use yii\base\Model;
use yii\db\Transaction;

class EnrolmentSearchModelTest extends Unit
{
    private ?Transaction $fixtureTransaction = null;

    protected function _before(): void
    {
        if (env('RUN_ENROLMENT_SEARCH_TEST') !== '1') {
            $this->markTestSkipped('Use a dedicated enrolment_search_test database.');
        }

        $db = Yii::$app->db;
        $this->assertSame(env('TEST_DB_DSN'), $db->dsn);
        $this->assertNotSame(env('DB_DSN'), $db->dsn);
        $this->assertSame('enrolment_search_test', $db->createCommand('SELECT DATABASE()')->queryScalar());
        $this->fixtureTransaction = $db->beginTransaction();
    }

    protected function _after(): void
    {
        $this->fixtureTransaction?->rollBack();
    }

    public function testEventFiltersSeparateContentFromLocationAndIncludeFinalJakartaSecond(): void
    {
        $event = [
            'location' => 'Main campus',
            'content' => 'Evening registration',
            'date_start' => '2026-07-14 17:00:00',
            'date_end' => '2026-07-15 16:59:59',
            'is_open_registration' => Event::IS_OPEN_REGISTRATION_ENABLED,
        ];
        $first = $this->insert(Event::tableName(), ['title' => 'First'] + $event);
        $last = $this->insert(Event::tableName(), [
            'title' => 'Last second', 'date_start' => '2026-07-15 16:59:59',
        ] + $event);
        $this->insert(Event::tableName(), ['title' => 'Following day', 'date_end' => '2026-07-15 17:00:00'] + $event);
        $this->insert(Event::tableName(), ['title' => 'Wrong content', 'content' => 'Main campus'] + $event);
        $this->insert(Event::tableName(), ['title' => 'Deleted event', 'is_deleted' => 1] + $event);
        $this->insert(Event::tableName(), [
            'title' => 'Closed event', 'is_open_registration' => Event::IS_OPEN_REGISTRATION_DISABLED,
        ] + $event);

        $provider = (new EventSearch())->search(['EventSearch' => [
            'location' => 'campus',
            'content' => 'Evening',
            'date_start_range' => '15-07-2026 - 15-07-2026',
            'date_end_range' => '15-07-2026 - 15-07-2026',
            'is_open_registration' => '2',
        ]]);
        $provider->getSort()->params = ['sort' => 'date_start'];
        $this->assertSame([$first, $last], array_map('intval', $provider->getKeys()));
        $this->assertSame(2, $provider->getTotalCount());

        foreach (['30-02-2026 - 02-03-2026', '16-07-2026 - 15-07-2026', ['15-07-2026'], []] as $invalid) {
            $search = new EventSearch();
            $provider = $search->search(['EventSearch' => ['date_start_range' => $invalid]]);
            $this->assertTrue($search->hasErrors('date_start_range'));
            $this->assertSame(0, $provider->getTotalCount());
        }
    }

    public function testApplicantScopeAndAccountEmailFilterKeepRowsQualified(): void
    {
        $owner = User::findByUsername('user');
        $this->assertInstanceOf(User::class, $owner);
        $current = $this->insert(Event::tableName(), ['title' => 'Selected event']);
        $previous = $this->insert(Event::tableName(), ['title' => 'Earlier event']);
        $eligible = [
            'title' => 'Synthetic person',
            'record_number' => 'MBA260001',
            'user_id' => $owner->id,
            'event_id' => $current,
            'email' => 'form@example.test',
            'final_status' => Applicant::FINAL_STATUS_YES,
            'approval_status' => Applicant::APPROVAL_STATUS_APPROVE,
            'date_approval' => '2026-07-14 17:00:00',
            'number_of_sibling' => 0,
        ];
        $target = $this->insert(Applicant::tableName(), $eligible);
        $this->insert(Applicant::tableName(), ['event_id' => $previous] + $eligible);
        $this->insert(Applicant::tableName(), ['is_deleted' => 1] + $eligible);
        $this->insert(Applicant::tableName(), ['user_id' => null] + $eligible);
        $this->insert(Applicant::tableName(), ['number_of_sibling' => 10] + $eligible);
        $this->insert(Applicant::tableName(), ['approval_status' => Applicant::APPROVAL_STATUS_REJECT] + $eligible);

        $noFilters = (new ApplicantSearch())->search([], $current);
        $this->assertSame(4, $noFilters->getTotalCount());
        $this->assertNotEmpty($noFilters->getModels());

        $filters = ['ApplicantSearch' => [
            'email' => 'form@',
            'user_email' => $owner->email,
            'approval_status' => (string) Applicant::APPROVAL_STATUS_APPROVE,
            'date_approval' => '2026-07-15',
            'number_of_sibling' => '0',
            'verlock' => 99,
        ]];
        $search = new ApplicantSearch();
        $provider = $search->search($filters, $current);
        $provider->getSort()->params = ['sort' => '-email'];
        $this->assertSame([$target], array_map('intval', $provider->getKeys()));
        $this->assertSame($eligible['email'], $provider->models[0]->email);
        $this->assertSame(1, $provider->getTotalCount());
        $this->assertNotContains('verlock', $search->safeAttributes());

        $filters['ApplicantSearch']['event_id'] = $previous;
        $this->assertSame(0, (new ApplicantSearch())->search($filters, $current)->getTotalCount());
        foreach (['user_email' => [], 'date_approval' => '2026-02-30', 'approval_status' => 'invalid'] as $field => $value) {
            $invalid = new ApplicantSearch();
            $provider = $invalid->search(['ApplicantSearch' => [$field => $value]], $current);
            $this->assertTrue($invalid->hasErrors($field));
            $this->assertSame(0, $provider->getTotalCount());
        }
    }

    public function testEducationalStageRetainsItsExistingCrudFiltersAndSort(): void
    {
        $first = $this->insert(EducationalStage::tableName(), ['title' => 'Synthetic SD', 'sequence' => 5]);
        $last = $this->insert(EducationalStage::tableName(), ['title' => 'Synthetic SMP', 'sequence' => 2]);
        $this->insert(EducationalStage::tableName(), ['title' => 'Synthetic deleted', 'sequence' => 1, 'is_deleted' => 1]);

        $search = new EducationalStageSearch();
        $provider = $search->search(['EducationalStageSearch' => ['title' => 'Synthetic', 'verlock' => 99]]);
        $provider->getSort()->params = ['sort' => 'sequence'];
        $this->assertSame([$last, $first], array_map('intval', $provider->getKeys()));
        $this->assertNotContains('verlock', $search->safeAttributes());
        $this->assertSame(0, (new EducationalStageSearch())->search([
            'EducationalStageSearch' => ['sequence' => 'invalid'],
        ])->getTotalCount());
    }

    public function testGeneratedDateRangeRulesAndBounds(): void
    {
        $search = new class extends Model {
            public mixed $date_approval_from = null;
            public mixed $date_approval_to = null;

            public function rules(): array
            {
                return DateRange::rules('date_approval');
            }
        };

        $ids = [];
        foreach (['2026-07-14 16:59:59', '2026-07-14 17:00:00', '2026-07-15 16:59:59', '2026-07-15 17:00:00'] as $date) {
            $ids[] = $this->insert(Applicant::tableName(), ['title' => 'Date range fixture', 'date_approval' => $date]);
        }
        $search->date_approval_from = '2026-07-15';
        $search->date_approval_to = '2026-07-15';
        $this->assertTrue($search->validate());
        $query = Applicant::find()->andWhere(['id' => $ids])->select('id')->orderBy('id');
        $bounded = clone $query;
        DateRange::apply($bounded, 'date_approval', $search->date_approval_from, $search->date_approval_to, true);
        $this->assertSame([$ids[1], $ids[2]], array_map('intval', $bounded->column()));
        $openStart = clone $query;
        DateRange::apply($openStart, 'date_approval', null, $search->date_approval_to, true);
        $this->assertSame(array_slice($ids, 0, 3), array_map('intval', $openStart->column()));

        $search->date_approval_to = '2026-07-14';
        $this->assertFalse($search->validate());
        $search->date_approval_to = '2026-02-30';
        $this->assertFalse($search->validate());
    }

    private function insert(string $table, array $values): int
    {
        $db = Yii::$app->db;
        $db->createCommand()->insert($table, $values + [
            'uuid' => sprintf('00000000-0000-4000-8000-%012x', random_int(0, 0xffffffffffff)),
        ])->execute();
        return (int) $db->getLastInsertID();
    }
}
