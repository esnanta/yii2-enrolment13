<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantAlmamaterSearch $model
 * @var yii\widgets\ActiveForm $form
 */
?>

<div class="applicant-almamater-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'applicant_id') ?>

    <?= $form->field($model, 'title') ?>

    <?= $form->field($model, 'national_registration_number') ?>

    <?= $form->field($model, 'school_registration_number') ?>

    <?php // echo $form->field($model, 'educational_stage_id') ?>

    <?php // echo $form->field($model, 'school_status') ?>

    <?php // echo $form->field($model, 'date_graduation') ?>

    <?php // echo $form->field($model, 'study_time_length') ?>

    <?php // echo $form->field($model, 'certificate_serial_number') ?>

    <?php // echo $form->field($model, 'examination_serial_number') ?>

    <?php // echo $form->field($model, 'examination_card_number') ?>

    <?php // echo $form->field($model, 'description') ?>

    <?php // echo $form->field($model, 'create_time') ?>

    <?php // echo $form->field($model, 'update_time') ?>

    <?php // echo $form->field($model, 'create_by') ?>

    <?php // echo $form->field($model, 'update_by') ?>

    <?php // echo $form->field($model, 'verlock') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
