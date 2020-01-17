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

$this->title = Yii::t('user', 'Sign up');
//$this->params['breadcrumbs'][] = $this->title;
?>




<!-- Signup -->
<section class="container g-py-100">
    <div class="row justify-content-center">
        <div class="col-md-4 col-md-offset-4 col-sm-6 col-sm-offset-3">
            <div class="g-brd-around g-brd-gray-light-v4 rounded g-py-40 g-px-30">
                
                <div class="panel panel-default margin-top-20 margin-bottom-20">
                    <div class="panel-heading">
                        <h3 class="panel-title"><i class="fa fa-pencil-square-o"></i> <?= Html::encode($this->title) ?></h3>
                    </div>     
                    
                    <div class="panel-body">
                        <?php $form = ActiveForm::begin([
                            'id' => 'registration-form',
                            'enableAjaxValidation' => true,
                            'enableClientValidation' => false,
                        ]); ?>

                        <?= $form->field($model, 'email', ['addon' => ['prepend' => ['content'=>'<i class="fa fa-envelope"></i>']]]); ?>

                        <?= $form->field($model, 'username', ['addon' => ['prepend' => ['content'=>'<i class="fa fa-user"></i>']]]); ?>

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









