<?php

/**
 * @var yii\web\View $this
 * @var common\models\Income $model
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Income')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Incomes'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="income-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
