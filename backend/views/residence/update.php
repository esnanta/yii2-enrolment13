<?php

/**
 * @var yii\web\View $this
 * @var common\models\Residence $model
 * @var array $options
 */

$this->title = Yii::t('backend', 'Update {modelClass}: ', ['modelClass' => Yii::t('backend', 'Residence')]) . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Residences'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="residence-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'options' => $options ?? [],
    ]) ?>

</div>
