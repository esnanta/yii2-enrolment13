<?php

use yii\helpers\Html;
use kartik\widgets\ActiveForm;
use kartik\widgets\FileInput;

/**
 * @var yii\web\View $this
 * @var backend\models\ProductImage $model
 * @var yii\widgets\ActiveForm $form
 */
?>

<div class="form-group g-mb-25">
    <?php $form = ActiveForm::begin([
        'type' => ActiveForm::TYPE_VERTICAL,
        'options'=>[
            'enctype'=>'multipart/form-data',
            'class'=>'g-brd-around g-brd-gray-light-v4 g-pa-30 g-mb-30'
        ],
        
    ]); 
    
    // your fileinput widget for single file upload
    echo $form->field($model, 'image')->widget(FileInput::classname(), [
        'options'=>['accept'=>'image/*', 'class'=>'form-group g-mb-25'],
        'pluginOptions'=>['allowedFileExtensions'=>['jpg','gif','png','jpeg']
            
    ]]); 
    
    // render a delete image button 
//    if (!$model->isNewRecord) { 
//        echo Html::a('Delete', ['/product-image/delete'], ['class'=>'btn btn-danger']);
//    }      
//
//    echo Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'),
//        ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
//    );
    ActiveForm::end(); ?>

</div>
