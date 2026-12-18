<?php

use tests\frontend\FunctionalTester;

/* @var $scenario Codeception\Scenario */

$I = new FunctionalTester($scenario);
$I->wantTo('ensure that home page works');
$I->amOnPage(Yii::$app->homeUrl);
$I->seeResponseCodeIs(200);
$I->see('New student admissions', 'h1');
$I->seeLink('Login');
$I->seeLink('Signup');
$I->amOnRoute('/page/view', ['slug' => 'about']);
$I->seeResponseCodeIs(200);
$I->see('Lorem ipsum');
