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

$this->title = Yii::t('user', 'Daftar Akun');
//$this->params['breadcrumbs'][] = $this->title;
$model->username = 'dummy';

$dateToday          = time();
$dateDue            = strtotime(Yii::$app->params['Register_Date_Due']);
$dateStart          = strtotime(Yii::$app->params['Register_Date_Start']);
$dateDueFormatted   = Yii::$app->formatter->format($dateDue, 'date');
$dateStartFormatted = Yii::$app->formatter->format($dateStart, 'date');

?>

<section class="g-bg-secondary">
    <div class="container g-pt-50 g-pb-20">
        
        <?= $this->render('/_alert', ['module' => Yii::$app->getModule('user')]) ?>
        
        <div class="row justify-content-between">
            <div class="col-md-6 col-lg-5 flex-md-unordered align-self-center g-mb-80">

                <div class="mb-5">
                    <h1 class="h3 g-font-weight-600 mb-3">
                        Petunjuk Daftar Akun <br>
                        Penerimaan Siswa Baru
                    </h1>
                    <p class="g-color-gray-dark-v5 g-font-size-12 text-uppercase">
                        <?= "Sudah punya akun? " . Html::a(Yii::t('user', 'Login'), ['/user/security/login']) ?>
                    </p>
                </div>

                <div class="row">
                    <div class="col-md-11 col-lg-9">
                        <!-- Icon Blocks -->
                        <div class="media mb-4">
                            <div class="d-flex mr-4">
                                <span class="align-self-center u-icon-v1 u-icon-size--lg g-color-primary">
                                    <i class="icon-communication-025 u-line-icon-pro"></i>
                                </span>
                            </div>
                            <div class="media-body align-self-center">
                                <p class="g-color-gray-dark-v5 mb-0">
                                    Isilah dengan email aktif. Link aktivasi akan dikirim 
                                    ke alamat email yang anda daftarkan.
                                </p>
                            </div>
                        </div>
                        <!-- End Icon Blocks -->

                        <!-- Icon Blocks -->
                        <div class="media mb-4">
                            <div class="d-flex mr-4">
                                <span class="align-self-center u-icon-v1 u-icon-size--lg g-color-primary">
                                    <i class="icon-education-007 u-line-icon-pro"></i>
                                </span>
                            </div>
                            <div class="media-body align-self-center">
                                <p class="g-color-gray-dark-v5 mb-0">
                                    Periksa kotak surat email anda dan klik link yang 
                                    dikirim untuk proses aktivasi akun.
                                </p>
                            </div>
                        </div>
                        <!-- End Icon Blocks -->
                        
                        <!-- Icon Blocks -->
                        <div class="media mb-4">
                            <div class="d-flex mr-4">
                                <span class="align-self-center u-icon-v1 u-icon-size--lg g-color-primary">
                                    <i class="icon-education-141 u-line-icon-pro"></i>
                                </span>
                            </div>
                            <div class="media-body align-self-center">
                                <p class="g-color-gray-dark-v5 mb-0">
                                    Login hanya bisa dilakukan setelah melakukan aktivasi email.
                                </p>
                            </div>
                        </div>
                        <!-- End Icon Blocks -->

                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-5 flex-md-unordered align-self-center g-mb-10">
                <div class="u-shadow-v21 g-bg-white rounded g-pa-50">
                    <div class="mb-5">
                        <header class="text-center mb-4">
                            <h2 class="h2 g-color-black g-font-weight-600">
                                <?= Html::encode($this->title) ?>
                            </h2>
                        </header>
                    </div>

                    <?php if ($dateToday > $dateDue) { ?>

                        <div class="mb-5">
                            <h1 class="h3 g-font-weight-600 mb-3">Mohon Maaf</h1>
                            <p class="g-color-gray-dark-v5 g-font-size-12 text-uppercase">
                                Pendaftaran ditutup tanggal : <?= $dateDueFormatted; ?>
                            </p>
                        </div>

                    <?php } else if($dateToday < $dateStart) { ?>
                        <div class="mb-5">
                            <h1 class="h3 g-font-weight-600 mb-3">Mohon Maaf</h1>
                            <p class="g-color-gray-dark-v5 g-font-size-12 text-uppercase">
                                Pendaftaran belum dibuka. Mohon Bersabar.
                                <!--dibuka tanggal : <?php //$dateStartFormatted; ?> -->
                            </p>
                        </div>
                    <?php } else { ?>

                        <?php
                        $form = ActiveForm::begin([
                                    'id' => 'registration-form',
                                    'enableAjaxValidation' => true,
                                    'enableClientValidation' => false,
                                    'validateOnBlur' => false,
                                    'validateOnType' => false,
                                    'validateOnChange' => false,
                                ])
                        ?>

                        
                        <?=
                        $form->field($model, 'email',
                                [
                                    'inputOptions' => [
                                        //'autofocus' => 'autofocus',
                                        'tabindex' => '1',
                                        'placeholder' => 'Email'
                                    ]
                                ]
                        )->textInput(['class' => 'form-control g-color-black g-bg-white g-bg-white--focus g-brd-gray-light-v4 g-brd-primary--hover rounded g-py-15 g-px-15']);
                        ?>

                        <?= $form->field($model, 'username',
                                    ['inputOptions' => [
                                        'tabindex' => '3',
                                        'placeholder' => 'Username'
                                    ]])->hiddenInput()->label(false); ?>

                        <?php if ($module->enableGeneratingPassword == false): ?>
                            <?= $form->field($model, 'password',
                                        ['inputOptions' => [
                                                'tabindex' => '2',
                                                'placeholder' => 'Password'
                                    ]])
                                ->passwordInput(['class' => 'form-control g-color-black g-bg-white g-bg-white--focus g-brd-gray-light-v4 g-brd-primary--hover rounded g-py-15 g-px-15'])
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


                        <?= Html::submitButton(Yii::t('user', 'Daftar'), ['class' => 'btn btn-md btn-block u-btn-primary g-rounded-50 g-py-13']) ?><br>

                        <?php ActiveForm::end(); ?>

                    <?php
                    }
                    ?>

                </div>
            </div>
            
        </div>
    </div>
</section>
<!-- End register -->