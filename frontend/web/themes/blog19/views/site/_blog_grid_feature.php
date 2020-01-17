<?php
use yii\helpers\Html;
?>

<?php 
    $src = str_replace('frontend', 'backend', $model->getCover($model->content));
//    $vid = '';
//    if (strpos($src, 'iframe') !== false) {
//        echo $vid=$scr;
//    }  
?>


<!-- Blog Grid -->
<div class="row margin-bottom-50">
    <div class="col-sm-4 sm-margin-bottom-20">
        <?php 
//            if ($vid <> null) {
        ?>        
<!--                <div class="responsive-video" style="width:260px;height:165px">
                    <iframe src="<?php // echo $vid; ?>" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                </div> -->
        <?php
//            } 
//            else {
                echo Html::img($src, ['class' => 'img-responsive full-width', 'style' => 'width:260px;height:165px']);
//            }
        ?>          
    </div>
    <div class="col-sm-8">
        <div class="blog-grid">
            <h3><?= Html::a($model->title, $model->getUrl()).' '; ?> <?= $model->getLabel();?></h3>
            <ul class="blog-grid-info">
                <li><?= $model->category->title;?></li>
                <li><?= Yii::$app->formatter->format($model->create_time, 'date');?></li>
            </ul>
            <?= $model->readMore(300);?>  
        </div>
    </div>
</div>
<!-- End Blog Grid -->