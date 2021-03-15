<?php

use yii\helpers\Html;

use backend\models\Applicant;
use dosamigos\chartjs\ChartJs;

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
    </div>  
</div>
<!-- /.row -->

<?php
//foreach ($dateList as $i=>$value) {
//    //echo date('Y', strtotime($value)).'<br>';
//    //echo date('m', strtotime($value)).'<br>';
//    echo date('d-m', strtotime($value)).'<br>';
//}
?>



<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                Blog Chart 
            </div>            
        </div>
    </div>
    <div class="panel-body">
        
        <?=                
            $this->render('form/_form_yearly', [
                'model'=>$model,
                'yearList'=>$yearList,
            ]);                        
        ?>          
     
        <div class="row">
            <div class="col-md-8">
                <?= ChartJs::widget([
                    'type' => 'line',
                    'data' => [
                        'labels' => $dateList,
                        'datasets' => [
                            [
                                'label' => "Grafik Daftar",
                                'backgroundColor' => "rgba(179,181,198,0.2)",
                                'borderColor' => "rgba(179,181,198,1)",
                                'pointBackgroundColor' => "rgba(179,181,198,1)",
                                'pointBorderColor' => "#fff",
                                'pointHoverBackgroundColor' => "#fff",
                                'pointHoverBorderColor' => "rgba(179,181,198,1)",
                                'data' => $datasetDaily
                            ],
                            [
                                'label' => "Grafik Finalisasi",
                                'backgroundColor' => "rgba(60, 179, 113, 0.2)",
                                'borderColor' => "rgba(60, 179, 113, 1)",
                                'pointBackgroundColor' => "rgba(255, 0, 0, 1)",
                                'pointBorderColor' => "#fff",
                                'pointHoverBackgroundColor' => "#fff",
                                'pointHoverBorderColor' => "rgba(255, 0, 0, 1)",
                                'data' => $datasetFinal
                            ], 
                        ]
                    ]
                ]);
                ?>
                
                <br>
                <br>
                
                <div class="box-footer">
                    <div class="row">
                        <div class="col-sm-6 col-xs-12">
                            <div class="description-block border-right">
                                <span class="description-percentage text-green">Pendaftar Finalisasi</span>
                                <h5 class="description-header"><?= $countMale ?></h5>
                                <span class="description-text">Laki-laki</span>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xs-12">
                            <div class="description-block border-right">
                                <span class="description-percentage text-green">Pendaftar Finalisasi</span>
                                <h5 class="description-header"><?= $countFemale ?></h5>
                                <span class="description-text">Perempuan</span>
                            </div>
                        </div>
                    </div>
                    <!-- /.row -->
                </div>
                
            </div>
            <div class="col-md-4">
                <table class="table table-condensed">
                    <tbody>
                        <?php
                            foreach ($dateList as $i=>$value) {
                        ?>
                                <tr>
                                    <td>
                                        <?php echo $value.'-2021'; // JAN ?>                            
                                    </td>
                                    <td><span class="label label-default"><?= $datasetDaily[($i)];?></span></td>
                                    <td><span class="label label-success"><?= $datasetFinal[($i)];?></span></td>
                                </tr>                
                        <?php
                            }
                        ?>        
                    </tbody>
                </table>
            </div>
        </div>
        
        
    </div>
</div>

