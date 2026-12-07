<?php

use kartik\builder\Form;
use kartik\datecontrol\DateControl;
use kartik\select2\Select2;
use kartik\widgets\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var \common\models\Applicant $model
 * @var yii\widgets\ActiveForm $form
 */
?>

<div class="applicant-form">

    <?php $form = ActiveForm::begin(['type' => ActiveForm::TYPE_HORIZONTAL]); echo Form::widget([

        'model' => $model,
        'form' => $form,
        'columns' => 1,
        'attributes' => [
            'user_id' => [
                'type' => Form::INPUT_WIDGET, 
                'widgetClass'=> Select2::className(),
                'options' => [
                    'data' => $userList,
                    'options' => ['placeholder' => 'Choose User', 'disabled'=>false],
                ],                            
                'pluginOptions' => [
                    'allowClear' => true
                ],                            
            ], 

            'gender_status' => [
                'type' => Form::INPUT_WIDGET, 
                'widgetClass'=> Select2::className(),
                'options' => [
                    'data' => $ganderList,
                    'options' => ['placeholder' => 'Choose Gender', 'disabled'=>false],
                ],                            
                'pluginOptions' => [
                    'allowClear' => true
                ],                            
            ],             
            'date_birth' => [
                'type' => Form::INPUT_WIDGET, 
                'widgetClass'=> DateControl::className(),
                'format'=>'date',
            ],   

            'religion_id' => [
                'type' => Form::INPUT_WIDGET, 
                'widgetClass'=> Select2::className(),
                'options' => [
                    'data' => $religionList,
                    'options' => ['placeholder' => 'Choose Religion', 'disabled'=>false],
                ],                            
                'pluginOptions' => [
                    'allowClear' => true
                ],                            
            ],  

            'citizenship_status' => [
                'type' => Form::INPUT_WIDGET, 
                'widgetClass'=> Select2::className(),
                'options' => [
                    'data' => $citizenshipList,
                    'options' => ['placeholder' => 'Choose Citizenship', 'disabled'=>false],
                ],                            
                'pluginOptions' => [
                    'allowClear' => true
                ],                            
            ],              
            
            'height' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Height...']],

            'weight' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Weight...']],

            'hobby' => ['type' => Form::INPUT_TEXTAREA, 'options' => ['placeholder' => 'Enter Hobby...','rows' => 6]],

            'illness' => ['type' => Form::INPUT_TEXTAREA, 'options' => ['placeholder' => 'Enter Illness...','rows' => 6]],

            'disability' => ['type' => Form::INPUT_TEXTAREA, 'options' => ['placeholder' => 'Enter Disability...','rows' => 6]],

            'description' => ['type' => Form::INPUT_TEXTAREA, 'options' => ['placeholder' => 'Enter Deskripsi...','rows' => 6]],

            'record_number' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Record Number...', 'maxlength' => 15]],

            'identity_number' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Identity Number...', 'maxlength' => 15]],

            'title' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Title...', 'maxlength' => 100]],

            'birth_place' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Birth Place...', 'maxlength' => 50]],

            'address_street' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Address Street...', 'maxlength' => 50]],

            'address_village' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Address Village...', 'maxlength' => 50]],

            'address_sub_district' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Address Sub District...', 'maxlength' => 50]],

            'address_city' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Address City...', 'maxlength' => 50]],

            'address_province' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Address Province...', 'maxlength' => 50]],

            'phone_number' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Phone Number...', 'maxlength' => 50]],

            'blood_type' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Gol Darah...', 'maxlength' => 2]],

        ]

    ]);

    echo Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'),
        ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
    );
    ActiveForm::end(); ?>

</div>
