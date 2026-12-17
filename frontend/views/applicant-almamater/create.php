<?php

$section = Yii::t('frontend', 'Almamater');
$this->title = Yii::t('frontend', 'Create {section}', ['section' => $section]);
$this->params['breadcrumbs'] = [
    ['label' => $section, 'url' => ['index', 'id' => $applicant->id]],
    Yii::t('frontend', 'Create'),
];
?>
<?= $this->render('/registration/_context', $context) ?>
<?= $this->render('_form', compact('applicant', 'detail', 'options')) ?>
