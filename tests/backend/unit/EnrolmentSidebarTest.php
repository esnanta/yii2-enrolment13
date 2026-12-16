<?php

namespace tests\backend\unit;

use Codeception\Test\Unit;
use common\models\User as Identity;
use Yii;
use yii\web\Controller;
use yii\web\User;

final class EnrolmentSidebarTest extends Unit
{
    public function testBackendMessagesFollowTheSelectedLanguage(): void
    {
        $language = Yii::$app->language;
        try {
            Yii::$app->language = 'id-ID';
            $this->assertSame('Event pendaftaran', Yii::t('backend', 'Registration events'));
            $this->assertSame('Aturan RBAC', Yii::t('backend', 'RBAC Rules'));
            $this->assertSame('Data berhasil disimpan.', Yii::t('backend', 'Data saved successfully.'));
            $this->assertSame('Halo, Tester', Yii::t('backend', 'Hello, {username}', ['username' => 'Tester']));

            Yii::$app->language = 'en-US';
            $this->assertSame('Registration events', Yii::t('backend', 'Registration events'));
            $this->assertSame('RBAC Rules', Yii::t('backend', 'RBAC Rules'));
            $this->assertSame('Data saved successfully.', Yii::t('backend', 'Data saved successfully.'));
        } finally {
            Yii::$app->language = $language;
        }
    }

    public function testSidebarFiltersRoutesAndKeepsTheCurrentReferenceActive(): void
    {
        $originalUser = Yii::$app->getComponents()['user'];
        $originalController = Yii::$app->controller;
        $user = new class (['identityClass' => Identity::class, 'enableSession' => false]) extends User {
            public array $allowed = [];

            public function can($permissionName, $params = [], $allowCaching = true)
            {
                return in_array($permissionName, $this->allowed, true);
            }
        };

        Yii::$app->set('user', $user);
        try {
            $partial = Yii::getAlias('@backend/views/layouts/_enrolmentMenu.php');
            $this->assertSame([], require $partial);

            $user->allowed = ['religion.index', 'educationalStage.index', 'course.update'];
            Yii::$app->controller = new Controller('educational-stage', Yii::$app);
            $group = (require $partial)[1];
            $this->assertSame([
                ['/educational-stage/index'],
                ['/religion/index'],
            ], array_column($group['items'], 'url'));
            $this->assertSame([true, false], array_column($group['items'], 'active'));

            $user->allowed = ['applicantFamily.index', 'applicantDocument.view'];
            Yii::$app->controller = new Controller('applicant-family', Yii::$app);
            $group = (require $partial)[1];
            $this->assertSame([['/applicant-family/index']], array_column($group['items'], 'url'));
            $this->assertSame([true], array_column($group['items'], 'active'));

            $user->allowed = ['loginToBackend', 'administrator', 'applicantFamily.index', 'applicantGrade.index'];
            Yii::$app->controller = new Controller('dashboard', Yii::$app);
            $this->assertStringContainsString('menu-open', (require $partial)[3]['options']['class']);

            Yii::$app->controller = new Controller('event', Yii::$app);
            $menu = require $partial;
            $this->assertSame(['/dashboard/index'], $menu[0]['url']);
            $this->assertSame(Yii::t('backend', 'Registration'), $menu[3]['label']);
            $this->assertSame([
                ['/event/index'],
                ['/applicant/index'],
                ['/applicant-family/index'],
                ['/applicant-grade/index'],
                ['/applicant-report/index'],
            ], array_column($menu[3]['items'], 'url'));
            $this->assertSame([true, false, false, false, false], array_column($menu[3]['items'], 'active'));
        } finally {
            Yii::$app->controller = $originalController;
            Yii::$app->set('user', $originalUser);
        }
    }
}
