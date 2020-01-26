<?php

/* @var $this yii\web\View */

$this->title = 'Charts';
use dosamigos\chartjs\ChartJs;
?>

<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                Chart Registrasi Harian            
            </div>            
        </div>
    </div>
    <div class="panel-body">
        
        <?=                
            $this->render('form/_form_yearly', [
                'model'=>$model,
                'yearList'=>$yearMonthList,
            ]);                        
        ?>          
        
        <hr>
        
        <?= ChartJs::widget([
            'type' => 'line',
            'data' => [
                'labels' => $dayList,
                'datasets' => [
                    [
                        'label' => "Grafik Registrasi",
                        'backgroundColor' => "rgba(179,181,198,0.2)",
                        'borderColor' => "rgba(179,181,198,1)",
                        'pointBackgroundColor' => "rgba(179,181,198,1)",
                        'pointBorderColor' => "#fff",
                        'pointHoverBackgroundColor' => "#fff",
                        'pointHoverBorderColor' => "rgba(179,181,198,1)",
                        'data' => $dataset
                    ],
                    [
                        'label' => "Grafik Finalisasi",
                        'backgroundColor' => "rgba(0, 255, 0, 0.2)",
                        'borderColor' => "rgba(0, 255, 0, 1)",
                        'pointBackgroundColor' => "rgba(0, 255, 0, 1)",
                        'pointBorderColor' => "#fff",
                        'pointHoverBackgroundColor' => "#fff",
                        'pointHoverBorderColor' => "rgba(0, 255, 0, 1)",
                        'data' => $datasetFinal
                    ],                     
                ],                 
            ]
        ]);
        ?>         
        
        <hr>
                      
        <div class="row">
            <div class="col-md-12">
                <h2 class="block-title">Registrasi
                    <span class="label label-primary">
                        <?php
                            $total=0;
                            foreach ($dataset as $data) {
                                $total=$total+$data;
                            }
                            echo $total;
                        ?>
                    </span>
                    
                    | Finalisasi
                    
                    <span class="label label-success">
                        <?php
                            $totalFinal=0;
                            foreach ($datasetFinal as $data) {
                                $totalFinal=$totalFinal+$data;
                            }
                            echo $totalFinal;
                        ?>
                    </span>                     
                </h2>
            </div>
            

            <?php
                $counter    = 0;
                $limit      = 3;
                foreach ($dayList as $i => $day) {
                    if($counter == 0){
                        echo '<div class="col-md-3">';
                            echo '<table class="table table-hover">';
            ?>             
                                <tr>
                                    <td>
                                        <?php echo $day; ?>                            
                                    </td>
                                    <td><span class="label label-primary"><?= $dataset[$i];?></span></td>  
                                    <td><span class="label label-success"><?= $datasetFinal[$i];?></span></td>  
                                </tr>                                
            <?php
                        $counter=$counter+1;
                        if(count($dayList)== ($i+1)){
                                echo '</table>';
                            echo '</div>';                            
                        }                          
                    }
                    else{                      
            ?>
                        <tr>
                            <td>
                                <?php echo $day; ?>                            
                            </td>
                            <td><span class="label label-primary"><?= $dataset[$i];?></span></td>   
                            <td><span class="label label-success"><?= $datasetFinal[$i];?></span></td>  
                        </tr> 
            <?php
                        $counter=$counter+1;
                        if($counter==$limit || count($dayList)== ($i+1)){
                            $counter=0;
                                echo '</table>';
                            echo '</div>';                            
                        }              
                    }    
                    
                }
            ?>
                                     
                            
                            
                      
        </div>
        
    </div>
</div>
