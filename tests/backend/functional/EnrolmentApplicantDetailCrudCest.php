<?php

namespace tests\backend\functional;

use common\models\Applicant;
use common\models\ApplicantAlmamater;
use common\models\ApplicantDocument;
use common\models\ApplicantFamily;
use common\models\ApplicantGrade;
use common\models\User;
use PHPUnit\Framework\Assert;
use tests\backend\_pages\LoginPage;
use tests\backend\FunctionalTester;
use Yii;

final class EnrolmentApplicantDetailCrudCest
{
    private const RESOURCES = [
        'applicant-almamater' => [ApplicantAlmamater::class, 'applicantAlmamater', 'date_graduation'],
        'applicant-document' => [ApplicantDocument::class, 'applicantDocument', null],
        'applicant-family' => [ApplicantFamily::class, 'applicantFamily', 'date_birth'],
        'applicant-grade' => [ApplicantGrade::class, 'applicantGrade', null],
    ];

    public function generatedScreensUseSharedLayoutAndInclusiveDateRanges(FunctionalTester $I): void
    {
        $applicant = new Applicant(['title' => 'Synthetic parent applicant']);
        Assert::assertTrue($applicant->save());
        $auth = Yii::$app->authManager;
        $administrator = $auth->getRole(User::ROLE_ADMINISTRATOR);
        $permissions = [];

        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $I->amOnRoute('applicant-almamater/index');
        $I->seeResponseCodeIs(403);

        try {
            foreach (self::RESOURCES as [$class, $prefix, $date]) {
                foreach (['index', 'view', 'create', 'update', 'delete'] as $action) {
                    $name = "$prefix.$action";
                    Assert::assertNull($auth->getPermission($name));
                    $permission = $auth->createPermission($name);
                    Assert::assertTrue($auth->add($permission));
                    $permissions[] = $permission;
                    Assert::assertTrue($auth->addChild($administrator, $permission));
                }
            }
            Yii::$app->user->setIdentity(Yii::$app->user->identity);

            foreach (self::RESOURCES as $route => [$class, $prefix, $date]) {
                $fields = ['title' => 'Synthetic detail ' . $prefix, 'applicant_id' => $applicant->id];
                $record = new $class($date === null ? $fields : $fields + [$date => '2026-08-15 16:59:59']);
                Assert::assertTrue($record->save(), json_encode($record->errors));

                $I->amOnRoute("$route/index");
                $I->seeResponseCodeIs(200);
                $I->seeElement('details summary');
                $I->seeElement('.filters select[name="' . ucfirst($prefix) . 'Search[applicant_id]"]');
                $I->see($applicant->title, 'tbody');
                $I->dontSeeElement('details[open]');
                $I->seeElement('a.btn-info .fa-eye');
                $I->seeElement('a.btn-warning .fa-edit');

                if ($date !== null) {
                    $other = new $class(['title' => 'Outside date range', $date => '2026-08-15 17:00:00']);
                    Assert::assertTrue($other->save(), json_encode($other->errors));
                    $form = ucfirst($prefix) . 'Search';
                    $I->seeElement('details input[type="date"][name="' . $form . '[' . $date . '_from]"]');
                    $I->seeElement('details input[type="date"][name="' . $form . '[' . $date . '_to]"]');
                    $I->amOnRoute("$route/index", [$form => [
                        $date . '_from' => '2026-08-15',
                        $date . '_to' => '2026-08-15',
                    ]]);
                    $I->seeResponseCodeIs(200);
                    $I->seeElement('details[open]');
                    $I->see($record->title, 'tbody');
                    $I->dontSee($other->title, 'tbody');
                }

                $I->amOnRoute("$route/create");
                $I->seeResponseCodeIs(200);
                $I->seeElement('form.enrolment-crud-form');

                $I->amOnRoute("$route/view", ['id' => $record->id]);
                $I->seeResponseCodeIs(200);
                $I->seeElement('.card-header.d-flex a.btn-primary + form.d-inline-flex button.btn-danger');
            }

            $lookup = ['attribute' => 'applicant_id', 'q' => 'Synthetic parent'];
            $I->amOnRoute('applicant-grade/lookup', $lookup);
            $I->seeResponseCodeIs(403);
            $I->amOnRoute('applicant-grade/update', ['id' => $record->id]);
            $I->seeElement('select[name="ApplicantGrade[applicant_id]"] option[selected][value="' . $applicant->id . '"]');
            $I->submitForm('form.enrolment-crud-form', ['ApplicantGrade[grade]' => '92.50', 'expectedVersion' => '0']);
            $I->seeResponseCodeIs(200);
            $record->refresh();
            Assert::assertSame('92.50', (string) $record->grade);
            Assert::assertSame((int) $applicant->id, (int) $record->applicant_id);
            $applicant->refresh();
            Assert::assertSame(1, (int) $applicant->verlock);
            Assert::assertSame(1, (int) $record->verlock);
            $I->click('Delete', 'form.d-inline-flex');
            Assert::assertNull(ApplicantGrade::findOne($record->id));
            $applicant->refresh();
            Assert::assertSame(2, (int) $applicant->verlock);

            $permission = $auth->createPermission('applicant.index');
            Assert::assertTrue($auth->add($permission));
            $permissions[] = $permission;
            Assert::assertTrue($auth->addChild($administrator, $permission));
            Yii::$app->user->setIdentity(Yii::$app->user->identity);
            $I->amOnRoute('applicant-grade/lookup', $lookup);
            $I->seeResponseCodeIs(200);
            $page = json_decode($I->grabPageSource(), true, flags: JSON_THROW_ON_ERROR);
            Assert::assertSame(['id', 'text'], array_keys($page['results'][0]));
            Assert::assertSame($applicant->title, $page['results'][0]['text']);
        } finally {
            foreach (array_reverse($permissions) as $permission) {
                $auth->remove($permission);
            }
        }
    }
}
