<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var common\models\ApplicantFamily $model
 * @var array $options
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="applicant-family-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php echo $form->errorSummary($model) ?>
    <div class="row">
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'office_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'applicant_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'event_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'family_type') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'title') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'identity_number') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'birth_place') ?></div>
        <?php if (property_exists($model, 'date_birth_from')): ?>
            <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'date_birth_from')->input('date')->label($model->getAttributeLabel('date_birth') . ' ' . Yii::t('backend', 'From')) ?></div>
            <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'date_birth_to')->input('date')->label($model->getAttributeLabel('date_birth') . ' ' . Yii::t('backend', 'To')) ?></div>
        <?php endif; ?>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'religion_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'educational_stage_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'occupation_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'income_id') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'phone_number') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'citizenship_status') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'address_street') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'address_village') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'address_sub_district') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'address_city') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'address_province') ?></div>
        <div class="col-12 col-md-6 col-xl-4"><?php echo $form->field($model, 'description') ?></div>

    </div>
    <div class="form-group">
        <?php echo Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?php echo Html::a(Yii::t('backend', 'Reset'), ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
