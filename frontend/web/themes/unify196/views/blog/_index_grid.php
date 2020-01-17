<?php
use yii\helpers\Html;
$unset = '#NA';
?>

<?php 
    $src = str_replace('frontend', 'backend', $model->getCover($model->content));
    $vid = '';
    if (strpos($src, 'iframe') !== false) {
        echo $vid=$scr;
    }  
?>
<div class="row margin-bottom-20">
    <div class="col-sm-5 sm-margin-bottom-20">
        
        <?php 
            if ($vid <> '') {
        ?>
                <div class="responsive-video margin-bottom-15" style="width: 408px; height:258px">
                    <iframe src="<?php echo $vid; ?>" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                </div>
                <?php
            } else {
                echo Html::img($src, ['class' => 'img-responsive img-thumbnail', 'style' => 'width:336px;height:212px']);
            }
        ?>        
        
    </div>
    <div class="col-sm-7 news-v3">
        <div class="news-v3-in-sm no-padding">
            <ul class="list-inline posted-info">
                <li><?= (empty($model->author_id)) ? $unset: Html::a($model->author->title, $model->author->getUrl(), ['class' => '']);?></li>
                <li><?=$model->category->title;?></li>
                <li>Posted <?= Yii::$app->formatter->format($model->create_time, 'date');?></li>
            </ul>
            <h2><?= Html::a($model->title, $model->getUrl()); ?></h2>
            <p><?= strip_tags($model->readMore(250));?></p>
            <ul class="post-shares">
                <li>
                    <i class="rounded-x icon-eye"></i>
                    <span style="width: <?= ($model->view_counter > 999) ? '35':'25';?>px"><?=$model->view_counter;?></span>
                </li>
                <li>
                    <i class="rounded-x icon-speech"></i>
                    <span style="width: <?= ($model->getCommentsCount() > 999) ? '35':'25';?>px"><?=$model->getCommentsCount();?></span>
                </li>
            </ul>
        </div>
    </div>
</div>
<div class="margin-bottom-20"><hr></div>