<?php

/**
 * @var yii\web\View $this
 * @var common\models\ApplicantFamily $model
 * @var array $options
 */

$this->title = Yii::t('backend', 'Update {modelClass}: ', ['modelClass' => Yii::t('backend', 'Applicant Family')]) . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicant Families'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="applicant-family-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'options' => $options ?? [],
    ]) ?>

</div>
