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

<div class="applicant-document-form">
    <?php $form = ActiveForm::begin(['options' => ['class' => 'enrolment-crud-form']]); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>
                <?php if (!$model->isNewRecord): ?>                <?php echo Html::hiddenInput('expectedVersion', (string) $model->verlock); ?>                <?php endif; ?>
                <?php echo $form->field($model, 'office_id')->textInput() ?>
                <?php echo $form->field($model, 'applicant_id')->textInput() ?>
                <?php echo $form->field($model, 'event_id')->textInput() ?>
                <?php echo $form->field($model, 'document_id')->textInput() ?>
                <?php echo $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'quantity')->textInput() ?>
                <?php echo $form->field($model, 'file_name')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'document_status')->textInput() ?>
                <?php echo $form->field($model, 'description')->textarea(['rows' => 6]) ?>

            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
                <?php if (Yii::$app->user->can('applicantDocument.index')): ?>                <?php echo Html::a(Yii::t('yii', 'Cancel'), ['index'], ['class' => 'btn btn-secondary ml-2']) ?>
                <?php endif; ?>            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
