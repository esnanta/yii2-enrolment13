<?php

use kartik\select2\Select2;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 * @var common\models\ApplicantAlmamater $model
 * @var array $options
 */
?>

<div class="applicant-almamater-form">
    <?php $form = ActiveForm::begin(['options' => ['class' => 'enrolment-crud-form']]); ?>
    <div class="card">
        <div class="card-body">
            <?= $form->errorSummary($model) ?>

            <?php if (!$model->isNewRecord): ?>
                <?= Html::hiddenInput('expectedVersion', (string) $model->verlock) ?>
            <?php endif; ?>

            <?= $form->field($model, 'office_id')->dropDownList($options['office_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'applicant_id')->widget(Select2::class, [
                'data' => $options['applicant_id'],
                'options' => ['placeholder' => Yii::t('backend', 'Select an option')],
                'pluginOptions' => [
                    'allowClear' => true,
                    'minimumInputLength' => 2,
                    'ajax' => [
                        'url' => Url::to(['lookup', 'attribute' => 'applicant_id']),
                        'dataType' => 'json',
                        'delay' => 250,
                    ],
                ],
            ]) ?>
            <?= $form->field($model, 'event_id')->widget(Select2::class, [
                'data' => $options['event_id'],
                'options' => ['placeholder' => Yii::t('backend', 'Select an option')],
                'pluginOptions' => [
                    'allowClear' => true,
                ],
            ]) ?>
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'national_school_principal_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'national_registration_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'school_registration_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'educational_stage_id')->dropDownList($options['educational_stage_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'school_status')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'phone_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'date_graduation')->textInput(['placeholder' => 'YYYY-MM-DD HH:MM:SS']) ?>
            <?= $form->field($model, 'study_time_length')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'tuition_payer')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'certificate_serial_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'examination_serial_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'examination_card_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'address_street')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'address_village')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'address_sub_district')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'address_city')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'address_province')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'residence_id')->dropDownList($options['residence_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'distance')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'transportation_id')->dropDownList($options['transportation_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
        </div>
        <div class="card-footer">
            <?= Html::submitButton(
                $model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'),
                ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
            ) ?>
            <?php if (Yii::$app->user->can('applicantAlmamater.index')): ?>
                <?= Html::a(Yii::t('yii', 'Cancel'), ['index'], ['class' => 'btn btn-secondary ml-2']) ?>
            <?php endif; ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
