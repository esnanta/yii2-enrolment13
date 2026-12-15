<?php

namespace tests\backend\functional;

use common\base\BaseActiveRecord;
use common\models\Religion;
use RuntimeException;
use PHPUnit\Framework\Assert;
use tests\backend\_pages\LoginPage;
use tests\backend\FunctionalTester;
use Yii;
use yii\base\Event;

final class EnrolmentMasterCrudCest
{
    private const RESOURCES = [
        'document' => 'Document', 'semester' => 'Semester', 'course' => 'Course',
        'educational-stage' => 'EducationalStage', 'occupation' => 'Occupation', 'income' => 'Income',
        'religion' => 'Religion', 'residence' => 'Residence', 'transportation' => 'Transportation',
    ];

    public function _before(FunctionalTester $I): void
    {
        // The suite replaces starter-kit RBAC fixtures before running the Cest.
        require_once Yii::getAlias('@common/migrations/project/rbac/m261215_120000_grant_reference_crud_permissions.php');
        if (!Yii::$app->authManager->getPermission('religion.index')) {
            (new \m261215_120000_grant_reference_crud_permissions())->up();
        }
    }

    public function administratorCanManageAllNineTypes(FunctionalTester $I): void
    {
        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $I->see('Master data');
        foreach (self::RESOURCES as $route => $name) {
            $class = 'common\\models\\' . $name;
            $title = 'CRUD fixture ' . $name;
            $I->amOnRoute("$route/create");
            $I->submitForm('form.enrolment-crud-form', ["{$name}[title]" => $title]);
            $record = $class::findOne(['title' => $title]);
            Assert::assertInstanceOf(BaseActiveRecord::class, $record);
            Assert::assertSame(0, (int) $record->verlock);
            if ($route === 'semester') {
                $I->amOnRoute('semester/index');
                $I->seeElement('details summary');
                $I->dontSeeElement('details[open]');
                $I->seeElement('a.btn-info .fa-eye');
                $I->seeElement('a.btn-warning .fa-edit');
            }
            $I->amOnRoute("$route/view", ['id' => $record->id]);
            $I->seeResponseCodeIs(200);
            $I->see($title);
            $I->seeElement('.card-header.d-flex a.btn-primary + form.d-inline-flex button.btn-danger');

            $I->amOnRoute("$route/update", ['id' => $record->id]);
            $I->submitForm('form.enrolment-crud-form', ["{$name}[title]" => "$title updated", 'expectedVersion' => '0']);
            $record->refresh();
            Assert::assertSame("$title updated", $record->title);
            Assert::assertSame(1, (int) $record->verlock);

            $I->amOnRoute("$route/update", ['id' => $record->id]);
            $I->submitForm('form.enrolment-crud-form', ["{$name}[title]" => 'Stale write', 'expectedVersion' => '0']);
            $I->seeResponseCodeIs(409);
            $record->refresh();
            Assert::assertSame("$title updated", $record->title);

            $I->amOnRoute("$route/view", ['id' => $record->id]);
            $I->click('Delete', 'form');
            Assert::assertNull($class::findOne($record->id));
            $removed = $class::find()->withDeleted()->byId($record->id)->one();
            Assert::assertSame(1, (int) $removed->is_deleted);
            Assert::assertSame(2, (int) $removed->verlock);
        }
    }

    public function managerCanReadButCannotChangeReferenceData(FunctionalTester $I): void
    {
        $record = new Religion(['title' => 'Manager read fixture']);
        if (!$record->save()) {
            throw new RuntimeException('Could not create the test reference record.');
        }
        LoginPage::openBy($I)->login('manager', 'manager');
        $I->see('Master data');
        foreach (array_keys(self::RESOURCES) as $route) {
            $I->amOnRoute("$route/index");
            $I->seeResponseCodeIs(200);
            $I->amOnRoute("$route/create");
            $I->seeResponseCodeIs(403);
        }
        $I->amOnRoute('religion/view', ['id' => $record->id]);
        $I->seeResponseCodeIs(200);
        $I->see($record->title);
        $I->dontSee('Update', 'a.btn-primary');
        $I->dontSee('Delete', 'button.btn-danger');
        $I->amOnRoute('religion/update', ['id' => $record->id]);
        $I->seeResponseCodeIs(403);
        $I->sendAjaxPostRequest(\yii\helpers\Url::to(['religion/delete', 'id' => $record->id]), ['expectedVersion' => 0]);
        $I->seeResponseCodeIs(403);
        Assert::assertNotNull(Religion::findOne($record->id));
    }

    public function changedSubmissionCannotOverwriteAWriteAfterRecordLoad(FunctionalTester $I): void
    {
        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $record = new Religion(['title' => 'Concurrent update fixture']);
        Assert::assertTrue($record->save());
        $actor = (int) Yii::$app->user->id;
        $I->amOnRoute('religion/update', ['id' => $record->id]);
        $I->submitForm('form.enrolment-crud-form', ['Religion[title]' => $record->title, 'expectedVersion' => '0']);
        $I->seeResponseCodeIs(200);
        $record->refresh();
        Assert::assertSame(0, (int) $record->verlock);
        Assert::assertNull($record->updated_by);

        $I->amOnRoute('religion/update', ['id' => $record->id]);
        $writeAfterLoad = static function ($event) use ($record, $actor): void {
            if ($event->sender->id === $record->id && Yii::$app->request->isPost) {
                Religion::updateAll([
                    'title' => 'Changed after load',
                    'verlock' => 1,
                    'updated_at' => gmdate('Y-m-d H:i:s'),
                    'updated_by' => $actor,
                ], ['id' => $record->id, 'verlock' => 0]);
            }
        };
        Event::on(Religion::class, Religion::EVENT_AFTER_FIND, $writeAfterLoad);
        try {
            $I->submitForm('form.enrolment-crud-form', ['Religion[title]' => 'Stale form change', 'expectedVersion' => '0']);
            $I->seeResponseCodeIs(409);
        } finally {
            Event::off(Religion::class, Religion::EVENT_AFTER_FIND, $writeAfterLoad);
        }
        $record->refresh();
        Assert::assertSame('Changed after load', $record->title);
        Assert::assertSame(1, (int) $record->verlock);
        Assert::assertSame($actor, (int) $record->updated_by);
    }

    public function regularUserCannotOpenMasterCrud(FunctionalTester $I): void
    {
        LoginPage::openBy($I)->login('user', 'user');
        $I->seeResponseCodeIs(403);
        Yii::$app->set('user', Yii::$app->getComponents(true)['user']);
        $I->amOnRoute('religion/index');
        $I->seeCurrentUrlMatches('~sign-in/login~');
        $I->dontSee('Master data');
    }
}
