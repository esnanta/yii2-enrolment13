<?php

namespace tests\backend\functional;

use common\components\filesystem\LocalFlysystemBuilder;
use common\models\UserProfile;
use PHPUnit\Framework\Assert;
use tests\backend\_pages\LoginPage;
use tests\backend\FunctionalTester;
use trntv\filekit\Storage;
use Yii;
use yii\helpers\FileHelper;
use yii\helpers\Url;

final class EnrolmentUserProfileCest
{
    public function managerCanEditOnlyTheirOwnProfile(FunctionalTester $I): void
    {
        $I->amOnRoute('user-profile/index');
        $I->seeCurrentUrlMatches('~sign-in/login~');
        LoginPage::openBy($I)->login('manager', 'manager');
        $I->seeElement('a.nav-link[href$="/user-profile/index"]');
        $I->click('a.nav-link[href$="/user-profile/index"]');
        $I->seeResponseCodeIs(200);
        $I->see('Edit profile', 'h1');
        $I->seeElement('input[name="UserProfile[firstname]"]');
        $admin = UserProfile::findOne(1)->getAttributes();
        $managerId = (int) Yii::$app->user->id;

        $I->submitForm('form[action$="/user-profile/index"]', [
            'UserProfile[firstname]' => 'Profile fixture',
            'UserProfile[middlename]' => 'Middle',
            'UserProfile[lastname]' => 'Manager',
            'UserProfile[locale]' => 'en-US',
            'UserProfile[gender]' => (string) UserProfile::GENDER_FEMALE,
        ]);
        $I->seeResponseCodeIs(200);
        $I->seeInField('UserProfile[firstname]', 'Profile fixture');
        $manager = UserProfile::findOne($managerId);
        Assert::assertSame('Middle', $manager->middlename);
        Assert::assertSame('Manager', $manager->lastname);
        Assert::assertSame('en-US', $manager->locale);
        Assert::assertSame(UserProfile::GENDER_FEMALE, (int) $manager->gender);

        $I->sendAjaxPostRequest(Url::to(['/user-profile/index', 'id' => 1]), ['UserProfile' => [
            'user_id' => 1,
            'firstname' => 'Own profile only',
            'locale' => 'en-US',
            'avatar_path' => 'unexpected.png',
            'avatar_base_url' => 'https://example.test',
        ]]);
        $manager->refresh();
        Assert::assertSame('Own profile only', $manager->firstname);
        Assert::assertNull($manager->avatar_path);
        Assert::assertSame($admin, UserProfile::findOne(1)->getAttributes());

        $I->sendAjaxPostRequest(Url::to(['/user-profile/index']), ['UserProfile' => [
            'firstname' => 'Invalid locale update',
            'locale' => 'invalid',
        ]]);
        $I->seeResponseCodeIs(200);
        $manager->refresh();
        Assert::assertSame('Own profile only', $manager->firstname);
        Assert::assertSame('en-US', $manager->locale);
    }

    public function administratorCanSaveAnAvatarFromTheirOwnUpload(FunctionalTester $I): void
    {
        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $root = sys_get_temp_dir() . '/enrolment-profile-' . bin2hex(random_bytes(8));
        FileHelper::createDirectory($root);
        $original = Yii::$app->getComponents()['fileStorage'];
        Yii::$app->set('fileStorage', [
            'class' => Storage::class,
            'baseUrl' => 'https://example.test/avatar',
            'filesystem' => ['class' => LocalFlysystemBuilder::class, 'path' => $root],
        ]);
        try {
            $profileUrl = Url::to(['/user-profile/index']);
            $I->sendAjaxPostRequest($profileUrl, ['UserProfile' => [
                'locale' => 'en-US',
                'picture' => ['path' => 'unowned.png'],
            ]]);
            $I->seeResponseCodeIs(400);
            Assert::assertNull(UserProfile::findOne(1)->avatar_path);

            $uploadUrl = Url::to(['/user-profile/avatar-upload']);
            $I->amOnPage($uploadUrl);
            $I->seeResponseCodeIs(405);
            $image = imagecreatetruecolor(1, 1);
            ob_start();
            imagepng($image);
            $png = (string) ob_get_clean();
            $file = $I->makeUploadFile('avatar.png', $png, 'image/png');
            $I->sendMultipartPost($uploadUrl, [], ['file' => $file]);
            $I->seeResponseCodeIs(200);
            $upload = json_decode($I->grabPageSource(), true, flags: JSON_THROW_ON_ERROR);
            $path = $upload['files'][0]['path'] ?? null;
            Assert::assertNotEmpty($path);
            Assert::assertFileExists($root . '/' . $path);

            $I->sendAjaxPostRequest($profileUrl, ['UserProfile' => [
                'locale' => 'en-US',
                'picture' => ['path' => $path, 'base_url' => 'https://unexpected.example.test'],
            ]]);
            $profile = UserProfile::findOne(1);
            Assert::assertSame($path, $profile->avatar_path);
            Assert::assertSame('https://example.test/avatar', $profile->avatar_base_url);
        } finally {
            Yii::$app->set('fileStorage', $original);
            FileHelper::removeDirectory($root);
        }
    }
}
