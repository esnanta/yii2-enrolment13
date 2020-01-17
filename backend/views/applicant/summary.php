<?php

use yii\helpers\Html;

use backend\models\Applicant as ApplicantStanding;

$this->title = 'Dashboard';
?>
<!-- Info boxes -->
<div class="row">
    
    <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-aqua">
            <div class="inner">
                <h3><?=Blog::find()->count();?></h3>

                <p>Jumlah Blog</p>
            </div>
            <div class="icon">
                <i class="ion ion-ios-list"></i>
            </div>
            <?= Html::a('More info <i class="fa fa-arrow-circle-right"></i>', ['blog/index'],['class'=>'small-box-footer']); ?>
        </div>
    </div>    
    
    <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-green">
            <div class="inner">
                <h3><?=Comment::find()->count();?></h3>

                <p>Jumlah Komentar</p>
            </div>
            <div class="icon">
                <i class="ion ion-ios-chatbubble"></i>
            </div>
            <?= Html::a('More info <i class="fa fa-arrow-circle-right"></i>', ['comment/index'],['class'=>'small-box-footer']); ?>
        </div>
    </div>    

    <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-yellow">
            <div class="inner">
                <h3><?=Archive::find()->count();?></h3>

                <p>Jumlah Arsip</p>
            </div>
            <div class="icon">
                <i class="ion ion-ios-folder"></i>
            </div>
            <?= Html::a('More info <i class="fa fa-arrow-circle-right"></i>', ['archive/index'],['class'=>'small-box-footer']); ?>
        </div>
    </div>    
    
    <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-red">
            <div class="inner">
                <h3><?=Staff::find()->count();?></h3>

                <p>Jumlah Staff</p>
            </div>
            <div class="icon">
                <i class="ion ion-ios-person"></i>
            </div>
            <?= Html::a('More info <i class="fa fa-arrow-circle-right"></i>', ['staff/index'],['class'=>'small-box-footer']); ?>
        </div>
    </div>        `    
    
    
    
</div>
<!-- /.row -->
