<?php

use yii\helpers\Html;
use kartik\widgets\ActiveForm;
use kartik\builder\Form;
use kartik\datecontrol\DateControl;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantAcademic $model
 * @var yii\widgets\ActiveForm $form
 */
?>

<div class="applicant-academic-form">

    <?php $form = ActiveForm::begin(['type' => ActiveForm::TYPE_HORIZONTAL]); echo Form::widget([

        'model' => $model,
        'form' => $form,
        'columns' => 1,
        'attributes' => [

            'applicant_id' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Applicant...']],

            'academic_year_id' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Tahun Ajaran...']],

            'residence_id' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Tempat Tinggal...']],

            'transportation_id' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Transportasi...']],

            'tuition_payer_status' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Penanggung Biaya...']],

            'create_time' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Tgl Simpan...']],

            'update_time' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Tgl Perbaharui...']],

            'create_by' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Disimpan...']],

            'update_by' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Diperbaharui...']],

            'verlock' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Verlock...', 'maxlength' => 20]],

            'description' => ['type' => Form::INPUT_TEXTAREA, 'options' => ['placeholder' => 'Enter Deskripsi...','rows' => 6]],

            'title' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Nama...', 'maxlength' => 50]],

            'address_street' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Jalan...', 'maxlength' => 50]],

            'address_village' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Dusun...', 'maxlength' => 50]],

            'address_sub_district' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Kecamatan...', 'maxlength' => 50]],

            'address_city' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Kota...', 'maxlength' => 50]],

            'address_province' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Provinsi...', 'maxlength' => 50]],

            'national_registration_number' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter NISN...', 'maxlength' => 20]],

            'school_registration_number' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter NIS...', 'maxlength' => 20]],

            'distance' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Jarak...']],

        ]

    ]);

    echo Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'),
        ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
    );
    ActiveForm::end(); ?>

</div>
