<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var common\models\ApplicantAlmamater $model
 * @var array $options
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="applicant-almamater-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php echo $form->errorSummary($model) ?>
    <div class="row">
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'office_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'applicant_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'event_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'title') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'national_school_principal_number') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'national_registration_number') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'school_registration_number') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'educational_stage_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'school_status') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'phone_number') ?></div>
        <?php if (property_exists($model, 'date_graduation_from')): ?>
            <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'date_graduation_from')->input('date')->label($model->getAttributeLabel('date_graduation') . ' ' . Yii::t('backend', 'From')) ?></div>
            <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'date_graduation_to')->input('date')->label($model->getAttributeLabel('date_graduation') . ' ' . Yii::t('backend', 'To')) ?></div>
        <?php endif; ?>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'study_time_length') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'tuition_payer') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'certificate_serial_number') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'examination_serial_number') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'examination_card_number') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'address_street') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'address_village') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'address_sub_district') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'address_city') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'address_province') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'residence_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'distance') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'transportation_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'description') ?></div>

    </div>
    <div class="form-group">
        <?php echo Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?php echo Html::a(Yii::t('backend', 'Reset'), ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
