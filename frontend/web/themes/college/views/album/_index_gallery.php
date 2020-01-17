<?php
use yii\helpers\Html;
?>

<?php 
    $img = Html::img(str_replace('frontend', 'backend', $model->getImageUrl()), ['class' => 'img-fluid'])   
?>


    <div class="album-cover">
        <?= Html::a($img, $model->getUrl()) ?>
        <div class="desc">
            <h4><small><?= Html::a($model->title, $model->getUrl()) ?></small></h4>
            <p><?=$model->description;?></p>
        </div>
    </div>






        
