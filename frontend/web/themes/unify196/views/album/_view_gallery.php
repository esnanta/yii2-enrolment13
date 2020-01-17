<?php
use yii\helpers\Html;
?>

<?php 
    $img    = Html::img(str_replace('frontend', 'backend', $model->getImageUrl()), [
        'class' => 'img-responsive img-thumbnail margin-bottom-30',
        'style' =>'width:360px;height:240px',
        'alt' => ''
    ]);
    
    echo Html::a($img, str_replace('frontend', 'backend', $model->getImageUrl()),[
        'class' => 'fancybox img-hover-v1',
        'rel' => 'gallery1',
        'title'=> $model->title
    ]);     
    
    
?>
