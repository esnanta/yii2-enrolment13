<?php

namespace tests\backend\functional;

use common\models\Applicant;
use common\models\Event;
use common\models\User;
use PHPUnit\Framework\Assert;
use tests\backend\_pages\LoginPage;
use tests\backend\FunctionalTester;
use yii\helpers\Url;

final class EnrolmentEventScheduleCest
{
    private array $eventIds = [];
    private ?int $applicantId = null;

    public function _before(FunctionalTester $I): void
    {
        $I->setCookie('_locale', 'id-ID');
    }

    public function _after(): void
    {
        if ($this->applicantId !== null) {
            Applicant::deleteAll(['id' => $this->applicantId]);
            $this->applicantId = null;
        }
        if ($this->eventIds !== []) {
            Event::deleteAll(['id' => $this->eventIds]);
            $this->eventIds = [];
        }
    }

    public function administratorCanCreateActivateAndCloseAnEvent(FunctionalTester $I): void
    {
        // Activation must commit while it holds the registration mutex.
        $db = \Yii::$app->db;
        $db->open();
        $db->getTransaction()?->rollBack();
        Assert::assertNull(Event::findCurrent());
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
            $I->seeResponseCodeIs(302);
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

    public function eventPagesUseTheSelectedLanguage(FunctionalTester $I): void
    {
        $event = new Event(['title' => 'Synthetic translation event']);
        Assert::assertTrue($event->save(), json_encode($event->errors));
        $this->eventIds[] = $event->id;

        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $I->amOnRoute('/event/index');
        $I->see('Event pendaftaran', 'h1');
        $I->seeLink('Tambah event');
        $I->see('Synthetic translation event');
        $I->amOnRoute('/event/create');
        $I->see('Nama event', 'label');
        $I->see('Tanggal mulai (WIB)', 'label');
        $I->amOnRoute('/event/view', ['id' => $event->id]);
        $I->see('Status event');
        $I->see('Tidak aktif');

        $I->setCookie('_locale', 'en-US');
        $I->amOnRoute('/event/index');
        $I->see('Registration events', 'h1');
        $I->seeLink('Add event');
        $I->see('Synthetic translation event');
        $I->amOnRoute('/event/create');
        $I->see('Event name', 'label');
        $I->see('Start date (WIB)', 'label');
        $I->amOnRoute('/event/view', ['id' => $event->id]);
        $I->see('Event status');
        $I->see('Inactive');
    }

    public function administratorCanOpenEventDetailsAndSoftDeleteOnlyAnUnusedInactiveEvent(FunctionalTester $I): void
    {
        $unused = new Event(['title' => 'Unused synthetic event', 'date_start' => '2026-12-15', 'date_end' => '2026-12-17']);
        $active = new Event(['title' => 'Active synthetic event']);
        $used = new Event(['title' => 'Synthetic event with applicant history']);
        foreach ([$unused, $active, $used] as $event) {
            Assert::assertTrue($event->save(), json_encode($event->errors));
            $this->eventIds[] = $event->id;
        }
        Event::updateAll(['is_active' => Event::IS_ACTIVE_ENABLED], ['id' => $active->id]);
        $active->refresh();
        $applicant = new Applicant(['title' => 'Synthetic historical applicant', 'event_id' => $used->id]);
        Assert::assertTrue($applicant->save());
        $this->applicantId = $applicant->id;
        Assert::assertTrue($applicant->softDelete());

        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $sidebarLink = '//ul[contains(concat(" ", normalize-space(@class), " "), " nav-sidebar ")]'
            . '/li[a/i[contains(concat(" ", normalize-space(@class), " "), " fa-tachometer-alt ")]]'
            . '/following-sibling::li[1]/a[contains(@href, "/event/index")]';
        $I->see('Event pendaftaran', $sidebarLink);
        $I->click($sidebarLink);
        $I->seeResponseCodeIs(200);
        $I->seeElement('.main-sidebar .nav-sidebar > li > a.active[href$="/event/index"]');
        $I->seeLink('Detail', Url::to(['/event/view', 'id' => $unused->id]));
        $I->amOnRoute('/event/view', ['id' => $unused->id]);
        $I->see('Unused synthetic event');
        $I->see('2026-12-15');
        $I->seeElement('#event-delete');

        foreach ([$active, $used] as $blocked) {
            $I->amOnRoute('/event/view', ['id' => $blocked->id]);
            $I->dontSeeElement('#event-delete');
            $I->sendAjaxPostRequest(Url::to(['/event/delete', 'id' => $blocked->id]), ['expectedVersion' => $blocked->verlock]);
            $I->seeResponseCodeIs(409);
            $stored = Event::findOne($blocked->id);
            Assert::assertInstanceOf(Event::class, $stored);
            Assert::assertSame($blocked->verlock, $stored->verlock);
        }

        $delete = Url::to(['/event/delete', 'id' => $unused->id]);
        $I->amOnRoute('/event/delete', ['id' => $unused->id]);
        $I->seeResponseCodeIs(405);
        $I->sendAjaxPostRequest($delete, []);
        $I->seeResponseCodeIs(400);
        $I->sendAjaxPostRequest($delete, ['expectedVersion' => 1]);
        $I->seeResponseCodeIs(409);
        Assert::assertSame(0, (int) Event::findOne($unused->id)->verlock);

        $I->amOnRoute('/event/view', ['id' => $unused->id]);
        $I->submitForm('#event-delete', []);
        $I->seeCurrentUrlMatches('~/event/index$~');
        $I->dontSee('Unused synthetic event', 'tbody');
        $I->amOnRoute('/event/view', ['id' => $unused->id]);
        $I->seeResponseCodeIs(404);
        $deleted = Event::find()->deleted()->byId($unused->id)->one();
        Assert::assertInstanceOf(Event::class, $deleted);
        Assert::assertSame(1, (int) $deleted->verlock);
        Assert::assertNotNull($deleted->deleted_at);
        Assert::assertSame((int) User::findByUsername('webmaster')->id, (int) $deleted->deleted_by);
        Assert::assertTrue(Applicant::find()->deleted()->byId($applicant->id)->exists());
    }

    public function guestAndManagerCannotManageEvents(FunctionalTester $I): void
    {
        $I->amOnRoute('/event/index');
        $I->seeCurrentUrlMatches('~sign-in/login~');
        LoginPage::openBy($I)->login('manager', 'manager');
        $I->dontSeeElement('.main-sidebar a[href$="/event/index"]');
        $I->amOnRoute('/event/index');
        $I->seeResponseCodeIs(403);
        $I->amOnRoute('/event/view', ['id' => 1]);
        $I->seeResponseCodeIs(403);
        $I->sendAjaxPostRequest(Url::to(['/event/delete', 'id' => 1]), ['expectedVersion' => 0]);
        $I->seeResponseCodeIs(403);
    }
}
