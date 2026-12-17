<?php

// @generator-preserve: retains project-specific Applicant behavior.

$this->title = Yii::t('backend', 'Add New Applicant');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicants'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', [
    'model' => $model,
    'religions' => $religions,
    'events' => $events,
]) ?>
