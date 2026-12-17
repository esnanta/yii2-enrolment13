<?php

use tests\frontend\AcceptanceTester;

/* @var $scenario Codeception\Scenario */

$I = new AcceptanceTester($scenario);
$I->wantTo('ensure that home page works');
$I->amOnPage(Yii::$app->homeUrl);
$I->seeResponseCodeIs(200);
$I->see('New student admissions', 'h1');
$I->seeLink('Login');
$I->click('.main-sidebar a[href$="/user/sign-in/signup"]');
$I->seeResponseCodeIs(200);
$I->see('Sign up', 'h1');
