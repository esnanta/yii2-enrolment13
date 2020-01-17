<?php

/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;
use common\widgets\Alert;
$this->title = $name;
?>


<!--Error Block-->
<div class="row">
    <div class="col-md-8 col-md-offset-2">
        <div class="error-v1">
            <span class="error-v1-title">404</span>
            <span><?= Html::encode($this->title) ?></span>
            <?= Alert::widget() ?>
            <?php nl2br(Html::encode($message)) ?>
            <?php
                if(Yii::$app->user->getIsGuest()){
            ?>
                <?= Html::a('<i class="fa fa-sign-in"></i> Login', ['user/security/login'], ['class' => 'btn-u btn-bordered']);?>
                <?= Html::a('<i class="fa fa-pencil-square-o"></i> Sign Up', ['user/registration/register'], ['class' => 'btn-u btn-bordered']);?>
            <?php 
                }
            ?>
        </div>
    </div>
</div>
<!--End Error Block-->