<?php
use yii\helpers\Html;
?>

<div class="card-header">
    <h3 class="card-title"><?= Html::a($model->title, $model->getUrl()); ?> 

    </h3>

</div>
<div class="card-body">
    <?= $model->description;?>
</div>
<ul class="list-group">
    <li class="list-group-item">
        <strong> Posted on : </strong> <?= Yii::$app->formatter->format($model->create_time, 'date'); ?>
    </li>   
</ul>
<div class="card-footer">
    <div class="row">
        <ul class="list-inline col-md-8 col-sm-6 col-xs-6">
            <li><?= Html::a('DOWNLOAD', ['archive/download','id'=>$model->id,'title'=>$model->title],['class'=>'btn btn-theme']); ?></li>
        </ul>:
        <div class="meta col-md-4 col-sm-6 col-xs-6 text-right">
            <small> </small>
        </div>
    </div>
</div>

