<?php

namespace tests\frontend\functional;

use common\models\Applicant;
use common\models\ApplicantAlmamater;
use common\models\ApplicantDocument;
use common\models\ApplicantFamily;
use common\models\ApplicantGrade;
use common\models\Course;
use common\models\Document;
use common\models\EducationalStage;
use common\models\Event;
use common\models\Income;
use common\models\Occupation;
use common\models\Office;
use common\models\RegistrationDetails;
use common\models\Religion;
use common\models\Residence;
use common\models\Transportation;
use common\models\Semester;
use common\models\User;
use DateTimeImmutable;
use DateTimeZone;
use PHPUnit\Framework\Assert;
use tests\frontend\_pages\LoginPage;
use tests\frontend\FunctionalTester;
use Yii;
use yii\helpers\FileHelper;
use yii\helpers\Url;

final class EnrolmentRegistrationCest
{
    public function _before(FunctionalTester $I): void
    {
        // Codeception starts watching connections after Yii has bootstrapped the application.
        $db = Yii::$app->db;
        if ($db->isActive && !$db->getTransaction()) {
            $db->close();
        }
        $db->open();
        Assert::assertNotNull($db->getTransaction(), 'Synthetic registrations require the suite transaction.');
        foreach (EducationalStage::PREVIOUS_SCHOOL_LEVELS as $level => $title) {
            if (EducationalStage::findPreviousSchoolStage($level) === null) {
                $stage = new EducationalStage(['title' => $title]);
                Assert::assertTrue($stage->save(), json_encode($stage->errors));
            }
        }
        $I->setCookie('_locale', 'id-ID');
    }

    public function registrationUsesTheSelectedLanguage(FunctionalTester $I): void
    {
        $event = new Event([
            'title' => 'Synthetic translation event', 'date_start' => gmdate('Y-m-d H:i:s', time() - 60),
            'date_end' => gmdate('Y-m-d H:i:s', time() + 3600),
            'is_open_registration' => Event::IS_OPEN_REGISTRATION_ENABLED,
        ]);
        Assert::assertTrue($event->save(), json_encode($event->errors));
        Event::updateAll(['is_active' => Event::IS_ACTIVE_ENABLED], ['id' => $event->id]);
        $draft = new Applicant(['user_id' => User::findByUsername('user')->id, 'event_id' => $event->id]);
        Assert::assertTrue($draft->save());

        LoginPage::openBy($I)->login('user', 'user');
        $I->amOnRoute('/registration/view', ['id' => $draft->id]);
        $I->seeElement('table[aria-label="Detail pendaftaran"]');
        $I->seeLink('Almamater');
        $I->amOnRoute('/registration/detail', ['id' => $draft->id, 'section' => 'family']);
        $I->see('Hubungan keluarga');
        $I->see('Ayah', 'option');
        $I->submitForm('#registration-detail', []);
        $I->see('Kolom ini wajib diisi.');

        $I->setCookie('_locale', 'en-US');
        $I->amOnRoute('/registration/view', ['id' => $draft->id]);
        $I->seeElement('table[aria-label="Registration details"]');
        $I->seeLink('Almamater');
        $I->amOnRoute('/registration/detail', ['id' => $draft->id, 'section' => 'family']);
        $I->see('Family relationship');
        $I->see('Father', 'option');
        $I->submitForm('#registration-detail', []);
        $I->see('This field is required.');
    }

    public function navigationRespectsAuthenticationAndLogoutRequiresPost(FunctionalTester $I): void
    {
        $sidebar = '.main-sidebar';
        $header = '.main-header';
        $I->amOnPage('/');
        $I->dontSee('Registrasi', $sidebar);
        $I->dontSee('Backend', $sidebar);
        $I->dontSee('Backend', $header);
        $I->dontSeeElement('#frontend-logout-confirmation');
        $I->amOnRoute('/registration/index');
        $I->seeCurrentUrlMatches('~user/sign-in/login~');

        LoginPage::openBy($I)->login('user', 'user');
        $I->amOnRoute('/registration/index');
        $I->see('Ringkasan', 'h1');
        $I->see('Registrasi', '.breadcrumb');
        $I->see('Registrasi', '.nav-sidebar[data-widget="treeview"] > .menu-open > a.active');
        $labels = ['Pendaftar', 'Keluarga', 'Almamater', 'Nilai', 'Dokumen', 'Ringkasan'];
        foreach ($labels as $index => $label) {
            $I->see($label, '.nav-treeview > li:nth-child(' . ($index + 1) . ')');
        }
        $I->see('Ringkasan', '.nav-treeview .active');
        $I->seeNumberOfElements('.nav-treeview [aria-disabled="true"]', 4);
        $I->dontSeeElement('.nav-treeview a[href*="user/default/index"]');
        $I->dontSeeElement('#registration-finalize');
        $I->see('Pendaftaran sedang ditutup.');
        $I->amOnRoute('/applicant/index');
        $I->dontSeeElement('#registration-draft');
        $I->see('Pendaftaran sedang ditutup.');
        $I->dontSee('Backend', $sidebar);
        $I->dontSee('Backend', $header);
        $I->seeElement($sidebar . ' button[data-toggle="modal"][data-target="#frontend-logout-confirmation"]');
        $I->see('Keluar dari akun ini?', '#frontend-logout-confirmation .modal-title');
        $I->see('Tidak', '#frontend-logout-form button[type="button"][data-dismiss="modal"]');
        $I->see('Ya', '#frontend-logout-form button[type="submit"]');
        $I->seeElement('#frontend-logout-form', ['method' => 'post', 'action' => Url::to(['/user/sign-in/logout'])]);
        $I->amOnRoute('/user/sign-in/logout');
        $I->seeResponseCodeIs(405);
        $I->amOnRoute('/registration/index');
        $I->seeResponseCodeIs(200);
        $I->submitForm('#frontend-logout-form', []);
        $I->amOnRoute('/registration/index');
        $I->seeCurrentUrlMatches('~user/sign-in/login~');

        LoginPage::openBy($I)->login('manager', 'manager');
        $I->amOnRoute('/registration/index');
        $I->dontSee('Backend', $sidebar);
        $I->dontSee('Backend', $header);

        $I->sendAjaxPostRequest(Url::to(['/user/sign-in/logout']), []);
        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $I->amOnPage('/');
        $I->dontSee('Backend', $sidebar);
        $I->see('Backend', $header);
        $I->seeElement($header . ' a.ml-auto', [
            'href' => Yii::$app->urlManagerBackend->createAbsoluteUrl(['/dashboard/index']),
        ]);
    }

    public function registrationKeepsTheSelectedOwnerAndEvent(FunctionalTester $I): void
    {
        $owner = User::findByUsername('user');
        $other = User::findByUsername('manager');
        $old = new Event(['title' => 'Previous intake']);
        $current = new Event([
            'title' => 'Current intake', 'date_start' => gmdate('Y-m-d H:i:s', time() - 3600),
            'date_end' => gmdate('Y-m-d H:i:s', time() + 3600),
            'is_open_registration' => Event::IS_OPEN_REGISTRATION_ENABLED,
        ]);
        Assert::assertTrue($old->save());
        Assert::assertTrue($current->save());
        Event::updateAll(['is_active' => Event::IS_ACTIVE_ENABLED], ['id' => $current->id]);
        $history = new Applicant(['user_id' => $owner->id, 'event_id' => $old->id, 'title' => 'Old name']);
        $foreign = new Applicant(['user_id' => $other->id, 'event_id' => $current->id]);
        Assert::assertTrue($history->save());
        Assert::assertTrue($foreign->save());
        $parent = new ApplicantFamily(['applicant_id' => $history->id, 'family_type' => 1, 'title' => 'Old parent']);
        Assert::assertTrue($parent->save());

        $I->amOnRoute('/applicant-family/index');
        $I->seeCurrentUrlMatches('~sign-in/login~');
        LoginPage::openBy($I)->login('user', 'user');
        $I->amOnPage('/registration');
        $I->see('Belum ada pendaftaran untuk event aktif.');
        $I->seeLink('Previous intake');
        $I->dontSeeElement('#registration-finalize');
        $I->amOnRoute('/applicant-family/index');
        $I->seeCurrentUrlMatches('~applicant/index~');
        $I->see('user', '#applicant-user_id[disabled] option');
        $I->seeNumberOfElements('#applicant-user_id option', 1);
        $I->seeNumberOfElements('#applicant-event_id option', 1);
        $I->see('Current intake', '#applicant-event_id option');
        $I->seeElement('#registration-draft[action*="applicant/start"]');
        $I->see('Pendaftar', '.menu-open .nav-treeview .active');

        $start = Url::to(['/applicant/start']);
        $data = ['user_id' => $other->id, 'event_id' => $old->id, 'title' => 'Current name'];
        $I->sendAjaxPostRequest($start, ['Applicant' => $data]);
        $I->seeResponseCodeIs(409);
        $data['event_id'] = $current->id;
        $I->sendAjaxPostRequest($start, ['Applicant' => $data]);
        $I->seeResponseCodeIs(302);
        $I->sendAjaxPostRequest($start, ['Applicant' => $data]);
        $I->seeResponseCodeIs(409);
        Assert::assertSame(2, (int) Applicant::find()->andWhere(['user_id' => $owner->id])->count());
        $draft = Applicant::findOne(['user_id' => $owner->id, 'event_id' => $current->id]);
        Assert::assertSame('Current name', $draft->title);
        Assert::assertSame([1, 2, 3], array_map('intval', ApplicantFamily::find()->select('family_type')
            ->andWhere(['applicant_id' => $draft->id])->orderBy('family_type')->column()));
        foreach ([1, 2, 3] as $type) {
            $I->amOnRoute('/applicant-family/index', ['id' => $draft->id, 'type' => $type]);
            $I->seeElement('#registration-detail');
            $I->seeElement('#applicantfamily-family_type[disabled]');
            $I->seeElement('input[name="detailVersion"]');
        }
        $I->amOnPage('/registration');
        $I->see('Current name', '#registration-context .mr-3');
        $I->see('Current intake', '#registration-context .text-right');
        $I->dontSeeElement('.nav-treeview [aria-disabled]');
        $I->dontSeeElement('#registration-draft');
        $I->seeNumberOfElements('#registration-completeness tbody tr', 5);
        $I->dontSee('Profil', '#registration-completeness tbody');
        $I->see('Belum lengkap', '#registration-completeness tbody .text-dark');
        $I->seeElement('#registration-completeness [aria-valuenow="' . RegistrationDetails::completeness($draft)['percent'] . '"]');
        foreach (['document' => 'Dokumen'] as $route => $label) {
            $I->amOnRoute('/applicant-' . $route . '/index');
            $I->see($label, '.menu-open .nav-treeview .active');
            $I->see('Current name', '#registration-context .mr-3');
            $I->see('Current intake', '#registration-context .text-right');
            $I->seeNumberOfElements('h1', 1);
            $I->see($label, '.breadcrumb .active');
            $I->seeNumberOfElements('.breadcrumb li', 2);
            $I->seeElement('link[href*="css/registration.css"]');
            $I->seeElement('.enrolment-crud-grid .table-responsive table.table-striped');
            $I->dontSeeElement('#registration-detail');
            $I->click('.card-header a.btn-success');
            $I->seeCurrentUrlMatches('~applicant-' . $route . '/create~');
            $I->see($label, '.menu-open .nav-treeview .active');
            $I->see('Buat', '.breadcrumb .active');
            $I->seeNumberOfElements('.breadcrumb li', 3);
            $I->see('Current name', '#registration-context');
            $I->seeElement('form.enrolment-crud-form input[name="expectedVersion"]');
            $I->dontSeeElement('input[name="detailVersion"]');
            $I->seeElement('#registration-detail[action*="applicant-' . $route . '/save"]');
            $I->click('.card-footer a.btn-secondary');
            $I->seeCurrentUrlMatches('~applicant-' . $route . '/index~');
            $I->see('Current name', '#registration-context');
            $I->amOnRoute('/applicant-' . $route . '/create', ['id' => $foreign->id]);
            $I->seeResponseCodeIs(404);
            $I->amOnRoute('/applicant-' . $route . '/index', ['id' => $foreign->id]);
            $I->seeResponseCodeIs(404);
        }
        $I->amOnRoute('/registration/finalize', ['id' => $draft->id]);
        $I->seeResponseCodeIs(405);
        $I->amOnRoute('/applicant/index', ['id' => $foreign->id]);
        $I->seeResponseCodeIs(404);
        foreach (['index', 'view', 'update'] as $page) {
            $I->amOnRoute('/applicant-family/' . $page, ['id' => $draft->id, 'detailId' => $parent->id]);
            $I->seeResponseCodeIs(404);
        }
        $I->amOnRoute('/applicant-family/save', ['id' => $draft->id]);
        $I->seeResponseCodeIs(405);
        $I->sendAjaxPostRequest(Url::to(['/applicant-family/create', 'id' => $draft->id]), []);
        $I->seeResponseCodeIs(405);

        $I->amOnRoute('/registration/view', ['id' => $history->id]);
        $I->see('Old name', '#registration-context');
        $I->dontSeeElement('#registration-finalize');
        $I->amOnRoute('/applicant-family/index', ['id' => $history->id, 'type' => 1]);
        $I->see('Previous intake', '#registration-context .text-right');
        $I->see('Old parent');
        $I->dontSeeElement('.card-header a.btn-success');
        $I->amOnRoute('/applicant-family/update', ['id' => $history->id, 'detailId' => $parent->id]);
        $I->seeCurrentUrlMatches('~applicant-family/view~');
        $I->see('Old parent', '.enrolment-crud-detail');
        $I->dontSeeElement('.card-header a.btn-primary');
        $I->click('.card-header a.btn-secondary');
        $I->see('Previous intake', '#registration-context');
        $I->dontSeeElement('#registration-detail');
        $I->see('Ayah', '.menu-open .nav-treeview .active');
        $I->dontSeeElement('.nav-treeview a[href*="user/default/index"]');
        $I->click('.nav-treeview a[href*="applicant/index"]');
        $I->see('Previous intake', '#registration-context .text-right');
        $I->dontSeeElement('#registration-draft');
        $I->sendAjaxPostRequest(Url::to(['/applicant/update', 'id' => $history->id]), [
            'expectedVersion' => 0, 'Applicant' => $data,
        ]);
        $I->seeResponseCodeIs(409);
        $data['event_id'] = $old->id;
        $I->sendAjaxPostRequest(Url::to(['/applicant/update', 'id' => $draft->id]), [
            'expectedVersion' => 0, 'Applicant' => $data,
        ]);
        $I->seeResponseCodeIs(409);
        Assert::assertSame($old->id, Applicant::findOne($history->id)->event_id);
        Assert::assertSame($current->id, Applicant::findOne($draft->id)->event_id);
        Assert::assertSame($history->id, ApplicantFamily::findOne($parent->id)->applicant_id);

        $family = ApplicantFamily::findOne(['applicant_id' => $draft->id, 'family_type' => 1]);
        $save = Url::to(['/applicant-family/save', 'id' => $draft->id, 'detailId' => $family->id]);
        $input = ['expectedVersion' => 0, 'detailVersion' => $family->verlock, 'ApplicantFamily' => [
            'applicant_id' => $foreign->id, 'family_type' => 1, 'title' => 'New parent',
        ]];
        $I->sendAjaxPostRequest($save, $input);
        $I->seeResponseCodeIs(302);
        $family->refresh();
        Assert::assertSame('New parent', $family->title);
        $input['expectedVersion'] = 1;
        $input['detailVersion'] = $family->verlock;
        $input['ApplicantFamily']['family_type'] = 2;
        $I->sendAjaxPostRequest($save, $input);
        $family->refresh();
        Assert::assertSame(1, (int) $family->family_type);
        Assert::assertSame(1, (int) Applicant::findOne($draft->id)->verlock);
        $input['ApplicantFamily']['family_type'] = 1;
        $input['detailVersion'] = 99;
        $input['ApplicantFamily']['title'] = 'Stale edit';
        $I->sendAjaxPostRequest(Url::to(['/applicant-family/save', 'id' => $draft->id, 'detailId' => $family->id]), $input);
        $I->seeResponseCodeIs(409);
        Assert::assertSame('New parent', ApplicantFamily::findOne($family->id)->title);
        Assert::assertSame(1, (int) Applicant::findOne($draft->id)->verlock);
    }

    public function previousSchoolsAreInitializedAndLevelsAreFixed(FunctionalTester $I): void
    {
        $event = new Event(['title' => 'Synthetic school event',
            'date_start' => gmdate('Y-m-d H:i:s', time() - 60),
            'date_end' => gmdate('Y-m-d H:i:s', time() + 3600),
            'is_open_registration' => Event::IS_OPEN_REGISTRATION_ENABLED]);
        Assert::assertTrue($event->save());
        Event::updateAll(['is_active' => Event::IS_ACTIVE_ENABLED], ['id' => $event->id]);
        LoginPage::openBy($I)->login('user', 'user');
        $start = Url::to(['/registration/start']);
        $I->sendAjaxPostRequest($start, ['eventId' => $event->id]);
        Assert::assertNull(Applicant::findOne(['user_id' => User::findByUsername('user')->id, 'event_id' => $event->id]));
        $I->sendAjaxPostRequest($start, ['Applicant' => ['event_id' => $event->id, 'title' => 'Initial applicant']]);
        $draft = Applicant::findOne(['user_id' => User::findByUsername('user')->id, 'event_id' => $event->id]);
        Assert::assertNotNull($draft);
        $query = ApplicantAlmamater::find()->andWhere(['applicant_id' => $draft->id]);
        Assert::assertSame(2, (int) $query->count());
        $I->sendAjaxPostRequest($start, ['eventId' => $event->id]);
        Assert::assertSame(2, (int) $query->count());
        foreach (EducationalStage::PREVIOUS_SCHOOL_LEVELS as $level => $title) {
            $I->amOnRoute('/applicant-almamater/index', ['id' => $draft->id, 'level' => $level]);
            $I->seeLink($title);
            $I->seeElement('#applicantalmamater-educational_stage_id[disabled]');
            $I->seeElement('input[name="detailVersion"]');
        }
        $sd = EducationalStage::findPreviousSchoolStage('sd');
        $smp = EducationalStage::findPreviousSchoolStage('smp');
        $row = (clone $query)->andWhere(['educational_stage_id' => $sd->id])->one();
        $save = Url::to(['/applicant-almamater/save', 'id' => $draft->id, 'detailId' => $row->id]);
        $input = ['expectedVersion' => $draft->verlock, 'detailVersion' => $row->verlock,
            'ApplicantAlmamater' => ['title' => 'Synthetic SD', 'educational_stage_id' => $smp->id]];
        $I->sendAjaxPostRequest($save, $input);
        $row->refresh();
        Assert::assertNull($row->title);
        unset($input['ApplicantAlmamater']['educational_stage_id']);
        $I->sendAjaxPostRequest($save, $input);
        $I->seeResponseCodeIs(302);
        $row->refresh();
        Assert::assertSame('Synthetic SD', $row->title);
        Assert::assertSame((int) $sd->id, (int) $row->educational_stage_id);
        Assert::assertSame(2, (int) $query->count());
        $I->sendAjaxPostRequest($save, $input);
        $I->seeResponseCodeIs(409);
        $I->amOnRoute('/applicant-almamater/index', ['id' => $draft->id, 'level' => 'sma']);
        $I->seeResponseCodeIs(404);
    }

    public function gradesAreInitializedAndOnlyScoresCanBeEdited(FunctionalTester $I): void
    {
        $event = new Event(['title' => 'Grade initialization event',
            'date_start' => gmdate('Y-m-d H:i:s', time() - 60),
            'date_end' => gmdate('Y-m-d H:i:s', time() + 3600),
            'is_open_registration' => Event::IS_OPEN_REGISTRATION_ENABLED]);
        $course = new Course(['title' => 'Synthetic mathematics', 'sequence' => 1]);
        $otherCourse = new Course(['title' => 'Synthetic science', 'sequence' => 2]);
        $semester = new Semester(['title' => 'Synthetic first semester', 'sequence' => 1]);
        $otherSemester = new Semester(['title' => 'Synthetic second semester', 'sequence' => 2]);
        foreach ([$event, $course, $otherCourse, $semester, $otherSemester] as $record) {
            Assert::assertTrue($record->save(), json_encode($record->errors));
        }
        Event::updateAll(['is_active' => Event::IS_ACTIVE_ENABLED], ['id' => $event->id]);
        LoginPage::openBy($I)->login('user', 'user');
        $start = Url::to(['/registration/start']);
        $I->sendAjaxPostRequest($start, ['eventId' => $event->id]);
        Assert::assertNull(Applicant::findOne(['user_id' => User::findByUsername('user')->id, 'event_id' => $event->id]));
        $I->sendAjaxPostRequest($start, ['Applicant' => ['event_id' => $event->id, 'title' => 'Initial applicant']]);
        $I->seeResponseCodeIs(302);
        $draft = Applicant::findOne(['user_id' => User::findByUsername('user')->id, 'event_id' => $event->id]);
        $query = ApplicantGrade::find()->andWhere(['applicant_id' => $draft->id]);
        $count = (int) Course::find()->count() * (int) Semester::find()->count();
        Assert::assertSame($count, (int) $query->count());
        Assert::assertSame($count, (int) (clone $query)->andWhere(['grade' => null])->count());
        $I->sendAjaxPostRequest($start, ['eventId' => $event->id]);
        Assert::assertSame($count, (int) $query->count());
        Assert::assertSame(0, RegistrationDetails::completeness($draft)['sections']['grade']['filled']);
        $I->amOnRoute('/applicant-grade/index', ['id' => $draft->id, 'courseId' => $course->id]);
        $I->seeLink($course->title);
        $I->seeLink($otherCourse->title);
        $I->see($semester->title, '.enrolment-crud-grid');
        $I->see($otherSemester->title, '.enrolment-crud-grid');
        $I->dontSeeElement('.card-header a.btn-success');
        $I->dontSeeElement('.enrolment-crud-grid a.btn-info');
        $row = (clone $query)->andWhere(['course_id' => $course->id, 'semester_id' => $semester->id])->one();
        $I->amOnRoute('/applicant-grade/update', ['id' => $draft->id, 'detailId' => $row->id]);
        $I->seeElement('#applicantgrade-course_id[disabled]');
        $I->seeElement('#applicantgrade-semester_id[disabled]');
        $save = Url::to(['/applicant-grade/save', 'id' => $draft->id, 'detailId' => $row->id]);
        $input = ['expectedVersion' => $draft->verlock, 'detailVersion' => $row->verlock,
            'ApplicantGrade' => ['grade' => '0', 'course_id' => $otherCourse->id]];
        $I->sendAjaxPostRequest($save, $input);
        $row->refresh();
        Assert::assertNull($row->grade);
        Assert::assertSame((int) $course->id, (int) $row->course_id);
        unset($input['ApplicantGrade']['course_id']);
        $I->sendAjaxPostRequest($save, $input);
        $I->seeResponseCodeIs(302);
        $row->refresh();
        Assert::assertEquals(0, $row->grade);
        Assert::assertSame(1, RegistrationDetails::completeness($draft)['sections']['grade']['filled']);
        $I->sendAjaxPostRequest($save, $input);
        $I->seeResponseCodeIs(409);

        $newSemester = new Semester(['title' => 'Synthetic added semester']);
        Assert::assertTrue($newSemester->save());
        $I->amOnRoute('/applicant-grade/index', ['id' => $draft->id, 'courseId' => $course->id]);
        $I->seeElement('#registration-grade-initialize');
        Assert::assertSame($count, (int) $query->count());
        $draft->refresh();
        $initialize = Url::to(['/applicant-grade/initialize', 'id' => $draft->id, 'courseId' => $course->id]);
        $I->sendAjaxPostRequest($initialize, ['expectedVersion' => $draft->verlock]);
        $I->seeResponseCodeIs(302);
        Assert::assertSame($count + (int) Course::find()->count(), (int) $query->count());
        $row->refresh();
        Assert::assertEquals(0, $row->grade);
        $I->sendAjaxPostRequest($initialize, ['expectedVersion' => $draft->verlock]);
        $I->seeResponseCodeIs(409);
    }

    public function homeShowsTheOpenEventAndTheNextPublishedRegistration(FunctionalTester $I): void
    {
        $now = time();
        $openEnd = $now + 3600;
        $nextStart = $now + 86400;
        $events = [
            new Event([
                'title' => 'Open enrolment',
                'date_start' => gmdate('Y-m-d H:i:s', $now - 3600),
                'date_end' => gmdate('Y-m-d H:i:s', $openEnd),
                'is_open_registration' => Event::IS_OPEN_REGISTRATION_ENABLED,
            ]),
        ];
        foreach ([
            ['Later published enrolment', $nextStart + 86400, Event::IS_USING_COMINGSOON_ENABLED],
            ['Unpublished enrolment', $nextStart - 3600, Event::IS_USING_COMINGSOON_DISABLED],
            ['Next published enrolment', $nextStart, Event::IS_USING_COMINGSOON_DISABLED],
        ] as [$title, $start, $publication]) {
            $events[] = new Event([
                'title' => $title,
                'date_start' => gmdate('Y-m-d H:i:s', $start),
                'date_end' => gmdate('Y-m-d H:i:s', $start + 86400),
                'is_using_comingsoon' => $publication,
                'is_open_registration' => $start === $nextStart
                    ? Event::IS_OPEN_REGISTRATION_ENABLED
                    : Event::IS_OPEN_REGISTRATION_DISABLED,
            ]);
        }
        foreach ($events as $event) {
            Assert::assertTrue($event->save(), json_encode($event->errors));
        }
        Event::updateAll(['is_active' => Event::IS_ACTIVE_ENABLED], ['id' => $events[0]->id]);

        $I->amOnPage('/');
        $I->see('Pendaftaran sedang dibuka.', '.enrolment-schedule-open');
        $I->see('Open enrolment', '#enrolment-open-title');
        $I->seeElement('.enrolment-schedule-open time', ['datetime' => gmdate(DATE_ATOM, $openEnd)]);
        $I->see('Segera dibuka', '.enrolment-schedule-upcoming');
        $I->see('Next published enrolment', '#enrolment-upcoming-title');
        $I->seeElement('#enrolment-countdown', ['data-start' => (string) $nextStart]);
        $I->dontSee('Unpublished enrolment');
        $I->dontSee('Later published enrolment');

        Event::updateAll(['date_start' => gmdate('Y-m-d H:i:s', $now - 7200), 'date_end' => gmdate('Y-m-d H:i:s', $now - 3600)], ['id' => $events[0]->id]);
        $I->amOnPage('/');
        $I->dontSeeElement('.enrolment-schedule-open');
        $I->see('Next published enrolment', '#enrolment-upcoming-title');
    }

    public function applicantCanCompleteDraftDetailsAndUploadAPrivateDocument(FunctionalTester $I): void
    {
        $event = new Event([
            'title' => 'Synthetic detail event', 'date_start' => gmdate('Y-m-d H:i:s', time() - 60),
            'date_end' => gmdate('Y-m-d H:i:s', time() + 3600),
            'is_open_registration' => Event::IS_OPEN_REGISTRATION_ENABLED,
        ]);
        $stage = new EducationalStage(['id' => 88, 'title' => 'Synthetic school stage']);
        $semester = new Semester(['title' => 'Synthetic semester']);
        $course = new Course(['title' => 'Synthetic course']);
        $document = new Document(['title' => 'Synthetic certificate']);
        foreach ([$event, $stage, $semester, $course, $document] as $record) {
            Assert::assertTrue($record->save(), json_encode($record->errors));
        }
        Event::updateAll(['is_active' => Event::IS_ACTIVE_ENABLED], ['id' => $event->id]);
        $owner = User::findByUsername('user');
        $draft = new Applicant(['user_id' => $owner->id, 'event_id' => $event->id]);
        Assert::assertTrue($draft->save());
        LoginPage::openBy($I)->login('user', 'user');
        $I->amOnRoute('/registration/view', ['id' => $draft->id]);
        $I->seeElement('.main-sidebar');
        $I->seeLink('Almamater');

        $I->amOnRoute('/applicant-almamater/index', ['id' => $draft->id, 'level' => 'sd']);
        $I->seeElement('#registration-detail');
        $I->seeElement('#applicantalmamater-educational_stage_id[disabled]');
        $I->submitForm('#registration-detail', ['ApplicantAlmamater[title]' => 'Test school']);
        $I->seeResponseCodeIs(200);
        $I->seeElement('input[name="detailVersion"]');
        ApplicantGrade::initializeFor($draft);
        $I->amOnRoute('/applicant-grade/index', ['id' => $draft->id, 'courseId' => $course->id]);
        $grade = ApplicantGrade::findOne(['applicant_id' => $draft->id, 'course_id' => $course->id, 'semester_id' => $semester->id]);
        $I->amOnRoute('/applicant-grade/update', ['id' => $draft->id, 'detailId' => $grade->id]);
        $I->submitForm('#registration-detail', ['ApplicantGrade[grade]' => '88.50']);
        Assert::assertEquals(88.50, ApplicantGrade::findOne(['applicant_id' => $draft->id,
            'course_id' => $course->id, 'semester_id' => $semester->id])->grade);
        $I->amOnRoute('/applicant-family/index', ['id' => $draft->id, 'type' => 1]);
        $I->submitForm('#registration-detail', ['ApplicantFamily[title]' => 'Test family', 'ApplicantFamily[date_birth]' => '1985-07-21']);
        $family = ApplicantFamily::findOne(['applicant_id' => $draft->id, 'family_type' => 1]);
        Assert::assertSame('Test family', $family->title);
        Assert::assertSame('1985-07-21 12:00:00', $family->date_birth);
        $draft->refresh();
        Assert::assertSame(3, (int) $draft->verlock);

        $school = ApplicantAlmamater::findOne(['applicant_id' => $draft->id]);
        Assert::assertNull($school->date_graduation);
        $I->amOnRoute('/applicant-almamater/index', ['id' => $draft->id, 'detailId' => $school->id]);
        $I->seeElement('#registration-detail');
        $I->submitForm('#registration-detail', ['ApplicantAlmamater[title]' => '']);
        $I->see('Kolom ini wajib diisi.', '#registration-detail .alert-danger');
        $I->seeElement('#registration-detail input[name="detailVersion"][value="0"]');
        $I->seeElement('#registration-detail input[name="expectedVersion"][value="3"]');
        $I->seeInField('ApplicantAlmamater[title]', '');
        $edit = Url::to(['/registration/detail', 'id' => $draft->id, 'section' => 'school', 'detailId' => $school->id]);
        $editInput = ['expectedVersion' => 2, 'detailVersion' => 0, 'ApplicantAlmamater' => ['title' => 'Corrected school']];
        $I->sendAjaxPostRequest($edit, $editInput);
        $I->seeResponseCodeIs(409);
        $school->refresh();
        Assert::assertSame('Test school', $school->title);
        $editInput['expectedVersion'] = 3;
        $I->sendAjaxPostRequest($edit, $editInput);
        $school->refresh();
        Assert::assertSame('Corrected school', $school->title);

        $directory = sys_get_temp_dir() . '/registration-test-' . bin2hex(random_bytes(8));
        Yii::$app->params['registrationDocumentPath'] = $directory;
        try {
            $url = Url::to(['/registration/detail', 'id' => $draft->id, 'section' => 'document']);
            $input = ['expectedVersion' => 4, 'ApplicantDocument' => ['document_id' => $document->id]];
            $invalid = $I->makeUploadFile('certificate.png', 'not an image', 'image/png');
            $I->sendMultipartPost($url, $input, ['attachment' => $invalid]);
            Assert::assertNull(ApplicantDocument::findOne(['applicant_id' => $draft->id]));

            $image = imagecreatetruecolor(1, 1);
            ob_start();
            imagepng($image);
            $upload = $I->makeUploadFile('certificate.png', (string) ob_get_clean(), 'image/png');
            $I->sendMultipartPost($url, $input, ['attachment' => $upload]);
            $I->seeResponseCodeIs(200);
            $stored = ApplicantDocument::findOne(['applicant_id' => $draft->id]);
            Assert::assertInstanceOf(ApplicantDocument::class, $stored);
            Assert::assertSame(ApplicantDocument::STATUS_UPLOADED, $stored->document_status);
            Assert::assertFileExists($directory . '/' . $stored->file_name);
            $I->amOnRoute('/registration/download', ['id' => $draft->id, 'detailId' => $stored->id]);
            $I->seeResponseCodeIs(200);

            $I->amOnRoute('/applicant-document/index', ['id' => $draft->id]);
            $I->seeElement('a[aria-label="Unduh"]');
            $I->click('a.btn-info');
            $I->see('Synthetic certificate', '.enrolment-crud-detail');
            $I->seeLink('Unduh');
            $I->click('.card-header a[href*="update"]');
            $I->seeElement('#registration-detail[enctype="multipart/form-data"] input[type="file"]');
            $previous = $stored->file_name;
            $replace = Url::to(['/applicant-document/save', 'id' => $draft->id, 'detailId' => $stored->id]);
            $input['expectedVersion'] = 5;
            $input['detailVersion'] = $stored->verlock;
            ob_start();
            imagepng($image);
            $replacement = $I->makeUploadFile('replacement.png', (string) ob_get_clean(), 'image/png');
            $I->sendMultipartPost($replace, $input, ['attachment' => $replacement]);
            $stored->refresh();
            Assert::assertNotSame($previous, $stored->file_name);
            Assert::assertFileDoesNotExist($directory . '/' . $previous);
            Assert::assertFileExists($directory . '/' . $stored->file_name);
            $I->sendAjaxPostRequest(Url::to(['/user/sign-in/logout']), []);
            LoginPage::openBy($I)->login('manager', 'manager');
            $I->amOnRoute('/registration/download', ['id' => $draft->id, 'detailId' => $stored->id]);
            $I->seeResponseCodeIs(404);
        } finally {
            unset(Yii::$app->params['registrationDocumentPath']);
            FileHelper::removeDirectory($directory);
        }
    }

    public function onlyTheOwnerCanPrintARegistrationWhileItIsFinalized(FunctionalTester $I): void
    {
        $office = new Office(['title' => 'Synthetic print school']);
        $event = new Event(['title' => 'Synthetic closed intake']);
        Assert::assertTrue($office->save());
        Assert::assertTrue($event->save());
        $owner = User::findByUsername('user');
        $other = User::findByUsername('manager');
        $draft = new Applicant(['user_id' => $owner->id, 'title' => 'Print draft']);
        $final = new Applicant([
            'user_id' => $owner->id, 'office_id' => $office->id, 'event_id' => $event->id,
            'record_number' => 'PRINT-001', 'title' => 'Applicant <Print>',
            'file_name' => 'registration/portrait-print.jpg',
        ]);
        $foreign = new Applicant(['user_id' => $other->id, 'title' => 'Foreign print data']);
        $final->final_status = $foreign->final_status = Applicant::FINAL_STATUS_YES;
        $final->date_final = '2026-12-01 10:00:00';
        foreach ([$draft, $final, $foreign] as $application) {
            Assert::assertTrue($application->save(), json_encode($application->errors));
        }

        $stage = new EducationalStage(['title' => 'Synthetic print stage']);
        $document = new Document(['title' => 'Synthetic print document']);
        $course = new Course(['title' => 'Synthetic print course']);
        $semester = new Semester(['title' => 'Synthetic print semester']);
        foreach ([$stage, $document, $course, $semester] as $reference) {
            Assert::assertTrue($reference->save(), json_encode($reference->errors));
        }
        foreach ([
            new ApplicantAlmamater(['educational_stage_id' => $stage->id, 'title' => 'Synthetic previous school',
                'national_registration_number' => '0123456789']),
            new ApplicantFamily(['family_type' => 1, 'title' => 'Synthetic parent name']),
            new ApplicantGrade(['course_id' => $course->id, 'semester_id' => $semester->id, 'grade' => 0]),
            new ApplicantGrade(['course_id' => $course->id, 'semester_id' => $semester->id, 'grade' => 80]),
            new ApplicantDocument(['document_id' => $document->id, 'file_name' => 'registration/print-evidence.pdf']),
        ] as $detail) {
            $detail->applicant_id = $final->id;
            Assert::assertTrue($detail->save(), json_encode($detail->errors));
        }

        $routes = ['print-document' => 'Cetak Berkas', 'print-card' => 'Cetak Kartu'];
        foreach ($routes as $route => $label) {
            $I->amOnRoute('/registration/' . $route, ['id' => $final->id]);
            $I->seeCurrentUrlMatches('~sign-in/login~');
        }
        LoginPage::openBy($I)->login('user', 'user');
        $I->amOnRoute('/registration/view', ['id' => $draft->id]);
        foreach ($routes as $label) {
            $I->dontSeeLink($label);
        }
        foreach (array_keys($routes) as $route) {
            foreach ([$draft, $foreign] as $application) {
                $I->amOnRoute('/registration/' . $route, ['id' => $application->id]);
                $I->seeResponseCodeIs(404);
                $I->dontSee('Foreign print data');
            }
            $I->sendAjaxPostRequest(Url::to(['/registration/' . $route, 'id' => $final->id]), []);
            $I->seeResponseCodeIs(405);
        }

        $directory = sys_get_temp_dir() . '/registration-print-test-' . bin2hex(random_bytes(8));
        Yii::$app->params['registrationDocumentPath'] = $directory;
        try {
            FileHelper::createDirectory($directory . '/registration');
            Assert::assertTrue(imagejpeg(imagecreatetruecolor(215, 215), $directory . '/' . $final->file_name));
            $I->amOnRoute('/registration/view', ['id' => $final->id]);
            $I->see('Data pendaftaran yang sudah difinalisasi belum lengkap.', '.alert-warning');
            $I->dontSeeElement('#registration-completeness [aria-valuenow="100"]');
            foreach ($routes as $route => $label) {
                $I->seeLink($label);
                $I->click($label);
                $I->seeResponseCodeIs(200);
                $I->seeElement('#registration-' . $route);
                $I->see('PRINT-001', '#registration-print-identity');
                $I->see('Synthetic print school', 'header');
                $I->see('Synthetic closed intake', 'header');
                $I->seeInSource('Applicant &lt;Print&gt;');
                $I->seeElement('img[src*="applicant/portrait"]');
                $I->seeElement('#registration-print-button');
                $I->seeElement('body.registration-print-preview .main-sidebar');
                $I->seeElement('.main-sidebar a[href*="applicant/index"]');
                $I->seeInSource('window.print()');
                Assert::assertSame('private, no-store', Yii::$app->response->headers->get('Cache-Control'));
                $I->amOnRoute('/registration/view', ['id' => $final->id]);
            }

            $I->click('Cetak Berkas');
            $I->see('Synthetic previous school', 'section[aria-labelledby="print-schools"]');
            $I->see('Synthetic parent name');
            $I->see('Synthetic print semester');
            $I->see('Synthetic print course');
            $I->see(Yii::$app->formatter->asDecimal(40, 2), 'tfoot td');
            $I->see('Synthetic print document');
            $I->see('saya siap menerima segala konsekuensi');
            $I->dontSeeInSource('&lt;span class=&quot;not-set&quot;');
            $I->dontSeeInSource('registration/print-evidence.pdf');

            $I->amOnRoute('/registration/print-card', ['id' => $final->id]);
            $I->see('0123456789');
            $I->see('Verifikasi pengawas');
            $I->see('Jadwal Kegiatan PPDB TP 2024/2025');
            $I->see('Perlengkapan Peserta Tes');
            $I->see('Laptop atau smartphone');
            $I->see('Tes Akademik');
            $I->dontSee('Synthetic parent name');

            Assert::assertTrue($final->setFinalized(false, 0));
            $I->amOnRoute('/registration/view', ['id' => $final->id]);
            foreach ($routes as $label) {
                $I->dontSeeLink($label);
            }
            foreach (array_keys($routes) as $route) {
                $I->amOnRoute('/registration/' . $route, ['id' => $final->id]);
                $I->seeResponseCodeIs(404);
            }
        } finally {
            unset(Yii::$app->params['registrationDocumentPath']);
            FileHelper::removeDirectory($directory);
        }
    }

    public function schoolCompletenessIgnoresLegacyGraduationFields(FunctionalTester $I): void
    {
        $details = new RegistrationDetails('school');
        foreach (['date_graduation', 'certificate_serial_number', 'examination_serial_number', 'examination_card_number'] as $field) {
            Assert::assertNotContains($field, $details->requiredFields());
        }
        Assert::assertContains('title', $details->requiredFields());
    }

    public function incompleteDraftCanFinalizeWithoutPhoto(FunctionalTester $I): void
    {
        $event = new Event(['title' => 'Incomplete finalization event',
            'date_start' => gmdate('Y-m-d H:i:s', time() - 60),
            'date_end' => gmdate('Y-m-d H:i:s', time() + 3600),
            'is_open_registration' => Event::IS_OPEN_REGISTRATION_ENABLED]);
        Assert::assertTrue($event->save());
        Event::updateAll(['is_active' => Event::IS_ACTIVE_ENABLED], ['id' => $event->id]);
        $owner = User::findByUsername('user');
        $draft = new Applicant(['user_id' => $owner->id, 'event_id' => $event->id]);
        Assert::assertTrue($draft->save());
        $other = new Applicant(['user_id' => User::findByUsername('manager')->id, 'event_id' => $event->id]);
        Assert::assertTrue($other->save());
        LoginPage::openBy($I)->login('user', 'user');
        $progress = RegistrationDetails::completeness($draft);
        Assert::assertSame(0, $progress['percent']);
        $I->amOnRoute('/registration/view', ['id' => $draft->id]);
        $I->see('Kelengkapan data pendaftaran baru 0%', '.alert-warning');
        $I->seeElement('#registration-finalize button[data-confirm]');
        $I->dontSeeElement('#registration-finalize button[disabled]');
        $url = Url::to(['/registration/finalize', 'id' => $draft->id]);
        $I->sendAjaxPostRequest(Url::to(['/registration/finalize', 'id' => $other->id]), ['expectedVersion' => 0]);
        $I->seeResponseCodeIs(404);
        $I->sendAjaxPostRequest($url, ['expectedVersion' => 1]);
        $I->seeResponseCodeIs(409);
        Event::updateAll(['is_open_registration' => Event::IS_OPEN_REGISTRATION_DISABLED], ['id' => $event->id]);
        $I->sendAjaxPostRequest($url, ['expectedVersion' => 0]);
        $I->seeResponseCodeIs(409);
        Event::updateAll(['is_open_registration' => Event::IS_OPEN_REGISTRATION_ENABLED], ['id' => $event->id]);
        $I->sendAjaxPostRequest($url, ['expectedVersion' => 0]);
        $I->seeResponseCodeIs(302);
        $draft->refresh();
        Assert::assertTrue($draft->isFinalized());
        Assert::assertNotNull($draft->date_final);
        Assert::assertNull($draft->file_name);
        Assert::assertSame(1, (int) $draft->verlock);
        Assert::assertSame($progress, RegistrationDetails::completeness($draft));
        $I->amOnRoute('/registration/view', ['id' => $draft->id]);
        $I->see('Data pendaftaran yang sudah difinalisasi belum lengkap.', '.alert-warning');
        $I->seeElement('#registration-completeness [aria-valuenow="0"]');
        $I->dontSeeElement('#registration-finalize');
        $I->sendAjaxPostRequest($url, ['expectedVersion' => 1]);
        $I->seeResponseCodeIs(409);
        $I->sendAjaxPostRequest(Url::to(['/applicant/update', 'id' => $draft->id]), [
            'expectedVersion' => 1, 'Applicant' => ['title' => 'Late change'],
        ]);
        $I->seeResponseCodeIs(409);
    }

    public function applicantCanResumeAndFinalizeOneDraftInTheActiveEvent(FunctionalTester $I): void
    {
        $event = new Event([
            'title' => 'Synthetic registration window',
            'date_start' => gmdate('Y-m-d H:i:s', time() - 3600),
            'date_end' => gmdate('Y-m-d H:i:s', time() + 3600),
            'is_open_registration' => Event::IS_OPEN_REGISTRATION_ENABLED,
        ]);
        Assert::assertTrue($event->save(), json_encode($event->errors));
        Event::updateAll(['is_active' => Event::IS_ACTIVE_ENABLED], ['id' => $event->id]);

        $owner = User::findByUsername('user');
        $other = User::findByUsername('manager');
        $prefix = 'MBA' . (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->format('y');
        $unowned = new Applicant(['user_id' => $other->id, 'event_id' => $event->id, 'record_number' => $prefix . '00001']);
        Assert::assertTrue($unowned->save());

        $I->amOnPage('/');
        $I->see('Penerimaan Peserta Didik Baru', 'h1');
        $I->see('Synthetic registration window');
        $I->seeLink('Buat akun');
        $I->amOnRoute('registration/index');
        $I->seeCurrentUrlMatches('~user/sign-in/login~');
        LoginPage::openBy($I)->login('user', 'user');
        $I->amOnRoute('registration/index');
        $I->see('Mulai pendaftaran');
        Assert::assertNull(Applicant::findOne(['user_id' => $owner->id]));

        $start = Url::to(['/registration/start']);
        $I->sendAjaxPostRequest($start, ['eventId' => $event->id]);
        Assert::assertNull(Applicant::findOne(['user_id' => User::findByUsername('user')->id, 'event_id' => $event->id]));
        $I->sendAjaxPostRequest($start, ['Applicant' => ['event_id' => $event->id, 'title' => 'Initial applicant']]);
        $draft = Applicant::findOne(['user_id' => $owner->id, 'event_id' => $event->id]);
        Assert::assertInstanceOf(Applicant::class, $draft);
        Assert::assertSame($prefix . '00002', $draft->record_number);
        Assert::assertSame(3, (int) ApplicantFamily::find()->andWhere(['applicant_id' => $draft->id])->count());
        $I->sendAjaxPostRequest($start, ['eventId' => $event->id]);
        Assert::assertSame(3, (int) ApplicantFamily::find()->andWhere(['applicant_id' => $draft->id])->count());
        Assert::assertSame(1, (int) Applicant::find()->andWhere(['user_id' => $owner->id])->count());
        $I->amOnRoute('registration/view', ['id' => $unowned->id]);
        $I->seeResponseCodeIs(404);

        Event::updateAll(['is_open_registration' => Event::IS_OPEN_REGISTRATION_DISABLED], ['id' => $event->id]);
        $I->sendAjaxPostRequest(Url::to(['/registration/update', 'id' => $draft->id]), [
            'expectedVersion' => 0, 'Applicant' => ['title' => 'Closed registration change'],
        ]);
        $I->seeResponseCodeIs(409);
        Event::updateAll(['is_open_registration' => Event::IS_OPEN_REGISTRATION_ENABLED], ['id' => $event->id]);
        Applicant::updateAll(['record_number' => ''], ['id' => $draft->id]);

        $finalize = Url::to(['/registration/finalize', 'id' => $draft->id]);
        $I->amOnRoute('applicant/index', ['id' => $draft->id]);
        $religion = Religion::find()->one();
        if ($religion === null) {
            $religion = new Religion(['title' => 'Synthetic biodata religion']);
            Assert::assertTrue($religion->save());
        }
        $I->seeElement('#registration-draft[enctype="multipart/form-data"] input[name="portrait"]');
        $I->dontSeeElement('#registration-draft input[name="portrait"][required]');
        $I->submitForm('#registration-draft', [
            'Applicant[title]' => 'Synthetic applicant',
            'Applicant[date_birth]' => '2014-06-15',
            'Applicant[phone_number]' => '081234567890',
            'Applicant[birth_place]' => 'Test city',
            'Applicant[gender_status]' => Applicant::GENDER_STATUS_MALE,
            'Applicant[address_street]' => 'Test street',
            'Applicant[address_city]' => 'Test city',
            'Applicant[family_card_number]' => '1234567890123456',
            'Applicant[identity_number]' => '1234567890123457',
            'Applicant[religion_id]' => $religion->id,
            'Applicant[citizenship_status]' => Applicant::CITIZENSHIP_STATUS_WNI,
            'Applicant[email]' => 'synthetic@example.test',
            'Applicant[address_village]' => 'Test village',
            'Applicant[address_sub_district]' => 'Test district',
            'Applicant[address_province]' => 'Test province',
            'Applicant[height]' => 150,
            'Applicant[weight]' => 45,
            'Applicant[head_circle]' => 54,
            'Applicant[number_of_sibling]' => 0,
            'Applicant[number_of_dependent]' => 0,
            'Applicant[number_of_step_sibling]' => 0,
            'Applicant[birth_order]' => 1,
            'Applicant[child_status]' => Applicant::CHILD_STATUS_BIOLOGICAL,
            'Applicant[native_language]' => 'Indonesian',
        ]);
        $draft->refresh();
        Assert::assertSame('Synthetic applicant', $draft->title);
        Assert::assertSame(54, (int) $draft->head_circle);
        Assert::assertSame(0, (int) $draft->number_of_sibling);
        Assert::assertNull($draft->file_name);
        Assert::assertSame(1, (int) $draft->verlock);

        $I->sendAjaxPostRequest($finalize, ['expectedVersion' => 0]);
        $I->seeResponseCodeIs(409);
        $I->amOnRoute('/registration/view', ['id' => $draft->id]);
        $I->see('Kelengkapan data pendaftaran baru', '.alert-warning');
        $I->dontSeeElement('#registration-finalize button[disabled]');

        $directory = sys_get_temp_dir() . '/registration-portrait-test-' . bin2hex(random_bytes(8));
        Yii::$app->params['registrationDocumentPath'] = $directory;
        try {
            $upload = Url::to(['/applicant/update', 'id' => $draft->id]);
            $invalid = $I->makeUploadFile('portrait.png', 'Not an image', 'image/png');
            $I->sendMultipartPost($upload, ['expectedVersion' => 1, 'Applicant' => ['title' => 'Synthetic applicant']], ['portrait' => $invalid]);
            Assert::assertNull(Applicant::findOne($draft->id)->file_name);
            $image = imagecreatetruecolor(310, 250);
            ob_start();
            imagepng($image);
            $photo = $I->makeUploadFile('portrait.png', (string) ob_get_clean(), 'image/png');
            $I->sendMultipartPost($upload, ['expectedVersion' => 0, 'Applicant' => ['title' => 'Synthetic applicant']], ['portrait' => $photo]);
            $I->seeResponseCodeIs(409);
            $I->sendMultipartPost($upload, ['expectedVersion' => 1, 'Applicant' => ['title' => 'Synthetic applicant']], ['portrait' => $photo]);
            $I->seeResponseCodeIs(200);
            $draft->refresh();
            Assert::assertSame(2, (int) $draft->verlock);
            $size = getimagesize($directory . '/' . $draft->file_name);
            Assert::assertSame([215, 215, IMAGETYPE_JPEG], array_slice($size, 0, 3));
            $I->amOnRoute('/registration/portrait', ['id' => $draft->id]);
            $I->seeResponseCodeIs(200);

            $draft->refresh();
            Assert::assertFalse($draft->isFinalized());
            Assert::assertSame(2, (int) $draft->verlock);
            Assert::assertSame('', $draft->record_number);
            $progress = RegistrationDetails::completeness($draft);
            Assert::assertFalse($progress['complete']);
            Assert::assertLessThan(100, $progress['percent']);
            $I->amOnRoute('/registration/view', ['id' => $draft->id]);
            $I->seeResponseCodeIs(200);
            $I->seeElement('#registration-finalize button[type="submit"]');
            $I->dontSeeElement('#registration-finalize button[type="submit"][disabled]');
            $I->see('Kelengkapan data pendaftaran baru', '.alert-warning');

            // Prepare synthetic reference and detail records for the successful finalization.
            $stage = new EducationalStage(['title' => 'Test stage']);
            $religion = new Religion(['title' => 'Test religion']);
            $occupation = new Occupation(['title' => 'Test occupation']);
            $income = new Income(['title' => 'Test income']);
            $residence = new Residence(['title' => 'Test residence']);
            $transportation = new Transportation(['title' => 'Test transport']);
            $semester = new Semester(['title' => 'Test semester']);
            $course = new Course(['title' => 'Test course']);
            $document = new Document(['title' => 'Test document']);
            foreach ([$stage, $religion, $occupation, $income, $residence, $transportation,
                $semester, $course, $document] as $reference) {
                Assert::assertTrue($reference->save(), json_encode($reference->errors));
            }

            $address = ['address_street' => 'Test street', 'address_village' => 'Test village',
                'address_sub_district' => 'Test district', 'address_city' => 'Test city',
                'address_province' => 'Test province', 'phone_number' => '081234567890'];
            foreach (EducationalStage::PREVIOUS_SCHOOL_LEVELS as $level => $title) {
                $stage = EducationalStage::findPreviousSchoolStage($level);
                $school = ApplicantAlmamater::findOne(['applicant_id' => $draft->id, 'educational_stage_id' => $stage->id]);
                Assert::assertNotNull($school);
                $school->setAttributes($address + [
                    'title' => 'Test school ' . $level,
                    'national_school_principal_number' => '12345678', 'school_status' => 1,
                    'national_registration_number' => '1234567890', 'school_registration_number' => '1234',
                    'tuition_payer' => 3, 'study_time_length' => 6,
                    'residence_id' => $residence->id, 'transportation_id' => $transportation->id, 'distance' => 0,
                ]);
                Assert::assertTrue($school->save(), json_encode($school->errors));
                Assert::assertNull($school->date_graduation);
            }
            foreach ([1, 2] as $type) {
                $family = ApplicantFamily::findOne(['applicant_id' => $draft->id, 'family_type' => $type]);
                $family->setAttributes($address + [
                    'family_type' => $type, 'title' => 'Test parent ' . $type,
                    'identity_number' => '123456789012345' . $type, 'birth_place' => 'Test city',
                    'date_birth' => '1985-07-21 12:00:00', 'religion_id' => $religion->id,
                    'citizenship_status' => Applicant::CITIZENSHIP_STATUS_WNI,
                    'educational_stage_id' => $stage->id, 'occupation_id' => $occupation->id,
                    'income_id' => $income->id,
                ]);
                Assert::assertTrue($family->save(), json_encode($family->errors));
                Assert::assertNull($family->description);
            }
            ApplicantGrade::initializeFor($draft);
            $grades = new RegistrationDetails('grade');
            $gradeOptions = $grades->options();
            foreach (array_keys($gradeOptions['semester_id']) as $semesterId) {
                foreach (array_keys($gradeOptions['course_id']) as $courseId) {
                    $grade = ApplicantGrade::findOne(['applicant_id' => $draft->id, 'semester_id' => $semesterId, 'course_id' => $courseId]);
                    $grade->grade = '0.00';
                    Assert::assertTrue($grade->save(), json_encode($grade->errors));
                }
            }
            $documents = new RegistrationDetails('document');
            foreach (array_keys($documents->options()['document_id']) as $documentId) {
                $attachment = $documents->record($draft, null);
                $attachment->document_id = $documentId;
                $attachment->file_name = 'registration/test-document-' . $documentId . '.png';
                $attachment->document_status = ApplicantDocument::STATUS_UPLOADED;
                $attachment->quantity = 1;
                Assert::assertTrue(imagepng($image, $directory . '/' . $attachment->file_name));
                Assert::assertTrue($attachment->save(), json_encode($attachment->errors));
            }
            $progress = RegistrationDetails::completeness($draft);
            Assert::assertSame(100, $progress['percent']);
            Assert::assertTrue($progress['complete']);
            $I->amOnRoute('/registration/view', ['id' => $draft->id]);
            $I->seeElement('#registration-completeness .progress-bar.bg-success[aria-valuenow="100"]');
            $I->see('Draf', '#registration-completeness .info-box-number.text-secondary');
            $I->see('Siap difinalisasi', '.info-box');
            $I->seeNumberOfElements('#registration-completeness tbody span.text-success', 5);
            $I->seeElement('#registration-finalize[method="post"] button[data-confirm]');
            $I->seeElement('#registration-finalize button[type="submit"]');
            $I->dontSeeElement('#registration-finalize button[type="submit"][disabled]');
            $I->sendAjaxPostRequest($finalize, ['expectedVersion' => 2]);
            $draft->refresh();
            Assert::assertTrue($draft->isFinalized());
            Assert::assertSame($prefix . '00003', $draft->record_number);
            Assert::assertSame(Applicant::APPROVAL_STATUS_UNCONFIRM, $draft->approval_status);
            Assert::assertSame(3, (int) $draft->verlock);
            $I->amOnRoute('/registration/view', ['id' => $draft->id]);
            $I->see('Pendaftaran telah difinalisasi.');
            $I->dontSeeElement('#registration-finalize');
            $I->sendAjaxPostRequest($finalize, ['expectedVersion' => 3]);
            $I->seeResponseCodeIs(409);
            $I->amOnRoute('/applicant/index', ['id' => $draft->id]);
            $I->dontSeeElement('#registration-draft');
            $I->dontSeeElement('#registration-portrait');
            $I->sendAjaxPostRequest(Url::to(['/registration/update', 'id' => $draft->id]), [
                'expectedVersion' => 3, 'Applicant' => ['title' => 'Late change'],
            ]);
            $I->seeResponseCodeIs(409);

            $portraitPath = $draft->file_name;
            $I->sendMultipartPost($upload, ['expectedVersion' => 3, 'Applicant' => ['title' => 'Synthetic applicant']], ['portrait' => $photo]);
            $I->seeResponseCodeIs(409);
            foreach (array_keys(RegistrationDetails::sections()) as $section) {
                $details = new RegistrationDetails($section);
                $row = $details->rows($draft)[0];
                $I->amOnRoute('/registration/detail', ['id' => $draft->id, 'section' => $section]);
                $I->seeResponseCodeIs(200);
                $I->dontSeeElement('#registration-detail');
                $I->dontSeeElement('.card-header a.btn-success');
                $I->dontSeeElement('.enrolment-crud-grid .fa-edit');
                if ($section === 'grade') {
                    $I->amOnRoute('/applicant-grade/view', ['id' => $draft->id, 'detailId' => $row->id]);
                } elseif (!in_array($section, ['family', 'school'], true)) {
                    $I->click('.enrolment-crud-grid a.btn-info');
                }
                $I->seeElement('table.enrolment-crud-detail');
                $I->dontSeeElement('.card-header a[href*="update"]');
                $I->sendAjaxPostRequest(Url::to([
                    '/registration/detail', 'id' => $draft->id, 'section' => $section, 'detailId' => $row->id,
                ]), ['expectedVersion' => 3, 'detailVersion' => $row->verlock, $row->formName() => ['title' => 'Late change']]);
                $I->seeResponseCodeIs(409);
                Assert::assertSame((int) $row->verlock, (int) $row::findOne($row->id)->verlock);
            }
            $draft->refresh();
            Assert::assertSame(3, (int) $draft->verlock);
            Assert::assertSame('Synthetic applicant', $draft->title);
            Assert::assertSame($portraitPath, $draft->file_name);

            // Use the transition also exercised by the administrator action in the backend suite.
            Assert::assertTrue($draft->setFinalized(false, 3));
            $I->amOnRoute('/applicant/index', ['id' => $draft->id]);
            $I->seeElement('#registration-draft');
            $I->sendAjaxPostRequest(Url::to(['/registration/update', 'id' => $draft->id]), [
                'expectedVersion' => 4, 'Applicant' => ['title' => 'Edited after reopening'],
            ]);
            $I->seeResponseCodeIs(302);
            $I->sendAjaxPostRequest($finalize, ['expectedVersion' => 5]);
            $I->seeResponseCodeIs(302);
            $draft->refresh();
            Assert::assertTrue($draft->isFinalized());
            Assert::assertSame('Edited after reopening', $draft->title);
            Assert::assertSame($prefix . '00003', $draft->record_number);
            Assert::assertSame(6, (int) $draft->verlock);

            Event::updateAll(['is_open_registration' => Event::IS_OPEN_REGISTRATION_DISABLED], ['id' => $event->id]);
            $I->sendAjaxPostRequest($start, ['eventId' => $event->id]);
            $I->seeResponseCodeIs(409);
            $I->sendAjaxPostRequest(Url::to(['/user/sign-in/logout']), []);
            LoginPage::openBy($I)->login('manager', 'manager');
            $I->amOnRoute('/registration/portrait', ['id' => $draft->id]);
            $I->seeResponseCodeIs(404);
        } finally {
            unset(Yii::$app->params['registrationDocumentPath']);
            FileHelper::removeDirectory($directory);
        }
    }
}
