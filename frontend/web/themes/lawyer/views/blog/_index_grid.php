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

<article class="u-shadow-v11">
    
    <?php 
        if ($vid <> '') {
    ?>
            <div class="responsive-video margin-bottom-15" style="width: 408px; height:258px">
                <iframe src="<?php echo $vid; ?>" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
            </div>
            <?php
        } else {
            echo Html::img($src, ['class' => 'img-fluid w-100', 'style' => 'width:387px;height:218px']);
        }
    ?>  
    
    <div class="g-bg-white g-pa-30">
        <span class="d-block g-color-gray-dark-v4 g-font-weight-600 g-font-size-12 text-uppercase mb-2">
            <?=$model->category->title;?> / <?= Yii::$app->formatter->format($model->created_at, 'date');?>
        </span>
        <h2 class="h5 g-color-black g-font-weight-600 mb-3">
            <?= Html::a($model->title, $model->getUrl(),(['class'=>'u-link-v5 g-color-black g-color-primary--hover g-cursor-pointer'])); ?>
     
        </h2>
        <p class="g-color-gray-dark-v4 g-line-height-1_8">
            <?= strip_tags($model->readMore(85));?>
        </p>
        <?= Html::a('Read more...', $model->getUrl(),(['class'=>'g-font-size-13'])); ?>

        <hr class="g-my-20">

        <ul class="list-inline d-flex justify-content-between mb-0">
            <li class="list-inline-item g-color-gray-dark-v4">
                <a class="d-inline-block g-color-gray-dark-v4 g-font-size-13 g-cursor-pointer g-text-underline--none--hover" href="#">
                    <i class="align-middle g-font-size-default mr-1 icon-finance-206 u-line-icon-pro"></i>
                    <?= (empty($model->author_id)) ? $unset: Html::a($model->author->title, $model->author->getUrl(), ['class' => '']);?>
                </a>
            </li>
            <li class="list-inline-item g-color-gray-dark-v4">
                <i class="align-middle g-color-primary g-font-size-default mr-1 icon-medical-022 u-line-icon-pro"></i>
                <a class="d-inline-block g-color-gray-dark-v4 g-font-size-13 g-cursor-pointer g-text-underline--none--hover" href="#">
                    <?= $model->view_counter;?>
                </a>
            </li>
        </ul>
    </div>
</article>