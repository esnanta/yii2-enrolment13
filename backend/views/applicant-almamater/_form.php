<?php

use yii\helpers\Html;
use kartik\widgets\ActiveForm;
use kartik\builder\Form;
use kartik\datecontrol\DateControl;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantAlmamater $model
 * @var yii\widgets\ActiveForm $form
 */
?>

<div class="applicant-almamater-form">

    <?php $form = ActiveForm::begin(['type' => ActiveForm::TYPE_HORIZONTAL]); echo Form::widget([

        'model' => $model,
        'form' => $form,
        'columns' => 1,
        'attributes' => [

            'applicant_id' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Applicant...']],

            'educational_stage_id' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Pendidikan...']],

            'school_status' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Status...']],

            'date_graduation' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Tgl Lulus...']],

            'create_time' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Tgl Simpan...']],

            'update_time' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Tgl Perbaharui...']],

            'create_by' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Disimpan...']],

            'update_by' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Diperbaharui...']],

            'verlock' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Verlock...', 'maxlength' => 20]],

            'description' => ['type' => Form::INPUT_TEXTAREA, 'options' => ['placeholder' => 'Enter Deskripsi...','rows' => 6]],

            'title' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Nama...', 'maxlength' => 100]],

            'national_registration_number' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter NISN...', 'maxlength' => 20]],

            'school_registration_number' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter NIS...', 'maxlength' => 20]],

            'study_time_length' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Lama Belajar...']],

            'certificate_serial_number' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter No Ijazah...', 'maxlength' => 15]],

            'examination_serial_number' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter No SKHUN...', 'maxlength' => 15]],

            'examination_card_number' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter No Kartu Ujian...', 'maxlength' => 15]],

        ]

    ]);

    echo Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'),
        ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
    );
    ActiveForm::end(); ?>

</div>
