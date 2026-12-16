<?php

namespace tests\frontend\functional;

use common\models\Applicant;
use common\models\Event;
use common\models\User;
use DateTimeImmutable;
use DateTimeZone;
use PHPUnit\Framework\Assert;
use tests\frontend\_pages\LoginPage;
use tests\frontend\FunctionalTester;
use yii\helpers\Url;

final class EnrolmentRegistrationCest
{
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
        $draft = Applicant::findOne(['user_id' => $owner->id, 'event_id' => $event->id]);
        Assert::assertInstanceOf(Applicant::class, $draft);
        $I->sendAjaxPostRequest($start, ['eventId' => $event->id]);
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
        $I->sendAjaxPostRequest($finalize, ['expectedVersion' => 0]);
        Assert::assertFalse(Applicant::findOne($draft->id)->isFinalized());
        $I->amOnRoute('registration/view', ['id' => $draft->id]);
        $I->submitForm('#registration-draft', [
            'Applicant[title]' => 'Synthetic applicant',
            'Applicant[date_birth]' => '2014-06-15',
            'Applicant[phone_number]' => '081234567890',
        ]);
        $draft->refresh();
        Assert::assertSame('Synthetic applicant', $draft->title);
        Assert::assertSame(1, (int) $draft->verlock);

        $I->sendAjaxPostRequest($finalize, ['expectedVersion' => 0]);
        $I->seeResponseCodeIs(409);
        $I->sendAjaxPostRequest($finalize, ['expectedVersion' => 1]);
        $draft->refresh();
        Assert::assertTrue($draft->isFinalized());
        Assert::assertSame($prefix . '00002', $draft->record_number);
        Assert::assertSame(Applicant::APPROVAL_STATUS_UNCONFIRM, $draft->approval_status);
        Assert::assertSame(2, (int) $draft->verlock);
        $I->amOnRoute('registration/view', ['id' => $draft->id]);
        $I->see('Pendaftaran telah difinalisasi.');
        $I->dontSeeElement('#registration-draft');
        $I->sendAjaxPostRequest(Url::to(['/registration/update', 'id' => $draft->id]), [
            'expectedVersion' => 2, 'Applicant' => ['title' => 'Late change'],
        ]);
        $I->seeResponseCodeIs(409);

        Event::updateAll(['is_open_registration' => Event::IS_OPEN_REGISTRATION_DISABLED], ['id' => $event->id]);
        $I->sendAjaxPostRequest($start, ['eventId' => $event->id]);
        $I->seeResponseCodeIs(409);
    }
}
