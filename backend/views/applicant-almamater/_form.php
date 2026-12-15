<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var common\models\ApplicantAlmamater $model
 * @var array $options
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="applicant-almamater-form">
    <?php $form = ActiveForm::begin(['options' => ['class' => 'enrolment-crud-form']]); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>
                <?php if (!$model->isNewRecord): ?>                <?php echo Html::hiddenInput('expectedVersion', (string) $model->verlock); ?>                <?php endif; ?>
                <?php echo $form->field($model, 'office_id')->textInput() ?>
                <?php echo $form->field($model, 'applicant_id')->textInput() ?>
                <?php echo $form->field($model, 'event_id')->textInput() ?>
                <?php echo $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'national_school_principal_number')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'national_registration_number')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'school_registration_number')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'educational_stage_id')->textInput() ?>
                <?php echo $form->field($model, 'school_status')->textInput() ?>
                <?php echo $form->field($model, 'phone_number')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'date_graduation')->textInput() ?>
                <?php echo $form->field($model, 'study_time_length')->textInput() ?>
                <?php echo $form->field($model, 'tuition_payer')->textInput() ?>
                <?php echo $form->field($model, 'certificate_serial_number')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'examination_serial_number')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'examination_card_number')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'address_street')->textarea(['rows' => 6]) ?>
                <?php echo $form->field($model, 'address_village')->textarea(['rows' => 6]) ?>
                <?php echo $form->field($model, 'address_sub_district')->textarea(['rows' => 6]) ?>
                <?php echo $form->field($model, 'address_city')->textarea(['rows' => 6]) ?>
                <?php echo $form->field($model, 'address_province')->textarea(['rows' => 6]) ?>
                <?php echo $form->field($model, 'residence_id')->textInput() ?>
                <?php echo $form->field($model, 'distance')->textInput() ?>
                <?php echo $form->field($model, 'transportation_id')->textInput() ?>
                <?php echo $form->field($model, 'description')->textarea(['rows' => 6]) ?>

            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
                <?php if (Yii::$app->user->can('applicantAlmamater.index')): ?>                <?php echo Html::a(Yii::t('yii', 'Cancel'), ['index'], ['class' => 'btn btn-secondary ml-2']) ?>
                <?php endif; ?>            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
