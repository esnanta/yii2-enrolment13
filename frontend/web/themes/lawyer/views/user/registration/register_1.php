<?php

/*
 * This file is part of the Dektrium project.
 *
 * (c) Dektrium project <http://github.com/dektrium>
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

use yii\helpers\Html;
use kartik\widgets\ActiveForm;

/**
 * @var yii\web\View $this
 * @var dektrium\user\models\User $model
 * @var dektrium\user\Module $module
 */

$this->title = Yii::t('user', 'Registration');
//$this->params['breadcrumbs'][] = $this->title;
$model->username = 'dummy';
?>


<div class="row space-xlg-hor equal-height-columns margin-top-20">
    <!--login Block-->
    <div class="form-block login-block col-md-6 col-sm-12 rounded-left equal-height-column">
        <div class="form-block-header">
            <h2 class="margin-bottom-15">Sign In</h2>
        </div>

        <div class="input-group margin-bottom-20">
            <span class="input-group-addon rounded-left"><i class="icon-user color-white"></i></span>
            <input type="text" class="form-control rounded-right" placeholder="Username">
        </div>

        <div class="input-group margin-bottom-20">
            <span class="input-group-addon rounded-left"><i class="icon-lock color-white"></i></span>
            <input type="password" class="form-control rounded-right" placeholder="Password">
        </div>

        <div class="row margin-bottom-70">
            <div class="col-md-12">
                <button type="submit" class="btn-u btn-block rounded">Sign In</button>
            </div>
        </div>
        <div class="social-login">
            <div class="or rounded-x">Or</div>
            <ul class="list-unstyled">
                <li>
                    <button class="btn rounded btn-block btn-lg btn-facebook-inversed margin-bottom-20">
                        <i class="fa fa-facebook"></i> Sign in with Facebook
                    </button>
                </li>
                <li>
                    <button class="btn rounded btn-block btn-lg btn-twitter-inversed">
                        <i class="fa fa-twitter"></i> Sign in with Twitter
                    </button>
                </li>
            </ul>
        </div>
    </div>
    <!--End login Block-->

    <!--Reg Block-->
    <div class="col-md-6 col-sm-12 rounded-right equal-height-column">

                <div class="panel panel-primary margin-top-20 margin-bottom-20">
                    <div class="panel-heading">
                        <h3 class="panel-title"><i class="fa fa-pencil-square-o"></i> <?= Html::encode($this->title) ?></h3>
                    </div>     
                    
                    <div class="panel-body">
                        <?php
                        
                            $dateToday  = time();
                            $dateDue    = strtotime(Yii::$app->params['Register_Date_Due']);
                        
                            echo Yii::$app->formatter->format($dateDue, 'date');
                            
                            if($dateToday > $dateDue){
                                echo 'Telat bung';
                            }
                        ?>
                        <div class="tag-box tag-box-v2">
                            <p>Isilah dengan email aktif untuk membuat akun.
                            Link aktivasi akan dikirim ke alamat email yang didaftarkan.
                            Mohon diperiksa.
                            </p>
                        </div>                        
                        
                        <?php $form = ActiveForm::begin([
                            'id' => 'registration-form',
                            'enableAjaxValidation' => true,
                            'enableClientValidation' => false,
                        ]); ?>

                        <?= $form->field($model, 'email', ['addon' => ['prepend' => ['content'=>'<i class="fa fa-envelope"></i>']]]); ?>

                        <?= $form->field($model, 'username')->hiddenInput()->label(false); ?>

                        <?php if ($module->enableGeneratingPassword == false): ?>
                            <?= $form->field($model, 'password', ['addon' => ['prepend' => ['content'=>'<i class="fa fa-lock"></i>']]])->passwordInput() ?>
                        <?php endif ?>

                        <?= Html::submitButton(Yii::t('user', 'Sign up'), ['class' => 'btn btn-primary btn-block']) ?>

                        <?php ActiveForm::end(); ?>  
                    </div>
                </div>                

                                      

                <footer class="text-center">
                    <p class="g-color-gray-dark-v5 g-font-size-13 mb-0">
                        <?= "Already have an account? ".Html::a(Yii::t('user', 'Login'), ['/user/security/login']) ?>
                    </p>                    
                </footer>        
        
        
        
    </div>
    <!--End Reg Block-->
</div>

<!-- Signup -->
<section class="container g-py-100">
    <div class="row justify-content-center">
        <div class="col-md-4 col-md-offset-4 col-sm-6 col-sm-offset-3">
            <div class="g-brd-around g-brd-gray-light-v4 rounded g-py-40 g-px-30">
                
                
                
                
                
                
                
                
                
                
                <div class="panel panel-primary margin-top-20 margin-bottom-20">
                    <div class="panel-heading">
                        <h3 class="panel-title"><i class="fa fa-pencil-square-o"></i> <?= Html::encode($this->title) ?></h3>
                    </div>     
                    
                    <div class="panel-body">
                        <?php
                        
                            $dateToday  = time();
                            $dateDue    = strtotime(Yii::$app->params['Register_Date_Due']);
                        
                            echo Yii::$app->formatter->format($dateDue, 'date');
                            
                            if($dateToday > $dateDue){
                                echo 'Telat bung';
                            }
                        ?>
                        <div class="tag-box tag-box-v2">
                            <p>Isilah dengan email aktif untuk membuat akun.
                            Link aktivasi akan dikirim ke alamat email yang didaftarkan.
                            Mohon diperiksa.
                            </p>
                        </div>                        
                        
                        <?php $form = ActiveForm::begin([
                            'id' => 'registration-form',
                            'enableAjaxValidation' => true,
                            'enableClientValidation' => false,
                        ]); ?>

                        <?= $form->field($model, 'email', ['addon' => ['prepend' => ['content'=>'<i class="fa fa-envelope"></i>']]]); ?>

                        <?= $form->field($model, 'username')->hiddenInput()->label(false); ?>

                        <?php if ($module->enableGeneratingPassword == false): ?>
                            <?= $form->field($model, 'password', ['addon' => ['prepend' => ['content'=>'<i class="fa fa-lock"></i>']]])->passwordInput() ?>
                        <?php endif ?>

                        <?= Html::submitButton(Yii::t('user', 'Sign up'), ['class' => 'btn btn-primary btn-block']) ?>

                        <?php ActiveForm::end(); ?>  
                    </div>
                </div>                

                                      

                <footer class="text-center">
                    <p class="g-color-gray-dark-v5 g-font-size-13 mb-0">
                        <?= "Already have an account? ".Html::a(Yii::t('user', 'Login'), ['/user/security/login']) ?>
                    </p>                    
                </footer>
            </div>
        </div>
    </div>
</section>
<!-- End Signup -->









