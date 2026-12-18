<?php

namespace tests\backend\functional;

use common\models\Applicant;
use common\models\Event;
use PHPUnit\Framework\Assert;
use tests\backend\_pages\LoginPage;
use tests\backend\FunctionalTester;

final class EnrolmentDashboardCest
{
    public function backendHomeDefaultsToTheActiveEventAndLinksToFilteredApplicants(FunctionalTester $I): void
    {
        $event = new Event(['title' => 'Active event fixture', 'date_start' => '2026-06-13', 'date_end' => '2026-06-14']);
        $other = new Event(['title' => 'Previous event fixture', 'date_start' => '2026-06-01', 'date_end' => '2026-06-03']);
        $deleted = new Event(['title' => 'Hidden event fixture']);
        foreach ([$event, $other, $deleted] as $fixture) {
            Assert::assertTrue($fixture->save(), json_encode($fixture->errors));
        }
        Event::updateAll(['is_active' => Event::IS_ACTIVE_ENABLED], ['id' => $event->id]);
        Assert::assertTrue($deleted->softDelete());

        $pending = $this->applicant(
            'Pending active applicant',
            $event->id,
            '2026-06-12 17:00:00',
            '2026-06-14 16:59:59',
        );
        $this->applicant('Approved active applicant', $event->id, '2026-06-13 17:00:00', null, true);
        $this->applicant('Previous event applicant', $other->id, '2026-05-31 17:00:00');
        $removed = $this->applicant('Deleted active applicant', $event->id, '2026-06-12 18:00:00');
        Assert::assertTrue($removed->softDelete());
        $this->applicant('Unassigned draft', null, '2026-06-12 18:00:00');

        $I->amOnPage('/');
        $I->seeCurrentUrlMatches('~sign-in/login~');
        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->see('Dashboard', 'h1');
        $I->seeOptionIsSelected('event_id', 'Active event fixture');
        $I->dontSee('Hidden event fixture');
        $I->see('2', '[data-metric="received"] h3');
        $I->see('1', '[data-metric="finalized"] h3');
        $I->see('1', '[data-metric="pending"] h3');
        $I->see('1', '[data-metric="approved"] h3');
        $I->seeElement('#applicant-activity-chart');
        $I->see('1', 'tr[data-day="2026-06-13"] td:nth-of-type(1)');
        $I->see('1', 'tr[data-day="2026-06-14"] td:nth-of-type(2)');

        $I->click('[data-metric="pending"] a');
        $I->seeResponseCodeIs(200);
        $I->see($pending->title, 'tbody');
        $I->dontSee('Approved active applicant', 'tbody');
        $I->dontSee('Previous event applicant', 'tbody');

        $I->amOnRoute('dashboard/index', ['event_id' => $other->id]);
        $I->seeOptionIsSelected('event_id', 'Previous event fixture');
        $I->see('1', '[data-metric="received"] h3');
        $I->see('0', '[data-metric="finalized"] h3');
        $I->amOnRoute('dashboard/index', ['event_id' => '']);
        $I->see('4', '[data-metric="received"] h3');
        $I->amOnRoute('dashboard/index', ['event_id' => $deleted->id]);
        $I->seeResponseCodeIs(404);
        $I->amOnRoute('dashboard/index', ['event_id' => ['unexpected']]);
        $I->seeResponseCodeIs(400);
    }

    public function managerCanSeeTheEmptyDashboardWithoutApplicantLinks(FunctionalTester $I): void
    {
        LoginPage::openBy($I)->login('manager', 'manager');
        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->see('Dashboard', 'h1');
        $I->see('No events have been configured.');
        $I->see('0', '[data-metric="received"] h3');
        $I->dontSeeElement('[data-metric] a');
        $I->dontSeeElement('.nav-sidebar a[href$="/applicant/index"]');
        $I->seeElement('.nav-sidebar a[href$="/timeline-event/index"]');
    }

    private function applicant(
        string $title,
        ?int $eventId,
        string $createdAt,
        ?string $dateFinal = null,
        bool $approved = false,
    ): Applicant {
        $applicant = new Applicant(['title' => $title, 'event_id' => $eventId]);
        if ($dateFinal !== null) {
            $applicant->final_status = Applicant::FINAL_STATUS_YES;
            $applicant->date_final = $dateFinal;
        }
        if ($approved) {
            $applicant->approval_status = Applicant::APPROVAL_STATUS_APPROVE;
        }
        Assert::assertTrue($applicant->save(), json_encode($applicant->errors));
        Applicant::updateAll(['created_at' => $createdAt], ['id' => $applicant->id]);
        return $applicant;
    }
}
