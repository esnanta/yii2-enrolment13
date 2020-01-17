<?php

use yii\helpers\Html;
use kartik\widgets\ActiveForm;
use kartik\builder\Form;
use kartik\widgets\FileInput;
use kartik\select2\Select2;

/**
 * @var yii\web\View $this
 * @var backend\models\ProductFeature $model
 * @var yii\widgets\ActiveForm $form
 */
?>

<div class="product-feature-form">

    <?php $form = ActiveForm::begin(['type' => ActiveForm::TYPE_HORIZONTAL]); 
    
    
    echo Form::widget([

        'model' => $model,
        'form' => $form,
        'columns' => 1,
        'attributes' => [
            'product_id' => [
                'type' => Form::INPUT_WIDGET, 
                'widgetClass'=> Select2::className(),
                'options' => [
                    'data' => $productList,
                    'options' => ['placeholder' => 'Choose Product', 'disabled'=>true],
                ],                            
                'pluginOptions' => [
                    'allowClear' => true
                ],                            
            ], 

            'feature_id' => [
                'type' => Form::INPUT_WIDGET, 
                'widgetClass'=> Select2::className(),
                'options' => [
                    'data' => $featureList,
                    'maintainOrder' => false,
                    'options' => ['placeholder' => 'Choose Feature', 'multiple' => true],
                ],                            
                'pluginOptions' => [
                    'tags' => true,
                    'tokenSeparators' => [',',' '],
                    'maximumInputLength' => 20    
                ],                            
            ],             
        ]

    ]);

//    echo $form->field($model, 'feature_id')->widget(Select2::classname(), [
//        'data' => $featureList,
//        'maintainOrder' => true,
//        'options' => ['placeholder' => 'Gunakan "Ctrl" untuk memilih lebih dari satu data', 'multiple' => true],
//        'pluginOptions' => [
//            'tags' => true,
//            'tokenSeparators' => [',',' '],
//            'maximumInputLength' => 12            
//        ],
//    ]);     
    
    echo Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'),
        ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
    );
    ActiveForm::end(); ?>

</div>
