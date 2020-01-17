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

    <header class="page-heading clearfix" style="margin-bottom:10px">
        <h1 class="heading-title pull-left"><?= $model->title; ?></h1>
    </header> 


    <article class="news-item">
        <p class="meta text-muted"> 
            <i class="fa fa-calendar"></i> <?= Yii::$app->formatter->format($model->create_time, 'date'); ?> | 
            <i class="fa fa-file-text-o"></i> Posted By <?= $model->user->username;?> |
            <i class="fa fa-eye"></i> <?= $model->view_counter;?> |
            <i class="fa fa-tags"></i> <?= implode(', ', $model->tagLinks); ?>
        </p>
        

            <?= $model->content; ?>        
   

        <br>
        
        <div class="media box" style="padding:10px">
            <div class="media-left media-middle" style="padding-right:20px;">
                <?php
                    $authorUrl = str_replace('frontend', 'backend', $author->getImageUrl());
                    echo Html::img($authorUrl, ['class' => 'media-object img-rounded', 'style' => 'width:120px;height:120px'], ['alt' => 'alt image']);
                ?>       
            </div>
            <div class="media-body">
                <p class="lead">
                    <i class="fa fa-user"></i> <?= Html::a($author->title, $author->getUrl(), ['class' => '']) ?>
                </p>
                <hr>
                <p style="font-size:15px"><?= $author->description;?></p>
            </div>
        </div>           
        
    </article><!--//news-item-->
    