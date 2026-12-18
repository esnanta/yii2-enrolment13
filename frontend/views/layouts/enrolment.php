<?php

use common\assets\AdminLte;
use common\models\ApplicantFamily;
use common\models\EducationalStage;
use frontend\controllers\RegistrationBaseController;
use frontend\models\RegistrationNavigation;
use rmrevin\yii\fontawesome\FAS;
use yii\bootstrap4\Alert;
use yii\bootstrap4\Breadcrumbs;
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
}
$showBackend = $this->params['showBackend'] ?? false;
$route = Yii::$app->controller->route;
$controller = Yii::$app->controller->uniqueId;
$items = RegistrationNavigation::links($this->params['registrationId'] ?? null);
$gradeCourses = $items['grade'][2] ?? [];
$active = match ($controller) {
    'registration' => $route === 'registration/home' ? null : 'summary',
    'applicant' => 'applicant',
    default => array_search($controller, RegistrationNavigation::DETAILS, true),
};

$breadcrumbs = Yii::$app->controller instanceof RegistrationBaseController
    ? ($this->params['breadcrumbs'] ?? []) : [];
if ($breadcrumbs) {
    $this->registerCssFile('@web/css/registration.css', ['depends' => AdminLte::class]);
    array_unshift($breadcrumbs, [
        'label' => Yii::t('frontend', 'Registration'),
        'url' => $items['summary'][1],
    ]);
}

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
<body class="hold-transition sidebar-mini<?= !empty($this->params['printPreview']) ? ' registration-print-preview' : '' ?>">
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
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">
                    <?php foreach ($links as [$label, $url, $icon, $activeRoute]): ?>
                        <li class="nav-item"><?= Html::a(
                            FAS::icon($icon, ['class' => 'nav-icon']) . Html::tag('p', Html::encode($label)),
                            $url,
                            ['class' => ['nav-link', $route === $activeRoute ? 'active' : null]],
                        ) ?></li>
                    <?php endforeach; ?>
                    <?php if (!$guest): ?>
                        <li class="nav-item has-treeview<?= $active ? ' menu-open' : '' ?>">
                            <a href="#" class="nav-link<?= $active ? ' active' : '' ?>">
                                <?= FAS::icon('clipboard-list', ['class' => 'nav-icon']) ?>
                                <p><?= Html::encode(Yii::t('frontend', 'Registration')) ?>
                                    <?= FAS::icon('angle-left', ['class' => 'right']) ?>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <?php foreach ($items as $key => [$label, $url]): ?>
                                    <?php if ($key === 'grade' && $url !== null && $gradeCourses): ?>
                                        <li class="nav-item has-treeview<?= $active === 'grade' ? ' menu-open' : '' ?>">
                                            <a href="#" class="nav-link<?= $active === 'grade' ? ' active' : '' ?>">
                                                <?= FAS::icon('circle', ['class' => 'nav-icon']) ?>
                                                <p><?= Html::encode($label) ?><?= FAS::icon('angle-left', ['class' => 'right']) ?></p>
                                            </a>
                                            <ul class="nav nav-treeview pl-3">
                                                <?php foreach ($gradeCourses as $courseId => $courseTitle): ?>
                                                    <li class="nav-item"><?= Html::a(
                                                        FAS::icon('circle', ['class' => 'nav-icon']) . Html::tag('p', Html::encode($courseTitle)),
                                                        $url + ['courseId' => $courseId],
                                                        ['class' => ['nav-link', $active === 'grade' && ($this->params['gradeCourseId'] ?? null) === (int) $courseId ? 'active' : null]],
                                                    ) ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </li>
                                        <?php continue; ?>
                                    <?php endif; ?>
                                    <?php if ($key === 'school' && $url !== null): ?>
                                        <li class="nav-item has-treeview<?= $active === 'school' ? ' menu-open' : '' ?>">
                                            <a href="#" class="nav-link<?= $active === 'school' ? ' active' : '' ?>">
                                                <?= FAS::icon('circle', ['class' => 'nav-icon']) ?>
                                                <p><?= Html::encode($label) ?><?= FAS::icon('angle-left', ['class' => 'right']) ?></p>
                                            </a>
                                            <ul class="nav nav-treeview pl-3">
                                                <?php foreach (EducationalStage::PREVIOUS_SCHOOL_LEVELS as $level => $schoolTitle): ?>
                                                    <li class="nav-item"><?= Html::a(
                                                        FAS::icon('circle', ['class' => 'nav-icon']) . Html::tag('p', Html::encode($schoolTitle)),
                                                        $url + ['level' => $level],
                                                        ['class' => ['nav-link', $active === 'school' && ($this->params['schoolLevel'] ?? null) === $level ? 'active' : null]],
                                                    ) ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </li>
                                        <?php continue; ?>
                                    <?php endif; ?>
                                    <?php if ($key === 'family' && $url !== null): ?>
                                        <li class="nav-item has-treeview<?= $active === 'family' ? ' menu-open' : '' ?>">
                                            <a href="#" class="nav-link<?= $active === 'family' ? ' active' : '' ?>">
                                                <?= FAS::icon('circle', ['class' => 'nav-icon']) ?>
                                                <p><?= Html::encode($label) ?><?= FAS::icon('angle-left', ['class' => 'right']) ?></p>
                                            </a>
                                            <ul class="nav nav-treeview pl-3">
                                                <?php foreach (array_combine(ApplicantFamily::FAMILY_TYPES, ['Father', 'Mother', 'Guardian']) as $type => $relationship): ?>
                                                    <li class="nav-item"><?= Html::a(
                                                        FAS::icon('circle', ['class' => 'nav-icon']) . Html::tag('p', Html::encode(Yii::t('frontend', $relationship))),
                                                        $url + ['type' => $type],
                                                        ['class' => ['nav-link', $active === 'family' && ($this->params['familyType'] ?? null) === $type ? 'active' : null]],
                                                    ) ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </li>
                                        <?php continue; ?>
                                    <?php endif; ?>
                                    <li class="nav-item">
                                        <?php $caption = FAS::icon('circle', ['class' => 'nav-icon'])
                                            . Html::tag('p', Html::encode($label)); ?>
                                        <?php if ($url === null): ?>
                                            <span class="nav-link disabled" aria-disabled="true"><?= $caption ?></span>
                                        <?php else: ?>
                                            <?= Html::a($caption, $url, [
                                                'class' => ['nav-link', $active === $key ? 'active' : null],
                                                'aria-current' => $active === $key ? 'page' : null,
                                            ]) ?>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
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
        <?php if ($breadcrumbs): ?>
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2 align-items-center">
                        <div class="col-sm-6"><h1 class="m-0 text-dark"><?= Html::encode($this->title) ?></h1></div>
                        <div class="col-sm-6">
                            <?= Breadcrumbs::widget([
                                'homeLink' => false,
                                'links' => $breadcrumbs,
                                'options' => ['class' => 'breadcrumb float-sm-right'],
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <div class="content<?= $breadcrumbs ? '' : ' pt-3' ?>">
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
