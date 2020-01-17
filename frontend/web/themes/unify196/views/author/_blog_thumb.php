
<?php
use yii\helpers\Html;
?>

<?php 
    $src = str_replace('frontend', 'backend', $model->getCover($model->content));
    $vid = '';
    if (strpos($src, 'iframe') !== false) {
        echo $vid=$scr;
    }  
?>

<div class="blog-thumb margin-bottom-20">
    <div class="blog-thumb-hover">
        
        <?php 
            $label = '<i class="fa fa-photo"></i>';
            if ($vid <> '') {
                $label = '<i class="fa fa-video-camera"></i>';
        ?>
            <div class="embed-responsive embed-responsive-16by9 full-width" style="width:120px;height:75px">
                <iframe src="<?php echo $vid; ?>" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
            </div>
        <?php
            } 
            else {
                echo Html::img($src, ['class' => 'img-responsive full-width', 'style' => 'width:120px;height:75px']);
            }
        ?>        
        <?php
            echo Html::a($label, $model->getUrl(),array('class'=>'hover-grad'));
        ?>
    </div>
    <div class="blog-thumb-desc">
        <h3>
            
            <?php
                echo Html::a($model->title, $model->getUrl());
            ?>            
            
        </h3>
        <ul class="blog-thumb-info">
            <li><?php echo $model->category->title;?></li>
            <li>
                <?php
                    echo Yii::$app->formatter->format($model->create_time, 'date');  
                ?>                              
            </li>
        </ul>
    </div>
</div>
