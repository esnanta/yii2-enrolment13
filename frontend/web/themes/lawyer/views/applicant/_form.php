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

<div class="tag-box tag-box-v3">
    <?php 
        $form = ActiveForm::begin([
            'type' => ActiveForm::TYPE_HORIZONTAL,
        ]); 
    ?>
    
    <h2>Bio</h2>
    
    
    
    <?php
        echo Form::widget([

        'model' => $model,
        'form' => $form,
        'columns' => 1,
        'attributes' => [

            'identity_number' => [
                'type' => Form::INPUT_TEXT,
                ['inputOptions' => ['class' => '']],
                'options' => [
                    'placeholder' => 'Enter Identity Number...', 'maxlength' => 15
                ]
            ],
            'title' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Title...', 'maxlength' => 100]],
            'birth_place' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Birth Place...', 'maxlength' => 50]],

            'date_birth' => [
                'type' => Form::INPUT_WIDGET, 
                'widgetClass'=> DateControl::className(),
                'format'=>'date',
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
            
            'phone_number' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Phone Number...', 'maxlength' => 50]],
            
            'height' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Height...']],

            'weight' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Weight...']],
            
        ]

    ]);        
    ?>
 
    <hr class="devider devider-db-dashed"></hr>
    
    <h2>Alamat</h2>
    
    <?php
        echo Form::widget([

            'model' => $model,
            'form' => $form,
            'columns' => 1,
            'attributes' => [          

                'address_street' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Address Street...', 'maxlength' => 50]],

                'address_village' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Address Village...', 'maxlength' => 50]],

                'address_sub_district' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Address Sub District...', 'maxlength' => 50]],

                'address_city' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Address City...', 'maxlength' => 50]],

                'address_province' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Address Province...', 'maxlength' => 50]],

            ]

        ]);

    ?> 
    
    <hr class="devider devider-db-dashed"></hr>
    
    <h2>Periodik</h2>    
    
    <?php
        echo Form::widget([

            'model' => $model,
            'form' => $form,
            'columns' => 1,
            'attributes' => [          
                'hobby' => ['type' => Form::INPUT_TEXTAREA, 'options' => ['placeholder' => 'Enter Hobby...','rows' => 6]],
                'illness' => ['type' => Form::INPUT_TEXTAREA, 'options' => ['placeholder' => 'Enter Illness...','rows' => 6]],
                'disability' => ['type' => Form::INPUT_TEXTAREA, 'options' => ['placeholder' => 'Enter Disability...','rows' => 6]],
            ]
        ]);
    ?>        
 
    <hr class="devider devider-db-dashed"></hr>
    
    <h2>Deskripsi</h2>    
    
    <?php
        echo Form::widget([

            'model' => $model,
            'form' => $form,
            'columns' => 1,
            'attributes' => [          
                'description' => ['type' => Form::INPUT_TEXTAREA, 'options' => ['placeholder' => 'Enter Deskripsi...','rows' => 6]],
            ]
        ]);
    ?>       
    
    <?php
        echo Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'),
            ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
        );    
    ?>
    
    <?php ActiveForm::end(); ?>

</div>
