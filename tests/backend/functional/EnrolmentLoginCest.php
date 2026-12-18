<?php

namespace tests\backend\functional;

use common\models\User;
use tests\backend\_pages\LoginPage;
use tests\backend\FunctionalTester;
use Yii;

final class EnrolmentLoginCest
{
    public function administratorCanOpenUserAndRoleListsAfterFormLogin(FunctionalTester $I): void
    {
        LoginPage::openBy($I)->login('webmaster@example.org', 'webmaster');
        $I->see('Logout', '.user-footer button');
        $this->reloadUser();
        foreach (['/timeline-event/index', '/user/index', '/rbac/rbac-auth-item/index'] as $route) {
            $I->amOnRoute($route);
            $I->seeResponseCodeIs(200);
        }
    }

    public function deactivatedAdministratorLosesAccessOnTheNextRequest(FunctionalTester $I): void
    {
        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $I->see('Logout', '.user-footer button');
        User::updateAll(['status' => User::STATUS_NOT_ACTIVE], ['username' => 'webmaster']);
        $this->checkProtectedRoutes($I);
    }

    public function regularUserCannotKeepABackendSession(FunctionalTester $I): void
    {
        LoginPage::openBy($I)->login('user', 'user');
        $I->seeResponseCodeIs(403);
        $this->checkProtectedRoutes($I);
    }

    public function inactiveAdministratorCannotSignIn(FunctionalTester $I): void
    {
        $this->checkRejectedAdministrator($I, User::STATUS_NOT_ACTIVE, 'webmaster');
    }

    public function deletedAdministratorCannotSignInByEmail(FunctionalTester $I): void
    {
        $this->checkRejectedAdministrator($I, User::STATUS_DELETED, 'webmaster@example.org');
    }

    public function headerOpensTheFrontendAndConfirmsLogoutBeforePosting(FunctionalTester $I): void
    {
        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $I->seeElement('.main-header #backend-frontend-link', [
            'href' => Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/registration/home']),
        ]);
        $I->seeElement('.user-footer button[data-toggle="modal"][data-target="#backend-logout-confirmation"]');
        $I->seeElement('#backend-logout-form button[type="button"][data-dismiss="modal"]');
        $I->seeElement('#backend-logout-form button[type="submit"]');
        $I->seeElement('#backend-logout-form', ['method' => 'post']);
        $I->amOnRoute('/sign-in/logout');
        $I->seeResponseCodeIs(405);

        $I->amOnRoute('/timeline-event/index');
        $I->submitForm('#backend-logout-form', []);
        $this->checkProtectedRoutes($I);
    }

    private function checkRejectedAdministrator(FunctionalTester $I, int $status, string $login): void
    {
        $fixture = ['username' => 'webmaster'];
        User::updateAll(['status' => $status, 'logged_at' => null], $fixture);
        $I->seeRecord(User::class, $fixture + ['status' => $status, 'logged_at' => null]);
        LoginPage::openBy($I)->login($login, 'webmaster');
        $I->seeResponseCodeIs(403);
        $I->dontSeeCookie(Yii::$app->user->identityCookie['name']);
        $this->checkProtectedRoutes($I);
        $I->seeRecord(User::class, $fixture + ['status' => $status, 'logged_at' => null]);
    }

    private function reloadUser(): void
    {
        // Restore identity from the session as a new request would, without Codeception's cached user.
        Yii::$app->set('user', Yii::$app->getComponents(true)['user']);
    }

    private function checkProtectedRoutes(FunctionalTester $I): void
    {
        $this->reloadUser();
        foreach (['/user/index', '/rbac/rbac-auth-item/index'] as $route) {
            $I->amOnRoute($route);
            $I->seeCurrentUrlMatches('~sign-in/login~');
            $I->seeElement('#login-form');
        }
    }
}
