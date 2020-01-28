<?php

/* @var $this yii\web\View */

$this->title = 'Charts';
use dosamigos\chartjs\ChartJs;
?>

<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Chart Status Sekolah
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
                    <td><strong>Negeri</strong></td>
                    <td><span class="label label-primary"><?= $datasetNational[0];?></span></td>
                    <td><strong>Swasta</strong></td>
                    <td><span class="label label-success"><?= $datasetPrivate[0];?></span></td>
                </tr>

                <tr>
                    <td><strong>Mts Negeri</strong></td>
                    <td><span class="label label-warning"><?= $datasetReligiousNational[0];?></span></td>
                    <td><strong>Mts Swasta</strong></td>
                    <td><span class="label label-danger"><?= $datasetReligiousPrivate[0];?></span></td>
                </tr>
            </table>

            <br>

            <table class="table table-hover">
                <tr>
                    <td><strong>Total</strong></td>
                    <td><span class="label label-default"><?= $datasetNational[0]+$datasetPrivate[0]+$datasetReligiousNational[0]+$datasetReligiousPrivate[0];?></span></td>
                </tr>
            </table>


            <?=
                ChartJs::widget([
                    'type' => 'pie',
                    'data' => [
                        'labels' => ['Negeri','Swasta','Mts Negeri','Mts Swasta'],
                        'datasets' => [
                            [
                                'label' => 'level',
                                'data' => [
                                    $datasetNational,$datasetPrivate,
                                    $datasetReligiousNational,$datasetReligiousPrivate
                                ],
                                'backgroundColor' => ['blue', 'green','yellow','red'],
                            ],
                        ],
                    ],
                ]);
            ?>
        </div>
        <div class="col-md-3"></div>

    </div>
</div>
