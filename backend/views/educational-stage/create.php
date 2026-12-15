<?php

/**
 * @var yii\web\View $this
 * @var common\models\EducationalStage $model
 * @var array $options
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Educational Stage')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Educational Stages'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="educational-stage-create">

    <?php echo $this->render('_form', [
        'model' => $model,
        'options' => $options ?? [],
    ]) ?>

</div>
