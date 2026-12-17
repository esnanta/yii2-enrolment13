<?php

/**
 * @var yii\web\View $this
 * @var common\models\Income $model
 */

$label = $model->title ?? (string) $model->getPrimaryKey();
$this->title = rtrim(Yii::t('backend', 'Update {modelClass}: ', ['modelClass' => Yii::t('backend', 'Income')])) . ' ' . $label;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Incomes'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $label, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="income-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
