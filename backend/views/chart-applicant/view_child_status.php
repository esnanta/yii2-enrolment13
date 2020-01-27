<?php

/* @var $this yii\web\View */

$this->title = 'Charts';
use dosamigos\chartjs\ChartJs;
?>

<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Chart Berdasarkan Status Anak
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
                    <td><strong>Anak Kandung</strong></td>
                    <td><span class="label label-primary"><?= $datasetBiological[0];?></span></td>
                </tr>
                <tr>
                    <td><strong>Anak Angkat</strong></td>
                    <td><span class="label label-success"><?= $datasetAdopted[0];?></span></td>
                </tr>   
                <tr>
                    <td><strong>Anak Tiri</strong></td>
                    <td><span class="label label-warning"><?= $datasetStep[0];?></span></td>
                </tr>                   
                <tr>
                    <td><strong>Total</strong></td>
                    <td><span class="label label-danger"><?= $datasetBiological[0]+$datasetAdopted[0]+$datasetStep[0];?></span></td>
                </tr>                  
            </table>             
            
            <?= 
                ChartJs::widget([
                    'type' => 'pie',
                    'data' => [
                        'labels' => ['Kandung','Adopsi','Angkat'],
                        'datasets' => [
                            [
                                'label' => 'level',
                                'data' => [$datasetBiological,$datasetAdopted,$datasetStep],
                                'backgroundColor' => ['blue', 'green','yellow'],

                            ],
                        ],
                    ],
                ]);        
            ?>    
        </div>
        <div class="col-md-3"></div>

    </div>
</div>
