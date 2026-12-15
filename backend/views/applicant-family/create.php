<?php

/**
 * @var yii\web\View $this
 * @var common\models\ApplicantFamily $model
 * @var array $options
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Applicant Family')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicant Families'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-family-create">

    <?php echo $this->render('_form', [
        'model' => $model,
        'options' => $options ?? [],
    ]) ?>

</div>
