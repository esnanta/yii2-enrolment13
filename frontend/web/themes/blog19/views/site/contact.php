<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \frontend\models\ContactForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\captcha\Captcha;

//$this->title = 'Contact';
//$this->params['breadcrumbs'][] = $this->title;
?>


<div class="row margin-bottom-30">
    <div class="col-md-8 mb-margin-bottom-30">
        <h2 class="title-v4">Contact Form</h2>

            
        <p>Email will be sent to <strong><?= $office->email;?></strong></p>
        
            <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>

                <?= $form->field($model, 'name')->textInput(['autofocus' => true])->input('name', ['placeholder' => "Enter Your Name"])  ?>

                <?= $form->field($model, 'email')->textInput()->input('email', ['placeholder' => "Enter Your Email"]) ?>

                <?= $form->field($model, 'subject')->input('subject', ['placeholder' => "Enter Subject/Title"])  ?>

                <?= $form->field($model, 'body')->textArea(['rows' => 6]) ?>

                <?= $form->field($model, 'verifyCode')->widget(Captcha::className(), [
                    'template' => '<div class="row"><div class="col-lg-3">{image}</div><div class="col-lg-6">{input}</div></div>',
                ]) ?>

                <div class="form-group">
                    <?= Html::submitButton('Submit', ['class' => 'btn btn-primary', 'name' => 'contact-button']) ?>
                </div>

            <?php ActiveForm::end(); ?>        
        
    </div><!--/col-md-9-->

    <div class="col-md-4">
        <!-- Contacts -->
        <h2 class="title-v4">Office</h2>
        <ul class="list-unstyled who margin-bottom-30">
            <li><i class="fa fa-home" style="color:#e74c3c"></i><?=$office->title?></li>
            <li><i class="fa fa-envelope" style="color:#e74c3c"></i><?=$office->email?></li>
            <li><i class="fa fa-phone" style="color:#e74c3c"></i><?=$office->phone_number?></li>
            <li><i class="fa fa-globe" style="color:#e74c3c"></i><?=$office->address?></li>
        </ul>
        <p><?=$office->description?></p>
    </div><!--/col-md-3-->
</div><!--/row-->