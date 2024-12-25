<?php

use bajadev\ckeditor\CKEditor;
use kartik\builder\Form;
use kartik\widgets\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var \common\models\Blog $model
 * @var yii\widgets\ActiveForm $form
 */

?>

<div class="comment-form">

    <?php $form = ActiveForm::begin(['type' => ActiveForm::TYPE_VERTICAL,'enableAjaxValidation'=>true]); 
    
    if(Yii::$app->user->isGuest==true){
        echo Form::widget([
            'model' => $model,
            'form' => $form,
            'columns' => 3,
            'attributes' => [
                'title' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Author...', 'maxlength' => 150]],
                'email' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Email...', 'maxlength' => 100]],
                'url'   => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Url...', 'maxlength' => 100]],
            ]
        ]);        
    }

    echo $form->field($model, 'content')->widget(CKEditor::className(), [
        'editorOptions' => [
            'preset' => 'basic', // basic, standard, full
            'inline' => false,
            //'filebrowserBrowseUrl' => 'browse-images',
            //'filebrowserUploadUrl' => 'upload-images',
            //'extraPlugins' => 'imageuploader',
        ],
    ]); 
    
    echo Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'),
        ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
    );
    
    ActiveForm::end(); ?>

</div>