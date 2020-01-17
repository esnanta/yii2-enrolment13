<?php
use yii\helpers\Html;
?>

<?php 
    $img = Html::img($model->cover, ['class' => 'img-responsive','style'=>'width:100%;height:228px'])   
?>


<div class="news-v1-in">
    <?= Html::a($img, $model->getUrl()) ?>

    <h3><?= Html::a($model->title, $model->getUrl()); ?></h3>
    <p><?= $model->description; ?></p>
    <ul class="list-inline news-v1-info">
        <li><i class="fa fa-clock-o"></i> <?= Yii::$app->formatter->format($model->create_time, 'date'); ?></li>
        <li class="pull-right"><i class="fa fa-picture-o"></i> <?= $model->getPhotosCount();?></li>
    </ul>
</div>



        
