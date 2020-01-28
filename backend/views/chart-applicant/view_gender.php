<?php

/* @var $this yii\web\View */

$this->title = 'Charts';
use dosamigos\chartjs\ChartJs;
?>

<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Chart Berdasarkan Jenis Kelamin
            <div class="pull-right">
                <i class="fa fa-info"></i> Sudah Finalisasi
            </div>            
        </div>
    </div>
    <div class="panel-body">        
        <div class="col-md-3"></div>
        <div class="col-md-6">
            
            <table class="table table-hover">
                <tr>
                    <td><strong>Laki-laki</strong></td>
                    <td><span class="label label-primary"><?= $datasetMale[0];?></span></td>
                </tr>
                <tr>
                    <td><strong>Perempuan</strong></td>
                    <td><span class="label label-success"><?= $datasetFemale[0];?></span></td>
                </tr>      
                <tr>
                    <td><strong>Total</strong></td>
                    <td><span class="label label-default"><?= $datasetMale[0]+$datasetFemale[0];?></span></td>
                </tr>                  
            </table>             
            
            <?= 
                ChartJs::widget([
                    'type' => 'pie',
                    'data' => [
                        'labels' => ['Laki-laki','Perempuan'],
                        'datasets' => [
                            [
                                'label' => 'level',
                                'data' => [$datasetMale,$datasetFemale],
                                'backgroundColor' => ['blue', 'green'],

                            ],
                        ],
                    ],
                ]);        
            ?>    
        </div>
        <div class="col-md-3"></div>

    </div>
</div>
