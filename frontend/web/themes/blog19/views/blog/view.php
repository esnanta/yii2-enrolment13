<?php

use yii\helpers\Html;
use kartik\social\Disqus;
/**
 * @var yii\web\View $this
 * @var backend\models\Blog $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Blogs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$model->content = $model->configureContentImage();
$model->content = $model->configureContentTable(); 

$unset = '#NA';
?>

<?php
//FACEBOOK
    Yii::$app->params['og_title']['content']        = $model->title;
    Yii::$app->params['og_description']['content']  = $model->description;
    Yii::$app->params['og_type']['content']         = 'website';
    Yii::$app->params['og_image']['content']        = $model->getCover($model->content);
    Yii::$app->params['og_url']['content']          = 'https://'. Yii::$app->request->serverName.
        Yii::$app->getUrlManager()->createUrl(['blog/view', 'id' => $model->id, 'title' => $model->title
    ]);
    
//TWITTER    
    Yii::$app->params['twitter_title']['content']        = $model->title;
    Yii::$app->params['twitter_description']['content']  = $model->description;
    Yii::$app->params['twitter_card']['content']         = 'summary_large_image';
    Yii::$app->params['twitter_image']['content']        = $model->getCover($model->content);    
//    Yii::$app->params['twitter_url']['content']          = 'https://'. Yii::$app->request->serverName.
//        Yii::$app->getUrlManager()->createUrl(['blog/view', 'id' => $model->id, 'title' => $model->title
//    ]);
    
//GOOGLE PLUS    
    Yii::$app->params['googleplus_name']['content']        = $model->title;
    Yii::$app->params['googleplus_description']['content'] = $model->description;
    Yii::$app->params['googleplus_image']['content']       = $model->getCover($model->content);   
       
?>

<div class="blog-grid margin-bottom-30">
    <h2 class="blog-grid-title-lg"><?= $model->title; ?></h2>
    <div class="overflow-h">
        <ul class="blog-grid-info pull-left">
            <li><i class="fa fa-address-book"></i> <?= $model->category->title; ?></li>
            <li><?= Yii::$app->formatter->format($model->create_time, 'date'); ?></li>
            <li><i class="fa fa-eye"></i> <?= $model->view_counter ?></li>
        </ul>

        <div class="pull-right">
            <!-- Go to www.addthis.com/dashboard to customize your tools -->
            <div class="addthis_sharing_toolbox"></div>
        </div>
    </div>  
</div>

<p>
    <div style="font-size: 14px">
        <?php
            echo $model->content;
        ?>       
    </div>    
</p>

<!-- Blog Grid Tagds -->
<ul class="blog-grid-tags margin-top-20">
    <?php
        echo '<li class="head">Tags</li> ';
        echo '<li>'.implode(' ', $model->tagLinks).'</li>'; 

    ?>
</ul>
<!-- End Blog Grid Tagds -->  

<div class="media well well-sm">
    <div class="media-left media-middle">
        <?php
            $imageUrl       = (empty($model->author_id)) ? $model->getDefaultAuthorImage(): $model->author->getImageUrl();
            $authorImage    = str_replace('frontend', 'backend', $imageUrl);            
            echo Html::img($authorImage, ['class'=>'media-object rounded-x','style'=>'width:100px;height:100px'],['alt' => 'alt image']);      
        ?>    
    </div>
    <div class="media-body">

        <ul class="source-list">
            <li>      
                <strong>Penulis : </strong> 
                <?php 
                    $authorUrl = (empty($model->author_id)) ? $unset: Html::a($model->author->title, $model->author->getUrl(), ['class' => '']) ;
                    echo $authorUrl;
                ?>
            </li>
            <li>      
                <strong>Deskripsi : </strong> 
                    <?= 
                        (empty($model->author_id)) ? $unset: $model->author->description;
                    ?>
            </li>                
        </ul>            

    </div>
</div> 


<?php
    if (Yii::$app->params['GuestCanComment']==false){
?>
    <div class="alert alert-warning">
        Comment has been disabled.
    </div>
<?php 

    } 
    else{
?>
        <?= 
            Disqus::widget([
                'settings' => ['identifier'=>$model->id],
            ]);
        ?>
<?php } ?>
