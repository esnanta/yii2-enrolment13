<?php

use kartik\select2\Select2;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 * @var common\models\ApplicantFamily $model
 * @var array $options
 */
?>

<div class="applicant-family-form">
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
            <?= $form->field($model, 'family_type')->dropDownList([1 => \Yii::t('backend', 'Father'), 2 => \Yii::t('backend', 'Mother'), 3 => \Yii::t('backend', 'Guardian')], ['prompt' => '']) ?>
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'identity_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'birth_place')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'date_birth')->textInput(['placeholder' => 'YYYY-MM-DD HH:MM:SS']) ?>
            <?= $form->field($model, 'religion_id')->dropDownList($options['religion_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'educational_stage_id')->dropDownList($options['educational_stage_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'occupation_id')->dropDownList($options['occupation_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'income_id')->dropDownList($options['income_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'phone_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'citizenship_status')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'address_street')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'address_village')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'address_sub_district')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'address_city')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'address_province')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
        </div>
        <div class="card-footer">
            <?= Html::submitButton(
                $model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'),
                ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
            ) ?>
            <?php if (Yii::$app->user->can('applicantFamily.index')): ?>
                <?= Html::a(Yii::t('yii', 'Cancel'), ['index'], ['class' => 'btn btn-secondary ml-2']) ?>
            <?php endif; ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
