<?php

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

$form = ActiveForm::begin([
    'id' => 'registration-detail',
    'action' => ['save', 'id' => $applicant->id, 'detailId' => $detail->id, 'level' => $this->params['schoolLevel']],
    'options' => ['class' => 'enrolment-crud-form'],
]);
?>
<div class="card">
    <div class="card-body">
        <?= Html::hiddenInput('expectedVersion', (string) $applicant->verlock) ?>
        <?php if (!$detail->isNewRecord): ?>
            <?= Html::hiddenInput('detailVersion', (string) $detail->verlock) ?>
        <?php endif; ?>
        <?= $form->errorSummary($detail) ?>
        <h2 class="h5 mb-3"><?= Yii::t('frontend', 'School records') ?></h2>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($detail, 'educational_stage_id')
                    ->dropDownList($options['educational_stage_id'], ['disabled' => true])
                    ->label(Yii::t('frontend', 'Education level')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'school_status')
                    ->dropDownList($options['school_status'], ['prompt' => Yii::t('frontend', 'Select')])
                    ->label(Yii::t('frontend', 'School status')) ?>
            </div>
            <div class="col-12">
                <?= $form->field($detail, 'title')->textInput()
                    ->label(Yii::t('frontend', 'School name')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'national_school_principal_number')->textInput()
                    ->label(Yii::t('frontend', 'National school number (NPSN)')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'national_registration_number')->textInput()
                    ->label(Yii::t('frontend', 'National student number (NISN)')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'school_registration_number')->textInput()
                    ->label(Yii::t('frontend', 'School student number')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'tuition_payer')
                    ->dropDownList($options['tuition_payer'], ['prompt' => Yii::t('frontend', 'Select')])
                    ->label(Yii::t('frontend', 'Tuition payer')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'study_time_length')->textInput()
                    ->label(Yii::t('frontend', 'Length of study')) ?>
            </div>
        </div>
<!--        <h2 class="h5 mb-3">--><?php //= Yii::t('frontend', 'Graduation') ?><!--</h2>-->
<!--        <div class="row">-->
<!--            <div class="col-md-6">-->
<!--                --><?php //= $form->field($detail, 'date_graduation')
//                    ->input('date', ['value' => substr((string) $detail->date_graduation, 0, 10)])
//                    ->label(Yii::t('frontend', 'Graduation date')) ?>
<!--            </div>-->
<!--            <div class="col-md-6">-->
<!--                --><?php //= $form->field($detail, 'certificate_serial_number')->textInput()
//                    ->label(Yii::t('frontend', 'Certificate serial number')) ?>
<!--            </div>-->
<!--            <div class="col-md-6">-->
<!--                --><?php //= $form->field($detail, 'examination_serial_number')->textInput()
//                    ->label(Yii::t('frontend', 'Examination result serial number')) ?>
<!--            </div>-->
<!--            <div class="col-md-6">-->
<!--                --><?php //= $form->field($detail, 'examination_card_number')->textInput()
//                    ->label(Yii::t('frontend', 'Examination candidate number')) ?>
<!--            </div>-->
<!--        </div>-->
        <h2 class="h5 mb-3"><?= Yii::t('frontend', 'Address') ?></h2>
        <div class="row">
            <div class="col-12">
                <?= $form->field($detail, 'address_street')->textInput()
                    ->label(Yii::t('frontend', 'Address Street')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'address_village')->textInput()
                    ->label(Yii::t('frontend', 'Village / urban village')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'address_sub_district')->textInput()
                    ->label(Yii::t('frontend', 'Subdistrict')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'address_city')->textInput()
                    ->label(Yii::t('frontend', 'City / regency')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'address_province')->textInput()
                    ->label(Yii::t('frontend', 'Province')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'residence_id')
                    ->dropDownList($options['residence_id'], ['prompt' => Yii::t('frontend', 'Select')])
                    ->label(Yii::t('frontend', 'Residence')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'transportation_id')
                    ->dropDownList($options['transportation_id'], ['prompt' => Yii::t('frontend', 'Select')])
                    ->label(Yii::t('frontend', 'Transportation')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'distance')->textInput()
                    ->label(Yii::t('frontend', 'Distance')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'phone_number')->input('tel')
                    ->label(Yii::t('frontend', 'Phone number')) ?>
            </div>
            <div class="col-12">
                <?= $form->field($detail, 'description')->textarea(['rows' => 3])
                    ->label(Yii::t('frontend', 'Description')) ?>
            </div>
        </div>
    </div>
    <?= $this->render('/registration/_formFooter', compact('applicant', 'detail') + ['cancelRoute' => ['index', 'id' => $applicant->id, 'level' => $this->params['schoolLevel']]]) ?>
</div>
<?php ActiveForm::end(); ?>
