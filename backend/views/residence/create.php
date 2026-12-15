<?php

/**
 * @var yii\web\View $this
 * @var common\models\Residence $model
 * @var array $options
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Residence')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Residences'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="residence-create">

    <?php echo $this->render('_form', [
        'model' => $model,
        'options' => $options ?? [],
    ]) ?>

</div>
