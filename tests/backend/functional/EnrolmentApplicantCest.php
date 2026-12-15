<?php

namespace tests\backend\functional;

use common\base\BaseActiveRecord;
use common\models\Applicant;
use common\models\ApplicantAlmamater;
use common\models\ApplicantDocument;
use common\models\ApplicantFamily;
use common\models\ApplicantGrade;
use common\models\Course;
use common\models\Document;
use common\models\EducationalStage;
use common\models\Event;
use common\models\Semester;
use PHPUnit\Framework\Assert;
use tests\backend\_pages\LoginPage;
use tests\backend\FunctionalTester;
use yii\helpers\Url;

final class EnrolmentApplicantCest
{
    public function administratorCanFilterApplicantsAndReadTheirDetails(FunctionalTester $I): void
    {
        $event = new Event(['title' => 'Synthetic enrolment event']);
        $otherEvent = new Event(['title' => 'Other synthetic event']);
        $stage = new EducationalStage(['title' => 'Synthetic school stage']);
        $document = new Document(['title' => 'Synthetic certificate']);
        $course = new Course(['title' => 'Synthetic mathematics']);
        $semester = new Semester(['title' => 'Synthetic first semester']);
        $this->save($event, $otherEvent, $stage, $document, $course, $semester);

        $applicant = new Applicant([
            'title' => 'Applicant fixture Alpha',
            'event_id' => $event->id,
            'record_number' => 'FIXTURE-001',
        ]);
        $applicant->final_status = Applicant::FINAL_STATUS_YES;
        $applicant->approval_status = Applicant::APPROVAL_STATUS_APPROVE;
        $other = new Applicant(['title' => 'Applicant fixture Beta', 'event_id' => $otherEvent->id]);
        $draft = new Applicant(['title' => 'Applicant draft', 'event_id' => $event->id]);
        $deleted = new Applicant(['title' => 'Hidden applicant fixture', 'event_id' => $event->id]);
        $this->save($applicant, $other, $draft, $deleted);
        Assert::assertTrue($deleted->softDelete());

        $deletedFamily = new ApplicantFamily(['title' => 'Hidden family fixture', 'applicant_id' => $applicant->id]);
        $this->save(
            new ApplicantAlmamater([
                'title' => 'Synthetic primary school',
                'applicant_id' => $applicant->id,
                'educational_stage_id' => $stage->id,
            ]),
            new ApplicantFamily(['title' => 'Synthetic guardian', 'applicant_id' => $applicant->id, 'family_type' => 3]),
            new ApplicantDocument([
                'applicant_id' => $applicant->id,
                'document_id' => $document->id,
                'file_name' => 'private-fixture-path.pdf',
            ]),
            new ApplicantGrade([
                'applicant_id' => $applicant->id,
                'course_id' => $course->id,
                'semester_id' => $semester->id,
                'grade' => 88.5,
            ]),
            $deletedFamily,
        );
        Assert::assertTrue($deletedFamily->softDelete());

        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $I->seeElement('a.nav-link[href$="/applicant/index"]');
        $I->click('a.nav-link[href$="/applicant/index"]');
        $I->seeResponseCodeIs(200);
        $I->seeElement('details summary');
        $I->dontSeeElement('details[open]');
        $I->see('Applicant fixture Alpha', 'tbody');
        $I->see('Applicant fixture Beta', 'tbody');
        $I->dontSee('Hidden applicant fixture', 'tbody');

        foreach ([
            ['event_id' => $event->id, 'final_status' => Applicant::FINAL_STATUS_YES,
                'approval_status' => Applicant::APPROVAL_STATUS_APPROVE],
            ['record_number' => 'TURE-001'],
            ['title' => 'fixture Alpha'],
        ] as $filter) {
            $I->amOnRoute('applicant/index', ['ApplicantSearch' => $filter]);
            $I->seeResponseCodeIs(200);
            $I->seeElement('details[open]');
            $I->see('Applicant fixture Alpha', 'tbody');
            $I->dontSee('Applicant fixture Beta', 'tbody');
            $I->dontSee('Applicant draft', 'tbody');
        }
        $I->amOnRoute('applicant/index', ['ApplicantSearch' => ['record_number' => 'NO-MATCH']]);
        $I->seeResponseCodeIs(200);
        $I->see('No applicants found.');

        $I->amOnRoute('applicant/view', ['id' => $applicant->id]);
        $I->seeResponseCodeIs(200);
        foreach (['FIXTURE-001', 'Finalized', 'Approved', 'Synthetic primary school', 'Synthetic school stage',
            'Synthetic guardian', 'Synthetic certificate', 'Synthetic mathematics', 'Synthetic first semester',
            '88.50'] as $text) {
            $I->see($text);
        }
        $I->dontSee('Hidden family fixture');
        $I->dontSee('private-fixture-path.pdf');

        $I->amOnRoute('applicant/view', ['id' => $deleted->id]);
        $I->seeResponseCodeIs(404);
        $I->sendAjaxPostRequest(Url::to(['/applicant/view', 'id' => $applicant->id]), []);
        $I->seeResponseCodeIs(405);
    }

    public function guestsAndManagersCannotReadApplicantData(FunctionalTester $I): void
    {
        $I->amOnRoute('applicant/index');
        $I->seeCurrentUrlMatches('~sign-in/login~');
        LoginPage::openBy($I)->login('manager', 'manager');
        $I->dontSeeElement('a.nav-link[href$="/applicant/index"]');
        $I->amOnRoute('applicant/index');
        $I->seeResponseCodeIs(403);
        $I->amOnRoute('applicant/view', ['id' => 1]);
        $I->seeResponseCodeIs(403);
    }

    private function save(BaseActiveRecord ...$models): void
    {
        foreach ($models as $model) {
            Assert::assertTrue($model->save(), json_encode($model->errors));
        }
    }
}
