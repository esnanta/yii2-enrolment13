<?php

use yii\helpers\Html;

use backend\models\Applicant;

$this->title = 'Dashboard';
?>
<!-- Info boxes -->
<div class="row">
    
    <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-aqua">
            <div class="inner">
                <h3><?=Applicant::find()->count();?></h3>

                <p>Jumlah Pendaftar</p>
            </div>
            <div class="icon">
                <i class="ion ion-ios-list"></i>
            </div>
            <?= Html::a('More info <i class="fa fa-arrow-circle-right"></i>', ['applicant/index'],['class'=>'small-box-footer']); ?>
        </div>
    </div>    
    
    <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-green">
            <div class="inner">
                <h3><?=Applicant::find()->where(['final_status'=>Applicant::FINAL_STATUS_YES])->count();?></h3>

                <p>Jumlah Finalisasi</p>
            </div>
            <div class="icon">
                <i class="ion ion-ios-chatbubble"></i>
            </div>
            <?= Html::a('More info <i class="fa fa-arrow-circle-right"></i>', ['applicant/finalize'],['class'=>'small-box-footer']); ?>
        </div>
    </div>    

    <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-yellow">
            <div class="inner">
                <h3><?=Applicant::find()->where(['approval_status'=>Applicant::APPROVAL_STATUS_UNCONFIRM])->count();?></h3>

                <p>Pendaftar Belum Dikonfirmasi</p>
            </div>
            <div class="icon">
                <i class="ion ion-ios-folder"></i>
            </div>
            <?= Html::a('More info <i class="fa fa-arrow-circle-right"></i>', ['applicant/approval'],['class'=>'small-box-footer']); ?>
        </div>
    </div>    
    
    <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-red">
            <div class="inner">
                <h3><?=Applicant::find()->where(['approval_status'=>Applicant::APPROVAL_STATUS_APPROVE])->count();?></h3>

                <p>Pendaftar Disetujui</p>
            </div>
            <div class="icon">
                <i class="ion ion-ios-person"></i>
            </div>
            <?= Html::a('More info <i class="fa fa-arrow-circle-right"></i>', ['applicant/approval'],['class'=>'small-box-footer']); ?>
        </div>
    </div>        `    

</div>
<!-- /.row -->
