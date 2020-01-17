<?php
use yii\helpers\Html;
?>

<?php
    $events    = $dataProvider->getModels();  
    
    foreach ($events as $modelItem) {
?>
        <div class="event-item">
            <p class="date-label">
                <span class="month"><?=date('M',$modelItem->date_start)?></span>
                <span class="date-number"><?=date('d',$modelItem->date_start)?></span>
            </p>
            <div class="details">
                <h2 class="title" style="font-size:120%"><?= Html::a($modelItem->title, $modelItem->getUrl()) ?></h2>   
                <p class="time">
                    <i class="fa fa-clock-o"></i><?= Yii::$app->formatter->asDate($modelItem->date_start, 'php:d-m-y'); ?>
                    -
                    <?= Yii::$app->formatter->asDate($modelItem->date_end, 'php:d-m-y'); ?>
                </p>
                <p class="location"><i class="fa fa-map-marker"></i><?= $modelItem->location;?></p>                            
            </div><!--//details-->
        </div><!--event-item--> 
<?php
    }
?>