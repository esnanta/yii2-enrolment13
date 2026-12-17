<?php

/**
 * @var yii\web\View $this
 * @var common\models\Occupation $model
 */

$label = $model->title ?? (string) $model->getPrimaryKey();
$this->title = rtrim(Yii::t('backend', 'Update {modelClass}: ', ['modelClass' => Yii::t('backend', 'Occupation')])) . ' ' . $label;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Occupations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $label, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="occupation-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
