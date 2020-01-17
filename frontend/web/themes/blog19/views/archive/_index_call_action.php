<?php
use yii\helpers\Html;
use backend\models\User;
?>

<div class="call-action-v1-box">
    <div class="call-action-v1-in">
        <h3><?= Html::a($model->title, $model->getUrl()); ?></h3>
        <ul class="list-inline">
            <li><i class="fa fa-clock-o"></i> <?= Yii::$app->formatter->format($model->create_time, 'date'); ?></li>
            <li><i class="fa fa-download"></i> <?= (empty($model->download_counter)) ? '0':$model->download_counter; ?></li>
            <li><i class="fa fa-user"></i> <?= User::getName($model->create_by); ?></li>
        </ul>
        <p><?= $model->description;?></p>
    </div>
    <div class="call-action-v1-in inner-btn page-scroll">
        <?= Html::a('DOWNLOAD', ['archive/download','id'=>$model->id,'title'=>$model->title],['class'=>'btn-u btn-u-md btn-u-dark']); ?>
    </div>    
</div>

    
