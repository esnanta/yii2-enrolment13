<?php

/* @var $this yii\web\View */

$this->title = 'Charts';
use dosamigos\chartjs\ChartJs;
?>

<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Chart Status Anak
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
                    <td><strong>Approved</strong></td>
                    <td><span class="label label-primary"><?= $datasetApprove[0];?></span></td>
                </tr>                 
                <tr>
                    <td><strong>Unconfirm</strong></td>
                    <td><span class="label label-warning"><?= $datasetUnconfirm[0];?></span></td>
                </tr>  
                <tr>
                    <td><strong>Rejected</strong></td>
                    <td><span class="label label-danger"><?= $datasetReject[0];?></span></td>
                </tr>                   
                <tr>
                    <td><strong>Total</strong></td>
                    <td><span class="label label-default"><?= $datasetUnconfirm[0]+$datasetApprove[0]+$datasetReject[0];?></span></td>
                </tr>                  
            </table>             
            
            <?= 
                ChartJs::widget([
                    'type' => 'pie',
                    'data' => [
                        'labels' => ['Approved','Unconfirm','Rejected'],
                        'datasets' => [
                            [
                                'label' => 'level',
                                'data' => [$datasetApprove,$datasetUnconfirm,$datasetReject],
                                'backgroundColor' => ['blue','yellow','red'],

                            ],
                        ],
                    ],
                ]);        
            ?>    
        </div>
        <div class="col-md-3"></div>

    </div>
</div>
