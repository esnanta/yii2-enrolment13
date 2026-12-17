<?php

// @generator-preserve: retains project-specific Applicant behavior.

use common\models\Applicant;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

$this->title = Yii::t('backend', 'Update Applicant');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicants'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = $this->title;
$date = is_string($model->date_birth) ? substr($model->date_birth, 0, 10) : null;

$form = ActiveForm::begin(['id' => 'applicant-update']);
?>
<div class="card">
    <div class="card-body">
        <?= Html::hiddenInput('expectedVersion', (string) $model->verlock) ?>
        <?= $form->errorSummary($model) ?>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'title')->textInput(['maxlength' => true])->label(Yii::t('backend', 'Name')) ?>
                <?= $form->field($model, 'nick_name')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'identity_number')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'date_birth')->input('date', ['value' => $date]) ?>
                <?= $form->field($model, 'birth_place')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'gender_status')->dropDownList([
                    Applicant::GENDER_STATUS_MALE => Yii::t('backend', 'Male'),
                    Applicant::GENDER_STATUS_FEMALE => Yii::t('backend', 'Female'),
                ], ['prompt' => '']) ?>
                <?= $form->field($model, 'religion_id')->dropDownList($religions, ['prompt' => '']) ?>
                <?= $form->field($model, 'citizenship_status')->dropDownList([
                    Applicant::CITIZENSHIP_STATUS_WNI => Yii::t('backend', 'Indonesian'),
                    Applicant::CITIZENSHIP_STATUS_WNA => Yii::t('backend', 'Foreign'),
                ], ['prompt' => '']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'email')->input('email') ?>
                <?= $form->field($model, 'phone_number')->input('tel') ?>
                <?= $form->field($model, 'address_street')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'address_village')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'address_sub_district')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'address_city')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'address_province')->textInput(['maxlength' => true]) ?>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <?= Html::submitButton(Yii::t('backend', 'Save'), ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('backend', 'Cancel'), ['view', 'id' => $model->id], ['class' => 'btn btn-secondary ml-2']) ?>
    </div>
</div>
<?php ActiveForm::end() ?>
