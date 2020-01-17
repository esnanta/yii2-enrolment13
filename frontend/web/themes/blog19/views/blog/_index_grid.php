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

<?php 
    if ($vid <> '') {
?>
        <div class="responsive-video margin-bottom-15" style="width: 408px; height:258px">
            <iframe src="<?php echo $vid; ?>" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
        </div>
        <?php
    } else {
        echo Html::img($src, ['class' => 'img-responsive img-thumbnail', 'style' => 'width:408px;height:258px']);
    }
?>     

    <h3><?= Html::a($model->title, $model->getUrl()); ?></h3>
    <ul class="blog-grid-info">
        <li><?= (empty($model->author_id)) ? $unset: Html::a($model->author->title, $model->author->getUrl(), ['class' => '']);?></li>
        <li><?= Yii::$app->formatter->format($model->create_time, 'date');?></li>
    </ul>
    <p><?= strip_tags($model->readMore());?></p>

    