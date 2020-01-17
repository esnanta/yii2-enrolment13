<?php

/* @var $this yii\web\View */
/* @var $model yii\bootstrap\ActiveForm */
/* @var $model \frontend\models\ContactForm */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\captcha\Captcha;

use backend\models\Office as Office;

//$this->title = 'Contact';
//$this->params['breadcrumbs'][] = $this->title;

$office         = Office::findOne(1);
?>

<style>
    .contact-form .required{
        color:#000000;
        display:inline;
    }
</style>


<div class="page-wrapper">  
    
    <div class="page-content">
        <div class="row">           
            <article class="contact-form col-lg-8 col-md-7  col-12 page-row">
                
            <header class="page-heading clearfix">
                <h1 class="heading-title pull-left">Contact Us</h1>
            </header>                    
                
            <p class="help-block">Email will be sent to <strong><?= $office->email;?></strong></p>
                <?php $form = ActiveForm::begin();?>
                    <div class="form-group name">
                        <?= $form->field($model, 'name')->textInput(['autofocus' => true])->input('name', ['placeholder' => "Enter Your Name", 'class' => 'form-control'])  ?>                    
                    </div>
                    <div class="form-group email">
                        <?= $form->field($model, 'email')->textInput()->input('email', ['placeholder' => "Enter Your Email"]) ?>
                    </div><!--//form-group-->

                    <div class="form-group phone">
                        <?= $form->field($model, 'subject')->input('subject', ['placeholder' => "Enter Subject/Title"])  ?>
                    </div>

                    <div class="form-group Message">
                        <?= $form->field($model, 'body')->textArea(['rows' => 6]) ?>
                    </div>                        

                    <?= $form->field($model, 'verifyCode')->widget(Captcha::className(), [
                        'template' => '<div class="row"><div class="col-lg-3">{image}</div><div class="col-lg-9">{input}</div></div>',
                    ]) ?>

                    <div class="form-group">
                        <?= Html::submitButton('Submit', ['class' => 'btn btn-theme']) ?>
                    </div>

                <?php ActiveForm::end(); ?>                   
            </article>
            
            <aside class="page-sidebar  col-lg-3 offset-lg-1 col-md-4 offset-md-1">
                <section class="widget has-divider">
                    <h3 class="title"><?= $office->title;?></h3>
                    <p><?= $office->description;?></p>
                </section><!--//widget-->   

                <section class="widget has-divider">
                    <h3 class="title">Alamat</h3>
                    <p class="adr">
                        <span class="adr-group">       
                            <span class="street-address"><?= $office->address;?></span>
                        </span>
                    </p>
                </section><!--//widget-->     

                <section class="widget">
                    <h3 class="title">All Enquiries</h3>
                    <p class="tel"><i class="fa fa-phone"></i><?= $office->phone_number;?></p>
                    <p class="email"><i class="fa fa-envelope"></i><?= $office->email;?></p>
                </section>   
            </aside><!--//page-sidebar-->
            
            
            
            
        </div>
    </div>
</div>
