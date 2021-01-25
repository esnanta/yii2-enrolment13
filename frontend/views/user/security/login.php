<?php

/*
 * This file is part of the Dektrium project.
 *
 * (c) Dektrium project <http://github.com/dektrium>
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

use dektrium\user\widgets\Connect;
use dektrium\user\models\LoginForm;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/**
 * @var yii\web\View $this
 * @var dektrium\user\models\LoginForm $model
 * @var dektrium\user\Module $module
 */

$this->title = Yii::t('user', 'Sign in');
//$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('/_alert', ['module' => Yii::$app->getModule('user')]) ?>



<section class="g-bg-secondary">
    <div class="container g-pt-50 g-pb-20">
        <div class="row justify-content-between">
            <div class="col-md-6 col-lg-5 flex-md-unordered align-self-center g-mb-80">
                <div class="u-shadow-v21 g-bg-white rounded g-pa-50">
                    <header class="text-center mb-4">
                        <h2 class="h2 g-color-black g-font-weight-600">
                            <?= Html::encode($this->title) ?>
                        </h2>
                    </header>
                    
                    <?php $form = ActiveForm::begin([
                        'id' => 'login-form',
                        'enableAjaxValidation' => true,
                        'enableClientValidation' => false,
                        'validateOnBlur' => false,
                        'validateOnType' => false,
                        'validateOnChange' => false,
                    ]) ?> 
                    
                    
                    <form class="g-py-15">
                        <div class="mb-4">
                            
                            <?php if ($module->debug): ?>
                                <?= $form->field($model, 'login', [
                                    'inputOptions' => [
                                        'autofocus' => 'autofocus',
                                        'class' => 'form-control',
                                        'tabindex' => '1']])->dropDownList(LoginForm::loginList());
                                ?>

                            <?php else: ?>
                                <?= $form->field($model, 'login',
                                    ['inputOptions' => [
                                        'autofocus' => 'autofocus', 
                                        'class' => 'form-control g-color-black g-bg-white g-bg-white--focus g-brd-gray-light-v4 g-brd-primary--hover rounded g-py-15 g-px-15', 
                                        'tabindex' => '1',
                                        'placeholder'=>'Email'
                                    ]]
                                );
                                ?>
                            <?php endif ?>                            
                        </div>

                        <div class="g-mb-35">
                            
                            <?php if ($module->debug): ?>
                                <div class="alert alert-warning">
                                    <?= Yii::t('user', 'Password is not necessary because the module is in DEBUG mode.'); ?>
                                </div>
                            <?php else: ?>
                                <?= $form->field(
                                    $model,
                                    'password',
                                    ['inputOptions' => [
                                        'class' => 'form-control g-color-black g-bg-white g-bg-white--focus g-brd-gray-light-v4 g-brd-primary--hover rounded g-py-15 g-px-15 mb-3', 
                                        'tabindex' => '2',
                                        'placeholder'=>'Password'
                                    ]])
                                    ->passwordInput()
//                                    ->label(
//                                        Yii::t('user', 'Password')
//                                        . ($module->enablePasswordRecovery ?
//                                            ' (' . Html::a(
//                                                Yii::t('user', 'Forgot password?'),
//                                                ['/user/recovery/request'],
//                                                ['tabindex' => '5']
//                                            )
//                                            . ')' : '')
//                                    ) 
                                ?>
                            <?php endif ?>                            
                            
                            <div class="row justify-content-between">
                                <div class="col align-self-center text-right">
                                    <?= ($module->enablePasswordRecovery) ?
                                                Html::a('Forgot password?', ['/user/recovery/request'], ['class' => 'g-font-size-12']) :
                                                '';
                                    ?>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            
                            <?= Html::submitButton(
                                Yii::t('user', 'Sign in'),
                                ['class' => 'btn btn-md btn-block u-btn-primary g-rounded-50 g-py-13', 'tabindex' => '4']
                            ) ?>                            
                            
                        </div>
                    </form>
                    <!-- End Form -->

                <?php ActiveForm::end(); ?>
                    
                    
                    
                    
                    
                    
                    
                    
                <footer class="text-center">
                    <?php if ($module->enableRegistration): ?>
                        <p class="g-color-gray-dark-v5 mb-0">
                            <?= "Don't have an account? ".Html::a(Yii::t('user', 'signup'), ['/user/registration/register']) ?>
                        </p>
                    <?php endif ?>                    
                    
                    <?php if ($module->enableConfirmation): ?>
                        <p class="g-color-gray-dark-v5 mb-0">
                            <?= "Didn't receive confirmation message? ".Html::a(Yii::t('user', 'resend'), ['/user/registration/resend']) ?>
                        </p>
                    <?php endif ?>
                    <?= Connect::widget([
                        'baseAuthUrl' => ['/user/security/auth'],
                    ]) ?>                    
                </footer>

    
                </div>
            </div>

            <div class="col-md-6 flex-md-first align-self-center g-mb-80">
                <div class="mb-5">
                    <h1 class="h3 g-font-weight-600 mb-3">Profitable contracts,<br>invoices &amp; payments for the best cases!</h1>
                    <p class="g-color-gray-dark-v5 g-font-size-12 text-uppercase">Trusted by 31,000+ users globally</p>
                </div>

                <div class="row">
                    <div class="col-md-11 col-lg-9">
                        <!-- Icon Blocks -->
                        <div class="media mb-4">
                            <div class="d-flex mr-4">
                                <span class="align-self-center u-icon-v1 u-icon-size--lg g-color-primary">
                                    <i class="icon-hotel-restaurant-005 u-line-icon-pro"></i>
                                </span>
                            </div>
                            <div class="media-body align-self-center">
                                <p class="g-color-gray-dark-v5 mb-0">Reliable contracts, multifanctionality &amp; best usage of Unify template</p>
                            </div>
                        </div>
                        <!-- End Icon Blocks -->

                        <!-- Icon Blocks -->
                        <div class="media mb-5">
                            <div class="d-flex mr-4">
                                <span class="align-self-center u-icon-v1 u-icon-size--lg g-color-primary">
                                    <i class="icon-finance-193 u-line-icon-pro"></i>
                                </span>
                            </div>
                            <div class="media-body align-self-center">
                                <p class="g-color-gray-dark-v5 mb-0">Secure &amp; integrated options to create individual &amp; business websites</p>
                            </div>
                        </div>
                        <!-- End Icon Blocks -->

                        <!-- Testimonials -->
                        <blockquote class="u-blockquote-v1 g-color-gray-dark-v5 rounded g-pl-60 g-pr-30 g-py-25 g-mb-40">Look no further you came to the right place. Unify offers everything you have dreamed of in one package.</blockquote>
                        <div class="media">
                            <img class="d-flex align-self-center rounded-circle g-width-40 g-height-40 mr-3" src="../../assets/img-temp/100x100/img12.jpg" alt="Image Description">
                            <div class="media-body align-self-center">
                                <h4 class="h6 g-font-weight-600 g-mb-0">Alex Pottorf</h4>
                                <em class="g-color-gray-dark-v5 g-font-style-normal g-font-size-12">Web Developer</em>
                            </div>
                        </div>
                        <!-- End Testimonials -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Login -->


