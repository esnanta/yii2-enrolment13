<?php

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

$form = ActiveForm::begin([
    'id' => 'registration-detail',
    'action' => ['save', 'id' => $applicant->id, 'detailId' => $detail->id, 'type' => $detail->family_type],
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
        <h2 class="h5 mb-3"><?= Yii::t('frontend', 'Personal information') ?></h2>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($detail, 'family_type')
                    ->dropDownList($options['family_type'], ['disabled' => true])
                    ->label(Yii::t('frontend', 'Family relationship')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'title')->textInput()
                    ->label(Yii::t('frontend', 'Full name')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'identity_number')->textInput()
                    ->label(Yii::t('frontend', 'Identity number')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'citizenship_status')
                    ->dropDownList($options['citizenship_status'], ['prompt' => Yii::t('frontend', 'Select')])
                    ->label(Yii::t('frontend', 'Citizenship')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'birth_place')->textInput()
                    ->label(Yii::t('frontend', 'Place of birth')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'date_birth')
                    ->input('date', ['value' => substr((string) $detail->date_birth, 0, 10)])
                    ->label(Yii::t('frontend', 'Date of birth')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'religion_id')
                    ->dropDownList($options['religion_id'], ['prompt' => Yii::t('frontend', 'Select')])
                    ->label(Yii::t('frontend', 'Religion')) ?>
            </div>
        </div>
        <h2 class="h5 mb-3"><?= Yii::t('frontend', 'Education and employment') ?></h2>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($detail, 'educational_stage_id')
                    ->dropDownList($options['educational_stage_id'], ['prompt' => Yii::t('frontend', 'Select')])
                    ->label(Yii::t('frontend', 'Education level')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'occupation_id')
                    ->dropDownList($options['occupation_id'], ['prompt' => Yii::t('frontend', 'Select')])
                    ->label(Yii::t('frontend', 'Occupation')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'income_id')
                    ->dropDownList($options['income_id'], ['prompt' => Yii::t('frontend', 'Select')])
                    ->label(Yii::t('frontend', 'Income')) ?>
            </div>
        </div>
        <h2 class="h5 mb-3"><?= Yii::t('frontend', 'Address and contact') ?></h2>
        <div class="row">
            <div class="col-12">
                <?= $form->field($detail, 'address_street')->textInput()
                    ->label(Yii::t('frontend', 'Address')) ?>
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
                <?= $form->field($detail, 'phone_number')->input('tel')
                    ->label(Yii::t('frontend', 'Phone number')) ?>
            </div>
            <div class="col-12">
                <?= $form->field($detail, 'description')->textarea(['rows' => 3])
                    ->label(Yii::t('frontend', 'Description')) ?>
            </div>
        </div>
    </div>
    <?= $this->render('/registration/_formFooter', compact('applicant', 'detail') + ['cancelRoute' => ['index', 'id' => $applicant->id, 'type' => $detail->family_type]]) ?>
</div>
<?php ActiveForm::end(); ?>
