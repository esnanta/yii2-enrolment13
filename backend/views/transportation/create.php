<?php

/**
 * @var yii\web\View $this
 * @var common\models\Transportation $model
 * @var array $options
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Transportation')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Transportations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transportation-create">

    <?php echo $this->render('_form', [
        'model' => $model,
        'options' => $options ?? [],
    ]) ?>

</div>
