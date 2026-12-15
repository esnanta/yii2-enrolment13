<?php

/**
 * @var yii\web\View $this
 * @var common\models\ApplicantGrade $model
 * @var array $options
 */

$this->title = Yii::t('backend', 'Update {modelClass}: ', ['modelClass' => Yii::t('backend', 'Applicant Grade')]) . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicant Grades'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="applicant-grade-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'options' => $options ?? [],
    ]) ?>

</div>
