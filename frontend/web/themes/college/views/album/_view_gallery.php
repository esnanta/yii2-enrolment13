<?php
use yii\helpers\Html;
?>

<?php 
    $img    = Html::img(str_replace('frontend', 'backend', $model->getImageUrl()), [
        'class' => 'img-fluid',
        'alt'=>$model->title,
        
    ]);
?>

<?= Html::a($img, str_replace('frontend', 'backend', $model->getImageUrl())); ?>
