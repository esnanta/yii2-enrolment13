<?php

/**
 * @var yii\web\View $this
 * @var common\models\Transportation $model
 * @var array $options
 */

$this->title = Yii::t('backend', 'Update {modelClass}: ', ['modelClass' => Yii::t('backend', 'Transportation')]) . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Transportations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="transportation-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'options' => $options ?? [],
    ]) ?>

</div>
