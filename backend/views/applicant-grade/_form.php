<?php

use yii\helpers\Html;
use kartik\widgets\ActiveForm;
use kartik\builder\Form;
use kartik\datecontrol\DateControl;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantGrade $model
 * @var yii\widgets\ActiveForm $form
 */
?>

<div class="applicant-grade-form">

    <?php $form = ActiveForm::begin(['type' => ActiveForm::TYPE_HORIZONTAL]); echo Form::widget([

        'model' => $model,
        'form' => $form,
        'columns' => 1,
        'attributes' => [

            'applicant_id' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Applicant...']],

            'course_id' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Pelajaran...']],

            'semester_id' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Semester...']],

            'create_time' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Tgl Simpan...']],

            'update_time' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Tgl Perbaharui...']],

            'create_by' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Disimpan...']],

            'update_by' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Diperbaharui...']],

            'verlock' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Verlock...', 'maxlength' => 20]],

            'grade' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Nilai...', 'maxlength' => 18]],

            'description' => ['type' => Form::INPUT_TEXTAREA, 'options' => ['placeholder' => 'Enter Deskripsi...','rows' => 6]],

            'title' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Nama...', 'maxlength' => 100]],

        ]

    ]);

    echo Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'),
        ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
    );
    ActiveForm::end(); ?>

</div>
