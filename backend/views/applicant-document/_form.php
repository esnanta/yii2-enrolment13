<?php

use kartik\select2\Select2;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 * @var common\models\ApplicantDocument $model
 * @var array $options
 */
?>

<div class="applicant-document-form">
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
            <?= $form->field($model, 'document_id')->dropDownList($options['document_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'quantity')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'file_name')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'document_status')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
        </div>
        <div class="card-footer">
            <?= Html::submitButton(
                $model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'),
                ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
            ) ?>
            <?php if (Yii::$app->user->can('applicantDocument.index')): ?>
                <?= Html::a(Yii::t('yii', 'Cancel'), ['index'], ['class' => 'btn btn-secondary ml-2']) ?>
            <?php endif; ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
