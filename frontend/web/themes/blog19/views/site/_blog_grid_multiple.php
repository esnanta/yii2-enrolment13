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


    <div class="col-sm-4 sm-margin-bottom-50">
        <div class="blog-grid bg-grey" style="padding: 10px">
            
            <?php 
            //if ($vid <> '') {
            ?>
<!--                <div class="embed-responsive embed-responsive-16by9 full-width" style="height:250px">
                    <iframe src="<?php //echo $vid; ?>" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                </div>-->
            <?php
            //} 
            //else {
                echo Html::img($src, ['class' => 'img-responsive full-width', 'style' => 'height:250px']);
            //}
            ?>             
            
            <h3><?= Html::a($model->title, $model->getUrl()).' '; ?><?= $model->getLabel();?></h3>
            <ul class="blog-grid-info">
                <li><?= $model->category->title;?></li>
                <li><?= Yii::$app->formatter->format($model->create_time, 'date');?></li>
            </ul>
            
            <?= $model->readMore();?>            
            
        </div>
    </div>

