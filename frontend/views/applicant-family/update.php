<?php

$section = $options['family_type'][$detail->family_type] ?? Yii::t('frontend', 'Family');
$this->title = Yii::t('frontend', 'Update {section}', ['section' => $section]);
$this->params['breadcrumbs'] = [
    ['label' => $section, 'url' => ['index', 'id' => $applicant->id, 'type' => $detail->family_type]],
    Yii::t('frontend', 'Update'),
];
?>
<?= $this->render('/registration/_context', $context) ?>
<?= $this->render('_form', compact('applicant', 'detail', 'options')) ?>
