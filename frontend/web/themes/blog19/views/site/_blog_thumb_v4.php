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

<?php 
    if ($vid <> null) {
?>
        <div class="col-sm-3 col-xs-6 sm-margin-bottom-30">
            <!-- Blog Thumb v4 -->
            <div class="blog-thumb-v4">
                <div class="blog-thumb-item">
                    <?php echo Html::img($src, ['class' => 'img-responsive full-width margin-bottom-10', 'style' => 'width:190px;height:120px']);?>
                    <div class="center-wrap">
                        <div class="center-alignCenter">
                            <div class="center-body">
                                <a href="<?php echo $vid;?>" class="fbox-modal fancybox.iframe video-play-btn" title="<?php echo $model->title;?>">
                                    <img class="video-play-btn" src="assets/img/icons/video-play.png" alt="">
                                </a>
                            </div>
                        </div>
                    </div><!--/end center wrap-->
                </div>
                <h3>
                    <?php 
                        echo Html::a($model->title, $model->getUrl());
                    ?>                      
                </h3>
            </div>
            <!-- End Blog Thumb v4 -->
        </div>

<?php
    } 
    else {
?>
        <div class="col-sm-3 col-xs-6 sm-margin-bottom-30">
            <!-- Blog Thumb v4 -->
            <div class="blog-thumb-v4">
                <?= Html::img($src, ['class' => 'img-responsive full-width margin-bottom-10', 'style' => 'width:190px;height:120px']);?>
                <h3>
                    <?= Html::a($model->title, $model->getUrl());?>     
                </h3>
            </div>
            <!-- End Blog Thumb v4 -->
        </div>
<?php
    }
?>    












