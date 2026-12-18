<?php

// @generator-preserve: retains project-specific Applicant behavior.

use backend\models\ApplicantCreateForm;
use common\models\Applicant;
use kartik\select2\Select2;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

/**
 * @var ApplicantCreateForm|Applicant $model
 * @var array $religions
 * @var array $events
 */

$creating = $model instanceof ApplicantCreateForm;
$date = is_string($model->date_birth) ? substr($model->date_birth, 0, 10) : null;

$form = ActiveForm::begin([
    'id' => $creating ? 'applicant-create' : 'applicant-update',
    'options' => ['class' => 'enrolment-crud-form'],
]);
?>
<div class="card <?= $creating ? 'applicant-create' : 'applicant-update' ?>">
    <div class="card-body">
        <?php if (!$creating): ?>
            <?= Html::hiddenInput('expectedVersion', (string) $model->verlock) ?>
        <?php endif; ?>
        <?= $form->errorSummary($model) ?>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'title')->textInput(['maxlength' => true])->label(Yii::t('backend', 'Name')) ?>
                <?php if ($creating): ?>
                    <?= $form->field($model, 'event_id')->widget(Select2::class, [
                        'data' => $events,
                        'options' => ['placeholder' => Yii::t('backend', 'No event')],
                        'pluginOptions' => ['allowClear' => true],
                    ]) ?>
                <?php endif; ?>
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
        <?= Html::submitButton(
            $creating ? Yii::t('backend', 'Create') : Yii::t('backend', 'Save'),
            ['class' => $creating ? 'btn btn-success' : 'btn btn-primary']
        ) ?>
        <?= Html::a(Yii::t('backend', 'Cancel'), $creating ? ['index'] : ['view', 'id' => $model->id], [
            'class' => 'btn btn-secondary ml-2',
        ]) ?>
    </div>
</div>
<?php ActiveForm::end() ?>
