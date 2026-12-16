<?php

namespace tests\backend\functional;

use common\models\Event;
use PHPUnit\Framework\Assert;
use tests\backend\_pages\LoginPage;
use tests\backend\FunctionalTester;
use yii\helpers\Url;

final class EnrolmentEventScheduleCest
{
    public function administratorCanCreateActivateAndCloseAnEvent(FunctionalTester $I): void
    {
        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $title = 'Synthetic admin event ' . bin2hex(random_bytes(4));
        try {
            $I->amOnRoute('event/create');
            $I->submitForm('#event-schedule-form', [
                'EventScheduleForm[title]' => $title,
                'EventScheduleForm[date_start]' => '2026-12-15',
                'EventScheduleForm[date_end]' => '2026-12-17',
                'EventScheduleForm[is_open_registration]' => (string) Event::IS_OPEN_REGISTRATION_ENABLED,
            ]);
            $I->seeResponseCodeIs(200);
            $event = Event::findOne(['title' => $title]);
            Assert::assertInstanceOf(Event::class, $event);
            Assert::assertSame('2026-12-14 17:00:00', $event->date_start);
            Assert::assertSame('2026-12-17 16:59:59', $event->date_end);

            $I->sendAjaxPostRequest(Url::to(['/event/activate', 'id' => $event->id]), ['expectedVersion' => 0]);
            $event->refresh();
            Assert::assertSame(Event::IS_ACTIVE_ENABLED, (int) $event->is_active);
            $I->amOnRoute('event/update', ['id' => $event->id]);
            $I->seeInField('EventScheduleForm[date_start]', '2026-12-15');
            $I->submitForm('#event-schedule-form', [
                'EventScheduleForm[is_open_registration]' => (string) Event::IS_OPEN_REGISTRATION_DISABLED,
            ]);
            $event->refresh();
            Assert::assertSame(Event::IS_OPEN_REGISTRATION_DISABLED, (int) $event->is_open_registration);
            Assert::assertSame('2026-12-14 17:00:00', $event->date_start);

            $I->sendAjaxPostRequest(Url::to(['/event/deactivate', 'id' => $event->id]), ['expectedVersion' => 0]);
            $I->seeResponseCodeIs(409);
            $I->sendAjaxPostRequest(Url::to(['/event/deactivate', 'id' => $event->id]), ['expectedVersion' => $event->verlock]);
            $event->refresh();
            Assert::assertSame(Event::IS_ACTIVE_DISABLED, (int) $event->is_active);
        } finally {
            Event::deleteAll(['title' => $title]);
        }
    }
}
