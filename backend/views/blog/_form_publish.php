<?php

use kartik\builder\Form;
use kartik\widgets\ActiveForm;


/**
 * @var yii\web\View $this
 * @var \common\models\Blog $model
 * @var yii\widgets\ActiveForm $form
 */
?>

<div class="blog-form">

    <?php $form = ActiveForm::begin(['type' => ActiveForm::TYPE_HORIZONTAL]); 

    echo Form::widget([

        'model' => $model,
        'form' => $form,
        'columns' => 1,
        'attributes' => [

            'publish_status' => [
                'type' => Form::INPUT_WIDGET, 
                'label'=>'Status',
                'widgetClass' => \kartik\widgets\SwitchInput::className(),
                
                'pluginOptions' => [
                    'onText' => 'Yes',
                    'offText' => 'No',
                ],            
                
                'pluginEvents' => [
                    'change' => 'function() { log("change"); }',
                    'open' => 'function() { log("open"); }',
                ],
                
                'format'=>'raw',
                
            ],             
                   
        ]

    ]);
  
    
    ActiveForm::end(); ?>

</div>
