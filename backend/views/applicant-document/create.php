<?php

/**
 * @var yii\web\View $this
 * @var common\models\ApplicantDocument $model
 * @var array $options
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Applicant Document')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicant Documents'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-document-create">

    <?php echo $this->render('_form', [
        'model' => $model,
        'options' => $options ?? [],
    ]) ?>

</div>
