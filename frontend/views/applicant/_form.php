<?php

use common\models\Applicant;
use rmrevin\yii\fontawesome\FAS;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

$new = $applicant->isNewRecord;
$form = ActiveForm::begin([
    'id' => 'registration-draft',
    'action' => $new ? ['start'] : ['update', 'id' => $applicant->id],
    'options' => ['class' => 'enrolment-crud-form', 'enctype' => 'multipart/form-data'],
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
        </div>
        <h2 class="h5 mt-3 mb-3"><?= Yii::t('frontend', 'Personal information') ?></h2>
        <div class="row">
            <div class="col-12">
                <?= $form->field($applicant, 'title')->textInput(['maxlength' => true])
                    ->label(Yii::t('frontend', 'Full name')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'nick_name')->textInput(['maxlength' => true])
                    ->label(Yii::t('frontend', 'Nickname')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'family_card_number')->textInput(['maxlength' => true])
                    ->label(Yii::t('frontend', 'Family card number (KK)')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'identity_number')->textInput(['maxlength' => true])
                    ->label(Yii::t('frontend', 'Identity number (NIK)')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'birth_certificate_number')->textInput(['maxlength' => true])
                    ->label(Yii::t('frontend', 'Birth certificate number')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'birth_place')->textInput(['maxlength' => true])
                    ->label(Yii::t('frontend', 'Place of birth')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'date_birth')->input('date', ['value' => substr((string) $applicant->date_birth, 0, 10)])
                    ->label(Yii::t('frontend', 'Date of birth')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'gender_status')->dropDownList([Applicant::GENDER_STATUS_MALE => Yii::t('frontend', 'Male'), Applicant::GENDER_STATUS_FEMALE => Yii::t('frontend', 'Female')], ['prompt' => Yii::t('frontend', 'Select')])
                    ->label(Yii::t('frontend', 'Gender')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'religion_id')->dropDownList($religions, ['prompt' => Yii::t('frontend', 'Select')])
                    ->label(Yii::t('frontend', 'Religion')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'citizenship_status')->dropDownList([Applicant::CITIZENSHIP_STATUS_WNI => Yii::t('frontend', 'Indonesian'), Applicant::CITIZENSHIP_STATUS_WNA => Yii::t('frontend', 'Foreign')], ['prompt' => Yii::t('frontend', 'Select')])
                    ->label(Yii::t('frontend', 'Citizenship')) ?>
            </div>
        </div>
        <h2 class="h5 mt-3 mb-3"><?= Yii::t('frontend', 'Address and contact') ?></h2>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($applicant, 'email')->input('email')
                    ->label(Yii::t('frontend', 'Email')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'phone_number')->input('tel')
                    ->label(Yii::t('frontend', 'Phone number')) ?>
            </div>
            <div class="col-12">
                <?= $form->field($applicant, 'address_street')->textInput(['maxlength' => true])
                    ->label(Yii::t('frontend', 'Address')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'address_village')->textInput(['maxlength' => true])
                    ->label(Yii::t('frontend', 'Village / urban village')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'address_sub_district')->textInput(['maxlength' => true])
                    ->label(Yii::t('frontend', 'Subdistrict')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'address_city')->textInput(['maxlength' => true])
                    ->label(Yii::t('frontend', 'City / regency')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'address_province')->textInput(['maxlength' => true])
                    ->label(Yii::t('frontend', 'Province')) ?>
            </div>
        </div>
        <h2 class="h5 mt-3 mb-3"><?= Yii::t('frontend', 'Physical and health information') ?></h2>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($applicant, 'blood_type')->dropDownList([Applicant::BLOOD_TYPE_A => 'A', Applicant::BLOOD_TYPE_B => 'B', Applicant::BLOOD_TYPE_AB => 'AB', Applicant::BLOOD_TYPE_O => 'O'], ['prompt' => Yii::t('frontend', 'Select')])
                    ->label(Yii::t('frontend', 'Blood type')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'height')->input('number', ['min' => 1, 'step' => 1])
                    ->label(Yii::t('frontend', 'Height (cm)')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'weight')->input('number', ['min' => 1, 'step' => 1])
                    ->label(Yii::t('frontend', 'Weight (kg)')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'head_circle')->input('number', ['min' => 1, 'step' => 1])
                    ->label(Yii::t('frontend', 'Head circumference (cm)')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'illness')->textarea(['rows' => 2])
                    ->label(Yii::t('frontend', 'Medical history')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'disability')->textarea(['rows' => 2])
                    ->label(Yii::t('frontend', 'Disability')) ?>
            </div>
        </div>
        <h2 class="h5 mt-3 mb-3"><?= Yii::t('frontend', 'Family and personal background') ?></h2>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($applicant, 'birth_order')->input('number', ['min' => 1, 'step' => 1])
                    ->label(Yii::t('frontend', 'Birth order')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'number_of_sibling')->input('number', ['min' => 0, 'step' => 1])
                    ->label(Yii::t('frontend', 'Number of siblings')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'number_of_step_sibling')->input('number', ['min' => 0, 'step' => 1])
                    ->label(Yii::t('frontend', 'Number of step siblings')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'number_of_dependent')->input('number', ['min' => 0, 'step' => 1])
                    ->label(Yii::t('frontend', 'Number of dependents')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'child_status')->dropDownList([Applicant::CHILD_STATUS_BIOLOGICAL => Yii::t('frontend', 'Biological child'), Applicant::CHILD_STATUS_STEP => Yii::t('frontend', 'Stepchild'), Applicant::CHILD_STATUS_ADOPTED => Yii::t('frontend', 'Adopted child')], ['prompt' => Yii::t('frontend', 'Select')])
                    ->label(Yii::t('frontend', 'Child status')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'native_language')->textInput(['maxlength' => true])
                    ->label(Yii::t('frontend', 'Native language')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'hobby')->textarea(['rows' => 2])
                    ->label(Yii::t('frontend', 'Hobby')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($applicant, 'description')->textarea(['rows' => 2])
                    ->label(Yii::t('frontend', 'Description')) ?>
            </div>
        </div>
        <h2 class="h5 mt-3 mb-3"><?= Yii::t('frontend', 'Applicant photo') ?></h2>
        <?php if ($hasPortrait): ?>
            <?= Html::img(['portrait', 'id' => $applicant->id], [
                'class' => 'img-fluid rounded border mb-3', 'width' => 215, 'height' => 215,
                'alt' => Yii::t('frontend', 'Applicant photo'),
            ]) ?>
        <?php endif; ?>
        <div class="form-group">
            <?= Html::label(Yii::t('frontend', 'Select your photo'), 'portrait') ?>
            <?= Html::fileInput('portrait', null, [
                'id' => 'portrait', 'class' => 'form-control-file',
                'accept' => 'image/jpeg,image/png,image/gif,image/webp', 'aria-describedby' => 'portrait-help',
            ]) ?>
            <small id="portrait-help" class="form-text text-muted">
                <?= Html::encode(Yii::t('frontend', 'Photo can be uploaded later.')) ?>
                <?= Html::encode(Yii::t('frontend', 'Use a JPG, PNG, GIF, or WebP photo up to 5 MB and 4096 pixels per side.')) ?>
            </small>
            <?= Html::error($applicant, 'file_name', ['class' => 'text-danger']) ?>
        </div>
    </div>
    <div class="card-footer">
        <?= Html::submitButton(FAS::icon('save') . ' ' . Yii::t('frontend', 'Save draft'),
            ['class' => $new ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
</div>
<?php ActiveForm::end(); ?>
