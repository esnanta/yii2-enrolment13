<?php

/**
 * @var yii\web\View $this
 * @var common\models\EducationalStage $model
 */

$label = $model->title ?? (string) $model->getPrimaryKey();
$this->title = rtrim(Yii::t('backend', 'Update {modelClass}: ', ['modelClass' => Yii::t('backend', 'Educational Stage')])) . ' ' . $label;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Educational Stages'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $label, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="educational-stage-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
