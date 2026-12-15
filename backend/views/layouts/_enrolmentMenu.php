<?php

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

$items = [];
foreach ($references as [$controller, $permission, $label]) {
    if (Yii::$app->user->can($permission)) {
        $items[] = [
            'label' => $label,
            'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
            'url' => ["/$controller/index"],
            'active' => Yii::$app->controller?->uniqueId === $controller,
        ];
    }
}

if ($items === []) {
    return [];
}

return [
    [
        'label' => Yii::t('backend', 'Enrolment'),
        'options' => ['class' => 'nav-header'],
    ],
    [
        'label' => Yii::t('backend', 'Master data'),
        'url' => '#',
        'icon' => FAS::icon('database', ['class' => ['nav-icon']]),
        'options' => ['class' => 'nav-item has-treeview'],
        'items' => $items,
    ],
];
