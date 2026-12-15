<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var common\models\ApplicantDocument $model
 * @var array $options
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="applicant-document-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php echo $form->errorSummary($model) ?>
    <div class="row">
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'office_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'applicant_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'event_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'document_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'title') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'quantity') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'file_name') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'document_status') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'description') ?></div>

    </div>
    <div class="form-group">
        <?php echo Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?php echo Html::a(Yii::t('backend', 'Reset'), ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
