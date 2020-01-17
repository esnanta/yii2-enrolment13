<?php
use yii\helpers\Html;

?>

<?php 
    $src = $model->getCover($model->content);
    $vid = '';
    if (strpos($src, 'iframe') !== false) {
        echo $vid=$scr;
    }  
?>




    <div class="media news-item page-row has-divider clearfix">
        <div class="media-left" style="padding-right:20px;">
            <?= Html::img(str_replace('frontend', 'backend', $src), ['class' => 'media-object', 'style' => 'width:100px;height:100px']);?>
        </div>
        <div class="media-body">
            <h4 class="text-highlight"><?= Html::a($model->title, $model->getUrl()); ?></h4>
            <p><?= $model->readMore('300');?></p>
            <?= Html::a('Read more<i class="fa fa-chevron-right"></i>', $model->getUrl(),['class'=>'btn btn-theme read-more']); ?>
        </div>
    </div>




