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

$this->title = Yii::t('user', 'Login');
//$this->params['breadcrumbs'][] = $this->title;
?>

<section class="g-bg-secondary">
    <div class="container g-pt-50 g-pb-20">
        
        <?= $this->render('/_alert', ['module' => Yii::$app->getModule('user')]) ?>

        <div class="row justify-content-between">

            <div class="col-md-6 col-lg-5 flex-md-unordered align-self-center g-mb-80">

                <div class="mb-5">
                    <h1 class="h3 g-font-weight-600 mb-3">
                        Petunjuk Login Akun <br>
                        Penerimaan Siswa Baru
                    </h1>
                    <p class="g-color-gray-dark-v5 g-font-size-12 text-uppercase">
                        <?= "Belum punya akun? " . Html::a(Yii::t('user', 'Daftar'), ['/user/registration/register']) ?>
                    </p>
                </div>

                <div class="row">
                    <div class="col-md-11 col-lg-9">
                        <!-- Icon Blocks -->
                        <div class="media mb-4">
                            <div class="d-flex mr-4">
                                <span class="align-self-center u-icon-v1 u-icon-size--lg g-color-primary">
                                    <i class="icon-education-119 u-line-icon-pro"></i>
                                </span>
                            </div>
                            <div class="media-body align-self-center">
                                <p class="g-color-gray-dark-v5 mb-0">
                                    Isilah dengan email yang telah didaftarkan 
                                    dan <strong>diaktivasi</strong>.
                                </p>
                            </div>
                        </div>
                        <!-- End Icon Blocks -->
                        
                        <!-- Icon Blocks -->
                        <div class="media mb-4">
                            <div class="d-flex mr-4">
                                <span class="align-self-center u-icon-v1 u-icon-size--lg g-color-primary">
                                    <i class="icon-real-estate-028 u-line-icon-pro"></i>
                                </span>
                            </div>
                            <div class="media-body align-self-center">
                                <p class="g-color-gray-dark-v5 mb-0">
                                    Apabila belum diaktivasi, bisa  
                                    konfirmasi dengan <?=Html::a(Yii::t('user', 'kirim ulang kode'), ['/user/registration/resend']);?>.
                                </p>
                            </div>
                        </div>
                        <!-- End Icon Blocks -->
                        
                        <!-- Icon Blocks -->
                        <div class="media mb-4">
                            <div class="d-flex mr-4">
                                <span class="align-self-center u-icon-v1 u-icon-size--lg g-color-primary">
                                    <i class="icon-education-157 u-line-icon-pro"></i>
                                </span>
                            </div>
                            <div class="media-body align-self-center">
                                <p class="g-color-gray-dark-v5 mb-0">
                                    Jangan lupa siapkan dokumen Akte Kelahiran, Kartu Keluarga, dan
                                    raport sekolah.
                                </p>
                            </div>
                        </div>
                        <!-- End Icon Blocks -->
                        
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-5 flex-md-unordered align-self-center g-mb-10">
                <div class="u-shadow-v21 g-bg-white rounded g-pa-50">
                    <header class="text-center mb-4">
                        <span class="u-label g-bg-blue g-rounded-20 g-px-15 g-mr-10 g-mb-15">
                            <h2 class="h2 g-color-black g-font-weight-600">
                                <span style="color:white"><?= Html::encode($this->title) ?></span>
                            </h2>
                        </span>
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
                                        'tabindex' => '1',
                                        'placeholder'=>'Email'
                                    ]]
                                )->textInput(['class' => 'form-control g-color-black g-bg-white g-bg-white--focus g-brd-gray-light-v4 g-brd-primary--hover rounded g-py-15 g-px-15'])
                                    ->label('Email');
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
                                        'tabindex' => '2',
                                        'placeholder'=>'Password'
                                    ]])
                                    ->passwordInput(['class' => 'form-control g-color-black g-bg-white g-bg-white--focus g-brd-gray-light-v4 g-brd-primary--hover rounded g-py-15 g-px-15'])
                                    ->label(
                                        Yii::t('user', 'Password')
                                        . ($module->enablePasswordRecovery ?
                                            ' (' . Html::a(
                                                Yii::t('user', 'Forgot password?'),
                                                ['/user/recovery/request'],
                                                ['tabindex' => '5']
                                            )
                                            . ')' : '')
                                    )
                                ?>
                            <?php endif ?>

<!--                            <div class="row justify-content-between">
                                <div class="col align-self-center text-right">-->
                                    <?php 
//                                    ($module->enablePasswordRecovery) ?
//                                                Html::a('Lupa password?', ['/user/recovery/request'], ['class' => 'g-font-size-12']) :
//                                                '';
                                    ?>
<!--                                </div>
                            </div>-->
                        </div>

                        <div class="mb-4">

                            <?= Html::submitButton(
                                Yii::t('user', 'Sign In'),
                                ['class' => 'btn btn-md btn-block u-btn-blue g-rounded-50 g-py-13', 'tabindex' => '4']
                            ) ?>

                        </div>
                    </form>
                    <!-- End Form -->

                    <?php ActiveForm::end(); ?>

                    <footer class="text-center">
                        <?php if ($module->enableRegistration): ?>
                            <p class="g-color-gray-dark-v5 mb-0">
                                <strong>
                                <?= "Belum punya akun? ".Html::a(Yii::t('user', 'daftar'), ['/user/registration/register']) ?>
                                </strong>
                            </p>
                        <?php endif ?>
                        <?php if ($module->enableConfirmation): ?>
                            <p class="g-color-gray-dark-v5 mb-0">
                                <?= "Belum konfirmasi kode email? ".Html::a(Yii::t('user', 'kirim ulang'), ['/user/registration/resend']) ?>
                            </p>
                        <?php endif ?>
                        <?php
                            //LOGIN VIA AKUN MEDIA SOSIAL
                            Connect::widget([ 'baseAuthUrl' => ['/user/security/auth'],])
                        ?>
                    </footer>
                </div>
            </div>
            
        </div>
    </div>
</section>
<!-- End Login -->


