<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantAcademicSearch $model
 * @var yii\widgets\ActiveForm $form
 */
?>

<div class="applicant-academic-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'applicant_id') ?>

    <?= $form->field($model, 'title') ?>

    <?= $form->field($model, 'academic_year_id') ?>

    <?= $form->field($model, 'national_registration_number') ?>

    <?php // echo $form->field($model, 'school_registration_number') ?>

    <?php // echo $form->field($model, 'residence_id') ?>

    <?php // echo $form->field($model, 'address_street') ?>

    <?php // echo $form->field($model, 'address_village') ?>

    <?php // echo $form->field($model, 'address_sub_district') ?>

    <?php // echo $form->field($model, 'address_city') ?>

    <?php // echo $form->field($model, 'address_province') ?>

    <?php // echo $form->field($model, 'distance') ?>

    <?php // echo $form->field($model, 'transportation_id') ?>

    <?php // echo $form->field($model, 'tuition_payer_status') ?>

    <?php // echo $form->field($model, 'description') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'updated_by') ?>

    <?php // echo $form->field($model, 'verlock') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
