<?php
use yii\helpers\Html;
?>



<div class="tag-box tag-box-v2 margin-bottom-40">
    <h3><?= $model->title; ?> <small> / <?= Yii::$app->formatter->format($model->create_time, 'date'); ?></small>
    <span style="float:right">
            <?= Html::a('<i class="fa fa-download"></i> DOWNLOAD', ['archive/download','id'=>$model->id,'title'=>$model->title],['class'=>'btn-u btn-brd btn-brd-hover rounded btn-u-default btn-u-xs']); ?>
    </span>        
    </h3>
    <p><?= $model->description;?></p>
        
</div>

