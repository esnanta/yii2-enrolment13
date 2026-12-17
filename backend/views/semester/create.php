<?php

/**
 * @var yii\web\View $this
 * @var common\models\Semester $model
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Semester')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Semesters'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="semester-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
