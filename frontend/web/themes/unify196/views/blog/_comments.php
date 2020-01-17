<?php
    use yii\helpers\Html;
    
?>

    <?php
//        $imageUrl       = (empty($model->author_id)) ? $model->getDefaultAuthorImage(): $model->author->getImageUrl();
//        $authorImage    = str_replace('frontend', 'backend', $imageUrl);            
//        echo Html::img($authorImage, ['class'=>'media-object rounded-x','style'=>'width:100px;height:100px'],['alt' => 'alt image']);      
    ?> 

    <div class="media">
        <a class="pull-left" href="#">
            <img class="media-object" src="assets/img/testimonials/img4.jpg" alt="" />
        </a>
        <div class="media-body">
            <h4 class="media-heading"><?= $model->title ?> <span><?= Yii::$app->formatter->format($model->create_time, 'date'); ?></span></h4>
            <p><?= nl2br($model->content); ?></p>
        </div>
    </div>


