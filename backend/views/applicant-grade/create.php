<?php

/**
 * @var yii\web\View $this
 * @var common\models\ApplicantGrade $model
 * @var array $options
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Applicant Grade')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicant Grades'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-grade-create">

    <?php echo $this->render('_form', [
        'model' => $model,
        'options' => $options ?? [],
    ]) ?>

</div>
