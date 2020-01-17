<?php

use yii\helpers\Html;
use yii\widgets\ListView;
use kartik\alert\Alert;
/**
 * @var yii\web\View $this
 * @var backend\models\Blog $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Blogs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?php
    $model->content = $model->configureContentImage();
?>

<?php foreach (Yii::$app->session->getAllFlashes() as $message):; ?>
    <?php
        echo \kartik\widgets\Growl::widget([
            'body' => (!empty($message['message'])) ? Html::encode($message['message']) : 'Message Not Set!',
            'showSeparator' => true,
        ]);
    ?>
<?php endforeach; ?>      

    <header class="page-heading clearfix">
        <h1 class="heading-title pull-left"><?= $model->title; ?></h1>
    </header> 

    <article class="news-item">

        <div class="media box" style="padding:10px">
            <div class="media-left media-middle" style="padding-right:20px;">
                <?php
                    $authorUrl = str_replace('frontend', 'backend', $author->getImageUrl());
                    echo Html::img($authorUrl, ['class' => 'media-object img-rounded', 'style' => 'width:120px;height:120px'], ['alt' => 'alt image']);
                ?>       
            </div>
            <div class="media-body">
                <p class="lead">
                    <i class="fa fa-user"></i> by <a href=""><?= Html::a($author->title, $author->getUrl(), ['class' => '']) ?></a>
                </p>
                <hr>
                <p style="font-size:15px"><i class="fa fa-calendar"></i> Posted on <?= Yii::$app->formatter->format($model->create_time, 'date'); ?></p>
<!--		<p><i class="fa fa-tags"></i> Tags: <a href=""><span class="badge badge-info">Bootstrap</span></a> <a href=""><span class="badge badge-info">Web</span></a> <a href=""><span class="badge badge-info">CSS</span></a> <a href=""><span class="badge badge-info">HTML</span></a></p>                -->
                <p style="font-size:15px"><i class="fa fa-tags"></i> Tags : <?= implode(', ', $model->tagLinksWithBadge); ?></p>
            </div>
        </div>        

        <br>

        <div style="font-size: 40px;">
            <?= $model->content; ?>        
        </div>

    </article><!--//news-item-->
    