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
use common\models\Religion;
use common\models\Semester;
use PHPUnit\Framework\Assert;
use tests\backend\_pages\LoginPage;
use tests\backend\FunctionalTester;
use Yii;
use yii\helpers\FileHelper;
use yii\helpers\Url;

final class EnrolmentApplicantCest
{
    public function administratorCanUpdateDecideAndArchiveAnApplicant(FunctionalTester $I): void
    {
        $this->applyAdministrationPermissions();
        $event = new Event(['title' => 'Synthetic admission event']);
        $this->save($event);
        $applicant = new Applicant(['title' => 'Synthetic admission applicant', 'event_id' => $event->id]);
        $this->save($applicant);
        $family = new ApplicantFamily(['title' => 'Synthetic retained family', 'applicant_id' => $applicant->id]);
        $this->save($family);

        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $I->amOnRoute('/applicant/view', ['id' => $applicant->id]);
        $I->click('Update');
        $I->seeElement('#applicant-update');
        $I->submitForm('#applicant-update', ['Applicant[title]' => '', 'Applicant[email]' => 'invalid-address']);
        $I->seeElement('#applicant-update .invalid-feedback');
        Assert::assertSame('Synthetic admission applicant', Applicant::findOne($applicant->id)->title);

        $I->sendAjaxPostRequest(Url::to(['/applicant/update', 'id' => $applicant->id]), [
            'expectedVersion' => 0,
            'Applicant' => ['title' => 'Corrected admission applicant', 'event_id' => '', 'approved_by' => 123456,
                'approval_status' => Applicant::APPROVAL_STATUS_APPROVE, 'final_status' => Applicant::FINAL_STATUS_YES],
        ]);
        $applicant->refresh();
        Assert::assertSame('Corrected admission applicant', $applicant->title);
        Assert::assertSame($event->id, $applicant->event_id);
        Assert::assertNull($applicant->approved_by);
        Assert::assertSame(Applicant::APPROVAL_STATUS_UNCONFIRM, (int) $applicant->approval_status);
        Assert::assertFalse($applicant->isFinalized());
        Assert::assertSame(1, (int) $applicant->verlock);
        $I->sendAjaxPostRequest(Url::to(['/applicant/update', 'id' => $applicant->id]), [
            'expectedVersion' => 0, 'Applicant' => ['title' => 'Stale applicant edit'],
        ]);
        $I->seeResponseCodeIs(409);
        Assert::assertSame('Corrected admission applicant', Applicant::findOne($applicant->id)->title);

        $approve = Url::to(['/applicant/approve', 'id' => $applicant->id]);
        $I->amOnRoute('/applicant/approve', ['id' => $applicant->id]);
        $I->seeResponseCodeIs(405);
        $I->sendAjaxPostRequest($approve, ['expectedVersion' => 0]);
        $I->seeResponseCodeIs(409);
        $I->sendAjaxPostRequest($approve, ['expectedVersion' => 1]);
        $applicant->refresh();
        Assert::assertSame(Applicant::APPROVAL_STATUS_APPROVE, (int) $applicant->approval_status);
        Assert::assertSame((int) Yii::$app->user->id, (int) $applicant->approved_by);
        Assert::assertNotNull($applicant->date_approval);
        $I->amOnRoute('/applicant/index', ['ApplicantSearch' => ['approval_status' => Applicant::APPROVAL_STATUS_APPROVE]]);
        $I->see('Corrected admission applicant', 'tbody');

        $I->sendAjaxPostRequest(Url::to(['/applicant/reject', 'id' => $applicant->id]), ['expectedVersion' => 2]);
        $applicant->refresh();
        Assert::assertSame(Applicant::APPROVAL_STATUS_REJECT, (int) $applicant->approval_status);
        Assert::assertTrue(ApplicantFamily::find()->byId($family->id)->exists());
        $I->amOnRoute('/applicant-family/view', ['id' => $family->id]);
        $I->seeResponseCodeIs(200);
        $delete = Url::to(['/applicant/delete', 'id' => $applicant->id]);
        $I->sendAjaxPostRequest($delete, ['expectedVersion' => 2]);
        $I->seeResponseCodeIs(409);
        $I->sendAjaxPostRequest($delete, ['expectedVersion' => 3]);
        Assert::assertTrue(Applicant::find()->deleted()->byId($applicant->id)->exists());
        Assert::assertFalse(ApplicantFamily::find()->byId($family->id)->exists());
        Assert::assertTrue(ApplicantFamily::find()->withDeleted()->byId($family->id)->exists());
        $I->amOnRoute('/applicant/view', ['id' => $applicant->id]);
        $I->seeResponseCodeIs(404);
        $I->amOnRoute('/applicant-family/view', ['id' => $family->id]);
        $I->seeResponseCodeIs(404);
    }

    public function onlyAnAdministratorCanReopenFinalizedApplicantData(FunctionalTester $I): void
    {
        $this->applyAdministrationPermissions();
        $applicant = new Applicant(['title' => 'Locked applicant', 'record_number' => 'LOCKED-001']);
        $applicant->final_status = Applicant::FINAL_STATUS_YES;
        $applicant->date_final = '2026-12-01 10:00:00';
        $draft = new Applicant(['title' => 'Other draft']);
        $this->save($applicant, $draft);
        $cancel = Url::to(['/applicant/cancel-finalization', 'id' => $applicant->id]);

        $I->sendAjaxPostRequest($cancel, ['expectedVersion' => 0]);
        $I->seeResponseCodeIs(302);
        LoginPage::openBy($I)->login('manager', 'manager');
        $I->sendAjaxPostRequest($cancel, ['expectedVersion' => 0]);
        $I->seeResponseCodeIs(403);
        $I->sendAjaxPostRequest(Url::to(['/sign-in/logout']), []);

        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $I->amOnRoute('/applicant/view', ['id' => $applicant->id]);
        $I->seeElement('#applicant-cancel-finalization[method="post"] button[data-confirm]');
        $I->dontSeeLink('Update');
        $I->dontSeeElement('#applicant-delete');
        $I->amOnRoute('/applicant/cancel-finalization', ['id' => $applicant->id]);
        $I->seeResponseCodeIs(405);
        $I->sendAjaxPostRequest($cancel, []);
        $I->seeResponseCodeIs(400);
        $I->sendAjaxPostRequest($cancel, ['expectedVersion' => 1]);
        $I->seeResponseCodeIs(409);
        $I->sendAjaxPostRequest(Url::to(['/applicant/update', 'id' => $applicant->id]), [
            'expectedVersion' => 0, 'Applicant' => ['title' => 'Forbidden edit'],
        ]);
        $I->seeResponseCodeIs(409);
        $I->sendAjaxPostRequest(Url::to(['/applicant/delete', 'id' => $applicant->id]), ['expectedVersion' => 0]);
        $I->seeResponseCodeIs(409);

        foreach ([
            'almamater' => ApplicantAlmamater::class,
            'document' => ApplicantDocument::class,
            'family' => ApplicantFamily::class,
            'grade' => ApplicantGrade::class,
        ] as $kind => $class) {
            $record = new $class(['title' => 'Locked detail', 'applicant_id' => $applicant->id]);
            $movable = new $class(['title' => 'Draft detail', 'applicant_id' => $draft->id]);
            $this->save($record, $movable);
            $route = '/applicant-' . $kind;
            $form = $record->formName();
            $I->amOnRoute("$route/view", ['id' => $record->id]);
            $I->seeResponseCodeIs(200);
            $I->dontSeeLink('Update');
            $I->dontSeeElement('.card-header form');
            $I->sendAjaxPostRequest(Url::to(["$route/create"]), [
                $form => ['applicant_id' => $applicant->id, 'title' => 'Extra detail'],
            ]);
            $I->seeResponseCodeIs(409);
            $I->sendAjaxPostRequest(Url::to(["$route/update", 'id' => $record->id]), [
                'expectedVersion' => 0, $form => ['applicant_id' => $draft->id, 'title' => 'Move out'],
            ]);
            $I->seeResponseCodeIs(409);
            $I->sendAjaxPostRequest(Url::to(["$route/update", 'id' => $movable->id]), [
                'expectedVersion' => 0, $form => ['applicant_id' => $applicant->id],
            ]);
            $I->seeResponseCodeIs(409);
            $I->sendAjaxPostRequest(Url::to(["$route/delete", 'id' => $record->id]), ['expectedVersion' => 0]);
            $I->seeResponseCodeIs(409);
            Assert::assertSame('Locked detail', $class::findOne($record->id)->title);
            Assert::assertSame($draft->id, $class::findOne($movable->id)->applicant_id);
            Assert::assertSame(1, (int) $class::find()->andWhere(['applicant_id' => $applicant->id])->count());
        }

        $applicant->refresh();
        Assert::assertSame('Locked applicant', $applicant->title);
        Assert::assertSame(0, (int) $applicant->verlock);
        Assert::assertTrue($applicant->isFinalized());
        $I->amOnRoute('/applicant/view', ['id' => $applicant->id]);
        $I->submitForm('#applicant-cancel-finalization', []);
        $I->seeResponseCodeIs(200);
        $applicant->refresh();
        Assert::assertFalse($applicant->isFinalized());
        Assert::assertNull($applicant->date_final);
        Assert::assertSame('LOCKED-001', $applicant->record_number);
        Assert::assertSame(1, (int) $applicant->verlock);
        Assert::assertSame((int) Yii::$app->user->id, (int) $applicant->updated_by);
        $I->sendAjaxPostRequest($cancel, ['expectedVersion' => 1]);
        $I->seeResponseCodeIs(409);
        $I->sendAjaxPostRequest(Url::to(['/applicant/update', 'id' => $applicant->id]), [
            'expectedVersion' => 1, 'Applicant' => ['title' => 'Reopened applicant'],
        ]);
        $I->seeResponseCodeIs(302);
        $I->sendAjaxPostRequest(Url::to(['/applicant-family/create']), [
            'ApplicantFamily' => ['applicant_id' => $applicant->id, 'title' => 'Added after reopening'],
        ]);
        $I->seeResponseCodeIs(302);
        Assert::assertSame('Reopened applicant', Applicant::findOne($applicant->id)->title);
        Assert::assertSame(3, (int) Applicant::findOne($applicant->id)->verlock);
        Assert::assertNotNull(ApplicantFamily::findOne(['title' => 'Added after reopening']));

        Applicant::updateAll(['verlock' => PHP_INT_MAX], ['id' => $applicant->id]);
        $I->sendAjaxPostRequest(Url::to(['/applicant-family/create']), [
            'ApplicantFamily' => ['applicant_id' => $applicant->id, 'title' => 'Must roll back'],
        ]);
        $I->seeResponseCodeIs(409);
        Assert::assertNull(ApplicantFamily::findOne(['title' => 'Must roll back']));
    }

    public function onlyPermittedStaffCanAccessDraftDocumentsAndPortraits(FunctionalTester $I): void
    {
        $this->applyAdministrationPermissions();
        $applicant = new Applicant(['title' => 'Private document fixture', 'file_name' => 'registration/portrait-fixture.jpg']);
        $this->save($applicant);
        $document = new ApplicantDocument(['applicant_id' => $applicant->id, 'file_name' => 'registration/test.pdf']);
        $this->save($document);

        $directory = sys_get_temp_dir() . '/registration-staff-test-' . bin2hex(random_bytes(8));
        Yii::$app->params['registrationDocumentPath'] = $directory;
        try {
            FileHelper::createDirectory($directory . '/registration');
            file_put_contents($directory . '/' . $document->file_name, '%PDF-1.4 fixture');
            imagejpeg(imagecreatetruecolor(215, 215), $directory . '/' . $applicant->file_name);
            LoginPage::openBy($I)->login('webmaster', 'webmaster');
            $I->amOnRoute('/applicant/view', ['id' => $applicant->id]);
            $I->seeElement('a[href*="registration-document/download"]');
            $I->seeElement('img[src*="applicant/portrait"]');
            $I->amOnRoute('/applicant/portrait', ['id' => $applicant->id]);
            $I->seeResponseCodeIs(200);
            $I->amOnRoute('/registration-document/download', ['id' => $document->id]);
            $I->seeResponseCodeIs(200);

            $I->sendAjaxPostRequest(Url::to(['/sign-in/logout']), []);
            LoginPage::openBy($I)->login('manager', 'manager');
            $I->amOnRoute('/registration-document/download', ['id' => $document->id]);
            $I->seeResponseCodeIs(403);
            $I->amOnRoute('/applicant/portrait', ['id' => $applicant->id]);
            $I->seeResponseCodeIs(403);
        } finally {
            unset(Yii::$app->params['registrationDocumentPath']);
            FileHelper::removeDirectory($directory);
        }
    }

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
        $this->applyAdministrationPermissions();
        $I->amOnRoute('applicant/index');
        $I->seeCurrentUrlMatches('~sign-in/login~');
        LoginPage::openBy($I)->login('manager', 'manager');
        $I->dontSeeElement('a.nav-link[href$="/applicant/index"]');
        $I->amOnRoute('applicant/index');
        $I->seeResponseCodeIs(403);
        $I->amOnRoute('applicant/view', ['id' => 1]);
        $I->seeResponseCodeIs(403);
        $I->dontSeeElement('a.nav-link[href$="/applicant-family/index"]');
        $I->amOnRoute('applicant-family/index');
        $I->seeResponseCodeIs(403);
        $I->amOnRoute('applicant/create');
        $I->seeResponseCodeIs(403);
        $I->amOnRoute('/applicant/update', ['id' => 1]);
        $I->seeResponseCodeIs(403);
        foreach (['approve', 'reject', 'delete'] as $action) {
            $I->sendAjaxPostRequest(Url::to(['/applicant/' . $action, 'id' => 1]), ['expectedVersion' => 0]);
            $I->seeResponseCodeIs(403);
        }
    }

    public function administratorCanCreateAndEditDraftBiodata(FunctionalTester $I): void
    {
        $this->applyAdministrationPermissions();
        $religion = new Religion(['title' => 'Synthetic religion']);
        $event = new Event(['title' => 'Synthetic biodata event']);
        $this->save($religion, $event);
        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $I->amOnRoute('applicant/create');
        $I->dontSeeElement('#applicant-create input[name="expectedVersion"]');
        $fields = [
            'title' => 'Synthetic complete draft',
            'event_id' => $event->id,
            'nick_name' => 'Sample',
            'identity_number' => '0012345678901234',
            'birth_place' => 'Bandung',
            'gender_status' => Applicant::GENDER_STATUS_FEMALE,
            'religion_id' => $religion->id,
            'citizenship_status' => Applicant::CITIZENSHIP_STATUS_WNI,
            'email' => 'draft@example.test',
            'phone_number' => '08123456789',
            'address_street' => 'Sample Street 15',
            'address_village' => 'Sample Village',
            'address_sub_district' => 'Sample District',
            'address_city' => 'Bandung',
            'address_province' => 'West Java',
        ];
        $input = ['ApplicantCreateForm[date_birth]' => '2015-04-17'];
        foreach ($fields as $attribute => $value) {
            $input["ApplicantCreateForm[$attribute]"] = (string) $value;
        }

        $I->submitForm('#applicant-create', ['ApplicantCreateForm[email]' => 'invalid'] + $input);
        $I->seeElement('#applicant-create .field-applicantcreateform-email .is-invalid');
        $I->seeInField('ApplicantCreateForm[address_street]', $fields['address_street']);
        Assert::assertNull(Applicant::findOne(['title' => $fields['title']]));

        $I->submitForm('#applicant-create', $input);
        $applicant = Applicant::findOne(['title' => $fields['title']]);
        Assert::assertInstanceOf(Applicant::class, $applicant);
        foreach ($fields as $attribute => $value) {
            Assert::assertSame($value, $applicant->$attribute, $attribute);
        }
        Assert::assertSame('2015-04-17 12:00:00', $applicant->date_birth);
        Assert::assertFalse($applicant->isFinalized());

        $I->amOnRoute('applicant/update', ['id' => $applicant->id]);
        $I->dontSeeElement('#applicant-update [name="Applicant[event_id]"]');
        $I->seeInField('expectedVersion', '0');
        $I->seeInField('Applicant[date_birth]', '2015-04-17');
        $I->seeInField('Applicant[identity_number]', $fields['identity_number']);
        $I->submitForm('#applicant-update', ['Applicant[address_city]' => 'Updated city']);
        $applicant->refresh();
        Assert::assertSame('Updated city', $applicant->address_city);
        Assert::assertSame($event->id, $applicant->event_id);
        Assert::assertSame(1, (int) $applicant->verlock);
    }

    public function administratorCanCreateADraftAndSeeTheFourDetailLinks(FunctionalTester $I): void
    {
        $this->applyAdministrationPermissions();
        $event = new Event(['title' => 'Available manual entry event']);
        $this->save($event);
        $deletedEvent = new Event(['title' => 'Removed manual entry event']);
        $this->save($deletedEvent);
        Assert::assertTrue($deletedEvent->softDelete());

        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $I->amOnRoute('applicant/index');
        foreach (['almamater', 'document', 'family', 'grade'] as $detail) {
            $I->seeElement('a.nav-link[href$="/applicant-' . $detail . '/index"]');
        }
        $I->click('Add New Applicant');
        $I->seeResponseCodeIs(200);
        $I->submitForm('form.enrolment-crud-form', ['ApplicantCreateForm[title]' => '']);
        $I->see('Name cannot be blank.');

        $I->sendAjaxPostRequest(Url::to(['/applicant/create']), ['ApplicantCreateForm' => [
            'title' => 'Invalid event draft',
            'event_id' => $deletedEvent->id,
        ]]);
        Assert::assertNull(Applicant::findOne(['title' => 'Invalid event draft']));

        $I->amOnRoute('applicant/create');
        $I->submitForm('form.enrolment-crud-form', ['ApplicantCreateForm[title]' => 'Manual draft without event']);
        $I->see('Manual draft without event');
        $withoutEvent = Applicant::findOne(['title' => 'Manual draft without event']);
        Assert::assertInstanceOf(Applicant::class, $withoutEvent);
        Assert::assertNull($withoutEvent->event_id);

        $I->sendAjaxPostRequest(Url::to(['/applicant/create']), ['ApplicantCreateForm' => [
            'title' => 'Manual draft with event',
            'event_id' => $event->id,
            'date_birth' => '2015-04-17',
            'user_id' => Yii::$app->user->id,
            'final_status' => Applicant::FINAL_STATUS_YES,
            'approval_status' => Applicant::APPROVAL_STATUS_APPROVE,
        ]]);
        $applicant = Applicant::findOne(['title' => 'Manual draft with event']);
        Assert::assertInstanceOf(Applicant::class, $applicant);
        Assert::assertSame($event->id, $applicant->event_id);
        Assert::assertSame('2015-04-17 12:00:00', $applicant->date_birth);
        Assert::assertSame(Applicant::FINAL_STATUS_NO, $applicant->final_status);
        Assert::assertSame(Applicant::APPROVAL_STATUS_UNCONFIRM, $applicant->approval_status);
        Assert::assertNull($applicant->user_id);
        Assert::assertSame((int) Yii::$app->user->id, (int) $applicant->created_by);
    }

    private function applyAdministrationPermissions(): void
    {
        require_once Yii::getAlias(
            '@common/migrations/project/rbac/m261215_130000_grant_applicant_administration_permissions.php'
        );
        if (!Yii::$app->authManager->getPermission('applicant.create')) {
            (new \m261215_130000_grant_applicant_administration_permissions())->up();
        }
    }

    private function save(BaseActiveRecord ...$models): void
    {
        foreach ($models as $model) {
            Assert::assertTrue($model->save(), json_encode($model->errors));
        }
    }
}
