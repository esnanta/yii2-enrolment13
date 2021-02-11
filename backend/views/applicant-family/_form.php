<?php

use yii\helpers\Html;
use kartik\widgets\ActiveForm;
use kartik\builder\Form;
use kartik\datecontrol\DateControl;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantFamily $model
 * @var yii\widgets\ActiveForm $form
 */
?>

<div class="applicant-family-form">

    <?php $form = ActiveForm::begin(['type' => ActiveForm::TYPE_HORIZONTAL]); echo Form::widget([

        'model' => $model,
        'form' => $form,
        'columns' => 1,
        'attributes' => [

            'applicant_id' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Applicant...']],

            'family_type' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Jenis...']],

            'date_birth' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Tgl Lahir...']],

            'religion_id' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Agama...']],

            'educational_stage_id' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Pendidikan...']],

            'occupation_id' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Pekerjaan...']],

            'income_id' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Pendapatan...']],

            'citizenship_status' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Warga Negara...']],

            'created_at' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Tgl Simpan...']],

            'updated_at' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Tgl Perbaharui...']],

            'created_by' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Disimpan...']],

            'updated_by' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Diperbaharui...']],

            'verlock' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Verlock...', 'maxlength' => 20]],

            'description' => ['type' => Form::INPUT_TEXTAREA, 'options' => ['placeholder' => 'Enter Deskripsi...','rows' => 6]],

            'title' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Nama...', 'maxlength' => 100]],

            'birth_place' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Tempat Lahir...', 'maxlength' => 100]],

            'identity_number' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter NIK...', 'maxlength' => 50]],

            'phone_number' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Phone...', 'maxlength' => 50]],

            'address_street' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Jalan...', 'maxlength' => 50]],

            'address_village' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Dusun...', 'maxlength' => 50]],

            'address_sub_district' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Kecamatan...', 'maxlength' => 50]],

            'address_city' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Kota...', 'maxlength' => 50]],

            'address_province' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Provinsi...', 'maxlength' => 50]],

        ]

    ]);

    echo Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'),
        ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
    );
    ActiveForm::end(); ?>

</div>
