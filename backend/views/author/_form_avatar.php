<?php

use budyaga\cropper\Widget;
use kartik\widgets\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 * @var \common\models\Author $model
 * @var yii\widgets\ActiveForm $form
 */
?>

<div class="author-form">

    <?php $form = ActiveForm::begin(['type' => ActiveForm::TYPE_HORIZONTAL]); 

    echo $form->field($model, 'file_name')->widget(Widget::className(), [
        'uploadUrl' => Url::toRoute('/author/avatar'),
        'width'=> '400',
        'height'=> '400' ,
        //'maxSize'=> 4097152,
        'cropAreaWidth'=> '100%',
        'cropAreaHeight'=> '600px', 
    ]); 
    
    echo Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'),
        ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
    );
        

    ActiveForm::end(); ?>

</div>
