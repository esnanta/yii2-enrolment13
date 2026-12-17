<?php

/**
 * @var yii\web\View $this
 * @var common\models\Residence $model
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Residence')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Residences'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="residence-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
