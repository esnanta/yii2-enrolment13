<?php

use common\models\User;
use rmrevin\yii\fontawesome\FAR;
use rmrevin\yii\fontawesome\FAS;

$references = [
    ['document', 'document.index', Yii::t('backend', 'Documents')],
    ['semester', 'semester.index', Yii::t('backend', 'Semesters')],
    ['course', 'course.index', Yii::t('backend', 'Courses')],
    ['educational-stage', 'educationalStage.index', Yii::t('backend', 'Educational stages')],
    ['occupation', 'occupation.index', Yii::t('backend', 'Occupations')],
    ['income', 'income.index', Yii::t('backend', 'Income ranges')],
    ['religion', 'religion.index', Yii::t('backend', 'Religions')],
    ['residence', 'residence.index', Yii::t('backend', 'Residence types')],
    ['transportation', 'transportation.index', Yii::t('backend', 'Transportation modes')],
];

$details = [
    ['event', User::ROLE_ADMINISTRATOR, Yii::t('backend', 'Registration events')],
    ['applicant', User::ROLE_ADMINISTRATOR, Yii::t('backend', 'Applicants')],
    ['applicant-almamater', 'applicantAlmamater.index', Yii::t('backend', 'Previous schools')],
    ['applicant-document', 'applicantDocument.index', Yii::t('backend', 'Documents')],
    ['applicant-family', 'applicantFamily.index', Yii::t('backend', 'Family')],
    ['applicant-grade', 'applicantGrade.index', Yii::t('backend', 'Grades')],
    ['applicant-report', User::ROLE_ADMINISTRATOR, Yii::t('backend', 'Applicant report')],
];

$visibleItems = static function (array $links): array {
    $items = [];
    foreach ($links as [$controller, $permission, $label]) {
        if (Yii::$app->user->can($permission)) {
            $items[] = [
                'label' => $label,
                'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                'url' => ["/$controller/index"],
                'active' => Yii::$app->controller?->uniqueId === $controller,
            ];
        }
    }
    return $items;
};

$menu = [];
$showRegistrationOnDashboard = Yii::$app->controller?->uniqueId === 'dashboard'
    && Yii::$app->user->can(User::ROLE_ADMINISTRATOR);
foreach ([
    [Yii::t('backend', 'Registration'), 'clipboard-list', $details, $showRegistrationOnDashboard],
    [Yii::t('backend', 'Master data'), 'database', $references, false],
] as [$label, $icon, $links, $expanded]) {
    $items = $visibleItems($links);
    if ($items !== []) {
        $menu[] = [
            'label' => $label,
            'url' => '#',
            'icon' => FAS::icon($icon, ['class' => ['nav-icon']]),
            'options' => ['class' => 'nav-item has-treeview' . ($expanded ? ' menu-open' : '')],
            'items' => $items,
        ];
    }
}

if ($menu !== []) {
    array_unshift($menu, [
        'label' => Yii::t('backend', 'Enrolment'),
        'options' => ['class' => 'nav-header'],
    ]);
}

if (Yii::$app->user->can('loginToBackend')) {
    array_unshift($menu, [
        'label' => Yii::t('backend', 'Dashboard'),
        'url' => ['/dashboard/index'],
        'icon' => FAS::icon('tachometer-alt', ['class' => ['nav-icon']]),
        'active' => Yii::$app->controller?->uniqueId === 'dashboard',
    ], [
        'label' => Yii::t('backend', 'My profile'),
        'url' => ['/user-profile/index'],
        'icon' => FAS::icon('user-circle', ['class' => ['nav-icon']]),
        'active' => Yii::$app->controller?->uniqueId === 'user-profile',
    ]);
}

return $menu;
