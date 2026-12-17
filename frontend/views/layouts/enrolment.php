<?php

use common\assets\AdminLte;
use common\models\User;
use rmrevin\yii\fontawesome\FAS;
use yii\bootstrap4\Alert;
use yii\helpers\Html;
use yii\web\YiiAsset;

AdminLte::register($this);
YiiAsset::register($this);
$guest = Yii::$app->user->isGuest;
$links = [
    [Yii::t('frontend', 'Home'), ['/registration/home'], 'home', 'registration/home'],
];
if ($guest) {
    $links[] = [Yii::t('frontend', 'Login'), ['/user/sign-in/login'], 'sign-in-alt', 'user/sign-in/login'];
    $links[] = [Yii::t('frontend', 'Signup'), ['/user/sign-in/signup'], 'user-plus', 'user/sign-in/signup'];
} else {
    $links[] = [Yii::t('frontend', 'Profile'), ['/user/default/index'], 'user-circle', 'user/default/index'];
    $links[] = [Yii::t('frontend', 'Registration'), ['/registration/index'], 'clipboard-list', 'registration'];
}
$showBackend = !$guest && Yii::$app->user->can(User::ROLE_ADMINISTRATOR);
$route = Yii::$app->controller->route;

$this->beginPage();
?>
<!DOCTYPE html>
<html lang="<?= Html::encode(Yii::$app->language) ?>">
<head>
    <meta charset="<?= Html::encode(Yii::$app->charset) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head(); ?>
</head>
<body class="hold-transition sidebar-mini">
<?php $this->beginBody(); ?>
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <?= Html::a(FAS::icon('bars'), '#', [
                    'class' => 'nav-link', 'data-widget' => 'pushmenu', 'role' => 'button',
                    'aria-label' => Yii::t('frontend', 'Toggle navigation'),
                ]) ?>
            </li>
        </ul>
        <?php if ($showBackend): ?>
            <?= Html::a(
                FAS::icon('external-link-alt', ['class' => 'mr-2', 'aria-hidden' => 'true'])
                    . Html::encode(Yii::t('frontend', 'Backend')),
                Yii::$app->urlManagerBackend->createAbsoluteUrl(['/dashboard/index']),
                ['class' => 'btn btn-outline-primary btn-sm ml-auto'],
            ) ?>
        <?php endif; ?>
    </nav>
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <?= Html::a(Yii::t('frontend', 'Student admissions'), ['/registration/home'], ['class' => 'brand-link text-center']) ?>
        <div class="sidebar">
            <nav class="mt-2" aria-label="<?= Html::encode(Yii::t('frontend', 'Main navigation')) ?>">
                <ul class="nav nav-pills nav-sidebar flex-column">
                    <?php foreach ($links as [$label, $url, $icon, $activeRoute]): ?>
                        <li class="nav-item"><?= Html::a(
                            FAS::icon($icon, ['class' => 'nav-icon']) . Html::tag('p', Html::encode($label)),
                            $url,
                            ['class' => ['nav-link', ($route === $activeRoute
                                || ($activeRoute === 'registration' && str_starts_with($route, 'registration/') && $route !== 'registration/home')) ? 'active' : null]],
                        ) ?></li>
                    <?php endforeach; ?>
                    <?php if (!$guest): ?>
                        <li class="nav-item"><?= Html::button(
                            FAS::icon('sign-out-alt', ['class' => 'nav-icon'])
                                . Html::tag('span', Html::encode(Yii::t('frontend', 'Logout'))),
                            [
                                'class' => 'btn nav-link text-left w-100',
                                'data-toggle' => 'modal',
                                'data-target' => '#frontend-logout-confirmation',
                            ],
                        ) ?></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </aside>
    <main class="content-wrapper" style="min-height: calc(100vh - 57px)">
        <div class="content pt-3">
            <div class="container-fluid">
                <?php if (($alert = Yii::$app->session->getFlash('alert')) !== null): ?>
                    <?= Alert::widget($alert) ?>
                <?php endif; ?>
                <?= $content ?>
            </div>
        </div>
    </main>
</div>
<?php if (!$guest): ?>
    <?= $this->render('@common/views/_logoutConfirmation.php', [
        'idPrefix' => 'frontend-logout',
        'logoutRoute' => ['/user/sign-in/logout'],
    ]) ?>
<?php endif; ?>
<?php $this->endBody(); ?>
</body>
</html>
<?php $this->endPage(); ?>
