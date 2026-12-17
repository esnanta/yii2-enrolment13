<?php

use common\models\Applicant;
use rmrevin\yii\fontawesome\FAS;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

$new = $applicant->isNewRecord;
$form = ActiveForm::begin([
    'id' => 'registration-draft',
    'action' => $new ? ['start'] : ['update', 'id' => $applicant->id],
    'options' => ['class' => 'enrolment-crud-form'],
]);
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><?= Yii::t('frontend', 'Biodata') ?></h2>
    </div>
    <div class="card-body">
        <?php if (!$new): ?>
            <?= Html::hiddenInput('expectedVersion', (string) $applicant->verlock) ?>
        <?php endif; ?>
        <?= $form->errorSummary($applicant) ?>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($applicant, 'user_id')->dropDownList($users, ['disabled' => true])->label(Yii::t('frontend', 'User')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'event_id')->dropDownList($events)->label(Yii::t('frontend', 'Event')) ?>
            </div>
            <div class="col-12">
                <?= $form->field($applicant, 'title')->textInput(['maxlength' => true])->label(Yii::t('frontend', 'Full name')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'birth_place')->textInput()->label(Yii::t('frontend', 'Place of birth')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'date_birth')->input('date', ['value' => substr((string) $applicant->date_birth, 0, 10)])->label(Yii::t('frontend', 'Date of birth')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'phone_number')->input('tel')->label(Yii::t('frontend', 'Phone number')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'gender_status')->dropDownList([
                    Applicant::GENDER_STATUS_MALE => Yii::t('frontend', 'Male'),
                    Applicant::GENDER_STATUS_FEMALE => Yii::t('frontend', 'Female'),
                ], ['prompt' => Yii::t('frontend', 'Select if available')])->label(Yii::t('frontend', 'Gender')) ?>
            </div>
            <div class="col-12">
                <?= $form->field($applicant, 'address_street')->textInput()->label(Yii::t('frontend', 'Address')) ?>
            </div>
            <div class="col-12">
                <?= $form->field($applicant, 'address_city')->textInput()->label(Yii::t('frontend', 'City / regency')) ?>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <?= Html::submitButton(FAS::icon('save') . ' ' . Yii::t('frontend', 'Save draft'),
            ['class' => $new ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
</div>
<?php ActiveForm::end(); ?>
