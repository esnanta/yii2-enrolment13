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
<div class="blog-grid sm-margin-bottom-40">
    
    <?php 
        //if ($vid <> '') {
    ?>
<!--            <div class="embed-responsive embed-responsive-16by9 full-width" style="width:482px;height:300px">
                <iframe src="<?php //echo $vid; ?>" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
            </div>-->
        <?php
        //}
        //else {
            echo Html::img($src, ['class' => 'img-responsive full-width', 'style' => 'width:482px;height:300px']);
        //}
    ?>   

    <h3>
        <?= Html::a($model->title, $model->getUrl());?>
        <?= $model->getLabel();?>
    </h3> 

    <ul class="blog-grid-info">
        <li><?= $model->category->title;?></li>
        <li>
            <?php
                echo Yii::$app->formatter->format($model->create_time, 'date');  
            ?>    
        </li>
    </ul>
    <p>
        <?php
            echo $model->readMore();
        ?>    
    </p>
</div>
<!-- End Blog Grid -->

