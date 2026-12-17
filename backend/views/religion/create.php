<?php

/**
 * @var yii\web\View $this
 * @var common\models\Religion $model
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Religion')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Religions'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="religion-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
