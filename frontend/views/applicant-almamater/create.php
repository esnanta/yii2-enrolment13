<?php

$section = $options['educational_stage_id'][$detail->educational_stage_id] ?? Yii::t('frontend', 'Almamater');
$this->title = Yii::t('frontend', 'Create {section}', ['section' => $section]);
$this->params['breadcrumbs'] = [
    ['label' => $section, 'url' => ['index', 'id' => $applicant->id, 'level' => $this->params['schoolLevel']]],
    Yii::t('frontend', 'Create'),
];
?>
<?= $this->render('/registration/_context', $context) ?>
<?= $this->render('_form', compact('applicant', 'detail', 'options')) ?>
