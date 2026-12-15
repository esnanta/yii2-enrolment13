<?php

/**
 * @var yii\web\View $this
 * @var common\models\Course $model
 * @var array $options
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Course')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Courses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="course-create">

    <?php echo $this->render('_form', [
        'model' => $model,
        'options' => $options ?? [],
    ]) ?>

</div>
