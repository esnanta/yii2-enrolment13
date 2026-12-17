<?php

// @generator-preserve: retains project-specific Applicant behavior.

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

$this->title = Yii::t('backend', 'Add New Applicant');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicants'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$form = ActiveForm::begin(['options' => ['class' => 'enrolment-crud-form']]);
?>
<div class="card">
    <div class="card-body">
        <?= $form->errorSummary($model) ?>
        <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'event_id')->dropDownList($events, ['prompt' => Yii::t('backend', 'No event')]) ?>
        <?= $form->field($model, 'email')->input('email') ?>
        <?= $form->field($model, 'phone_number')->input('tel') ?>
        <?= $form->field($model, 'date_birth')->input('date') ?>
    </div>
    <div class="card-footer">
        <?= Html::submitButton(Yii::t('backend', 'Create'), ['class' => 'btn btn-success']) ?>
        <?= Html::a(Yii::t('backend', 'Cancel'), ['index'], ['class' => 'btn btn-secondary ml-2']) ?>
    </div>
</div>
<?php ActiveForm::end() ?>
