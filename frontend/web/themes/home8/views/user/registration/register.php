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

$this->title = Yii::t('user', 'Pendaftaran');
//$this->params['breadcrumbs'][] = $this->title;
$model->username = 'dummy';

$dateToday          = time();
$dateDue            = strtotime(Yii::$app->params['Register_Date_Due']);
$dateDueFormatted   = Yii::$app->formatter->format($dateDue, 'date');

?>




<!-- Signup -->
<section class="container g-py-100">
    <div class="row justify-content-center">
        <div class="col-md-6 col-md-offset-3 col-sm-6 col-sm-offset-3">
            <div class="g-brd-around g-brd-gray-light-v4 rounded g-py-40 g-px-30">
                
                <div class="panel panel-primary margin-top-20 margin-bottom-20">
                    <div class="panel-heading">
                        <h3 class="panel-title"><i class="fa fa-pencil-square-o"></i> <?= Html::encode($this->title) ?></h3>
                    </div>     
                    
                    <div class="panel-body">
                        <?php
                            if($dateToday > $dateDue){
                        ?>
                                <div class="tag-box tag-box-v2">
                                    <h3>Mohon Maaf</h3>
                                    <p>Pendaftaran telah ditutup.</p>
                                    <p>Due : <?= $dateDueFormatted ;?></p>
                                </div>                           
                        <?php
                            }
                            else{
                        ?>
                                <div class="tag-box tag-box-v2">
                                    <p>Isilah dengan email aktif untuk membuat akun.</p>
                                    <p>Link aktivasi akan dikirim ke alamat email yang didaftarkan.</p>
                                    <p>Periksa email anda, dan klik link yang telah dikirm untuk mengaktifkan akun.</p>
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
                        
                        <?php
                            }
                        ?>
                    </div>
                </div>                

                                      

                <footer class="text-center">
                    <p class="g-color-gray-dark-v5 g-font-size-13 mb-0">
                        <?= "Sudah punya akun? ".Html::a(Yii::t('user', 'Login'), ['/user/security/login']) ?>
                    </p>                    
                </footer>
            </div>
        </div>
    </div>
</section>
<!-- End Signup -->









