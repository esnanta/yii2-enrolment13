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
use yii\widgets\ActiveForm;

/**
 * @var yii\web\View $this
 * @var yii\widgets\ActiveForm $form
 * @var dektrium\user\models\RecoveryForm $model
 */

$this->title = Yii::t('user', 'Recover your password');
//$this->params['breadcrumbs'][] = $this->title;
?>



<section class="g-bg-secondary">
    <div class="container g-pt-50 g-pb-20">
        <div class="row justify-content-between">
            <div class="col-md-6 flex-md-first  g-mb-80">
                <div class="mb-5">
                    <h1 class="h3 g-font-weight-600 mb-3">Recover your password</h1>
                    <p class="g-color-gray-dark-v5 g-font-size-12 text-uppercase">
                        Atur ulang password akun
                    </p>
                </div>

                <div class="row">
                    <div class="col-md-11 col-lg-9">
                        <!-- Icon Blocks -->
                        <div class="media mb-4">
                            <div class="d-flex mr-4">
                                <span class="align-self-center u-icon-v1 u-icon-size--lg g-color-primary">
                                    <i class="icon-hotel-restaurant-002 u-line-icon-pro"></i>
                                </span>
                            </div>
                            <div class="media-body align-self-center">
                                <p class="g-color-gray-dark-v5 mb-0">
                                    Masukkan email yang sudah didaftarkan, lalu klik 'Continue'.
                                    Link pengaturan ulang akan dikirim ke alamat email. 
                                </p>
                            </div>
                        </div>
                        <!-- End Icon Blocks -->

                        <!-- Icon Blocks -->
                        <div class="media mb-5">
                            <div class="d-flex mr-4">
                                <span class="align-self-center u-icon-v1 u-icon-size--lg g-color-primary">
                                    <i class="icon-education-170 u-line-icon-pro"></i>
                                </span>
                            </div>
                            <div class="media-body align-self-center">
                                <p class="g-color-gray-dark-v5 mb-0">
                                    Periksa kotak masuk email, dan klik link pengaturan password
                                    yang terkirim.
                                </p>
                            </div>
                        </div>
                        <!-- End Icon Blocks -->


                        
<!--                         Testimonials
                        <blockquote class="u-blockquote-v1 g-color-gray-dark-v5 rounded g-pl-60 g-pr-30 g-py-25 g-mb-40">Look no further you came to the right place. Unify offers everything you have dreamed of in one package.</blockquote>
                        <div class="media">
                            <img class="d-flex align-self-center rounded-circle g-width-40 g-height-40 mr-3" src="../../assets/img-temp/100x100/img12.jpg" alt="Image Description">
                            <div class="media-body align-self-center">
                                <h4 class="h6 g-font-weight-600 g-mb-0">Alex Pottorf</h4>
                                <em class="g-color-gray-dark-v5 g-font-style-normal g-font-size-12">Web Developer</em>
                            </div>
                        </div>
                         End Testimonials -->
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-5 flex-md-unordered align-self-center g-mb-80">
                <div class="u-shadow-v21 g-bg-white rounded g-pa-50">
                    <header class="text-center mb-4">
                        <h2 class="h2 g-color-black g-font-weight-600">
                            <?= Html::encode($this->title) ?>
                        </h2>
                    </header>

                    <?php $form = ActiveForm::begin([
                        'id' => 'password-recovery--form',
                        'enableAjaxValidation' => true,
                        'enableClientValidation' => false,
                        'validateOnBlur' => false,
                        'validateOnType' => false,
                        'validateOnChange' => false,
                    ]) ?>
                    
                    <?= $form->field($model, 'email',
                        ['inputOptions' => [
                            'autofocus' => 'autofocus',
                            'tabindex' => '1',
                            'placeholder'=>'Email'
                        ]]
                    )->textInput(['class' => 'form-control g-color-black g-bg-white g-bg-white--focus g-brd-gray-light-v4 g-brd-primary--hover rounded g-py-15 g-px-15']);;
                    ?>
                    
                    <?= Html::submitButton(Yii::t('user', 'Continue'), ['class' => 'btn btn-md btn-block u-btn-primary g-rounded-50 g-py-13']) ?><br>

                <?php ActiveForm::end(); ?>                    
                    
                </div>
            </div>
            
        </div>
    </div>
</section>
<!-- End Login -->