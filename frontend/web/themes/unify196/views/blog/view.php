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

<?php
    $model->content = $model->configureContentImage();
    $model->content = $model->configureContentTable();
?>

<!--Blog Post-->
<div class="blog margin-bottom-40">
    <h2><?= $model->title; ?></h2>
    <div class="blog-post-tags">
        <ul class="list-unstyled list-inline blog-info">
            <li><i class="fa fa-calendar"></i> <?= Yii::$app->formatter->format($model->create_time, 'date'); ?></li>
            <li><i class="fa fa-user"></i> <?= (empty($model->author_id)) ? $unset: Html::a($model->author->title, $model->author->getUrl(), ['class' => '']);?></li>
            <!--<li><i class="fa fa-comments"></i> <?php $model->getCommentsCount();?></li>-->
            <li><i class="fa fa-eye"></i> <?= $model->view_counter;?></li>
        </ul>
        <ul class="list-unstyled list-inline blog-tags">
            <li>
                <i class="fa fa-tags"></i>
                <?= implode(' ', $model->tagLinks); ?>
            </li>
        </ul>
    </div>
    
    <p>

            <?php
                //BIASANYA PURIFY ADALAH TRUE. TAPI GAK BISA UNTUK NAMPILIN VIDEO
                //$this->beginWidget('CMarkdown', array('purifyOutput' => false));
                echo $model->content;
                //$this->endWidget();
            ?>       

    </p>    
    
</div>
<!--End Blog Post-->





<div class="testimonials-v6 testimonials-wrap" style="padding-left: 0px; padding-right: 0px">
    <div class="row margin-bottom-50">
        <div class="col-md-12 md-margin-bottom-50">
            <div class="testimonials-info rounded-bottom bg-color-light">
                <?php
                    $imageUrl       = (empty($model->author_id)) ? $model->getDefaultAuthorImage(): $model->author->getImageUrl();
                    $authorImage    = Html::img(str_replace('frontend', 'backend', $imageUrl), ['class'=>'rounded-x','style'=>'width:70px;height:70px'],['alt' => 'alt image']);              
                    echo $authorImage ;
                ?>   
                <div class="testimonials-desc">
                    <strong><i class="fa fa-user"></i> 
                        <?php 
                            $authorUrl = (empty($model->author_id)) ? $unset: Html::a($model->author->title, $model->author->getUrl(), ['class' => '']) ;
                            echo $authorUrl;
                        ?>                          
                    </strong>
                    <p>
                    <?= 
                        (empty($model->author_id)) ? $unset: $model->author->description;
                    ?>                         
                    </p>
                    <span><?=(empty($model->author_id)) ? $unset:$model->author->email;?></span>
                </div>                
            </div>            
        </div>
    </div>
</div>

<hr>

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
