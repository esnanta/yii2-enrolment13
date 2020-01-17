<?php
use yii\helpers\Html;

use backend\models\Blog;
use backend\models\Photo;
use backend\models\ThemeDetail;
use backend\models\Lookup;


/* @var $this yii\web\View */

$this->title = Yii::$app->name;
$unset = '#NA';
?>

<?php
    
    $sliderImage1       = ThemeDetail::getByToken('406');
    $sliderImage2       = ThemeDetail::getByToken('407');
    $sliderImage3       = ThemeDetail::getByToken('408');    

    $sliderHeader1      = ThemeDetail::getByToken('411');
    $sliderHeader2      = ThemeDetail::getByToken('412');
    $sliderHeader3      = ThemeDetail::getByToken('413');
    $sliderHeader4      = ThemeDetail::getByToken('414');
    $sliderHeader5      = ThemeDetail::getByToken('415');
    $sliderHeader6      = ThemeDetail::getByToken('416');
    $sliderHeader7      = ThemeDetail::getByToken('417');
    $sliderHeader8      = ThemeDetail::getByToken('418');
    $sliderHeader9      = ThemeDetail::getByToken('419');

    $sliderCaption1     = ThemeDetail::getByToken('421');
    $sliderCaption2     = ThemeDetail::getByToken('422');
    $sliderCaption3     = ThemeDetail::getByToken('423');
    $sliderCaption4     = ThemeDetail::getByToken('424');
    $sliderCaption5     = ThemeDetail::getByToken('425');
    $sliderCaption6     = ThemeDetail::getByToken('426');
    $sliderCaption7     = ThemeDetail::getByToken('427');
    $sliderCaption8     = ThemeDetail::getByToken('428');
    $sliderCaption9     = ThemeDetail::getByToken('429');
    
    $promoHeader        = ThemeDetail::getByToken('431');
    $promoCaption       = ThemeDetail::getByToken('432');

    $buttonCaption      = ThemeDetail::getByToken('433');
    $buttonIcon         = ThemeDetail::getByToken('434');
    $buttonLink         = ThemeDetail::getByToken('435');

    $welcomeHeader      = ThemeDetail::getByToken('436');
    $welcomeImage       = ThemeDetail::getByToken('437');
    $welcomeCaption     = ThemeDetail::getByToken('438');
    
    $quoteBlock         = ThemeDetail::getByToken('439');

    $blogLatests = Blog::find()->limit(6)
        ->where([
            'publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish']),
            'pinned_status' => Lookup::getId(Yii::$app->params['LookupToken_NO'])])
        ->orderBy(['create_time'=>SORT_DESC])
        ->all();

    $blogPinned = Blog::find()
        ->where([
            'publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish']),
            'pinned_status' => Lookup::getId(Yii::$app->params['LookupToken_YES'])])
        ->orderBy(['create_time'=>SORT_DESC])
        ->one();
    
    $photos = Photo::find()->limit(3)
        ->joinWith('album')
        ->where([
            'tx_album.album_type' => Lookup::getId(Yii::$app->params['LookupToken_Public'])])
        ->orderBy(['create_time'=>SORT_DESC])
        ->all();            
?>


<!--=== Slider ===-->
<div class="slider-inner">
    <div id="da-slider" class="da-slider">
        <div class="da-slide">
            <h2>
                <i><?= $sliderHeader1->content; ?></i><br>
                <i><?= $sliderHeader2->content; ?></i><br>
                <i><?= $sliderHeader3->content; ?></i>
            </h2>
            <p>
                <i><?= $sliderCaption1->content; ?></i><br>
                <i><?= $sliderCaption2->content; ?></i><br>
                <i><?= $sliderCaption3->content; ?></i>      
            </p>
            <div class="da-img">
                <?= Html::img(str_replace('frontend', 'backend', $sliderImage1->getImageUrl()), ['class'=>'img-responsive','style'=>'padding-left:200px;height:298px'])?> 
            </div>
        </div>
        <div class="da-slide">
            <h2>
                <i><?= $sliderHeader4->content; ?></i><br>
                <i><?= $sliderHeader5->content; ?></i><br>
                <i><?= $sliderHeader6->content; ?></i>
            </h2>
            <p>
                <i><?= $sliderCaption4->content; ?></i><br>
                <i><?= $sliderCaption5->content; ?></i><br>
                <i><?= $sliderCaption6->content; ?></i>      
            </p>
            <div class="da-img">
                <?= Html::img(str_replace('frontend', 'backend', $sliderImage2->getImageUrl()), ['class'=>'img-responsive','style'=>'padding-left:200px;height:298px'])?> 
            </div>
        </div>
        <div class="da-slide">
            <h2>
                <i><?= $sliderHeader7->content; ?></i><br>
                <i><?= $sliderHeader8->content; ?></i><br>
                <i><?= $sliderHeader9->content; ?></i>
            </h2>
            <p>
                <i><?= $sliderCaption7->content; ?></i><br>
                <i><?= $sliderCaption8->content; ?></i><br>
                <i><?= $sliderCaption9->content; ?></i>      
            </p>
            <div class="da-img">
                <?= Html::img(str_replace('frontend', 'backend', $sliderImage3->getImageUrl()), ['class'=>'img-responsive','style'=>'padding-left:200px;height:298px'])?> 
            </div>
        </div>
        <div class="da-arrows">
            <span class="da-arrows-prev"></span>
            <span class="da-arrows-next"></span>
        </div>
    </div>
</div><!--/slider-->
<!--=== End Slider ===-->


<!--=== Purchase Block ===-->
<div class="purchase">
    <div class="container overflow-h">
        <div class="row">
            <div class="col-md-9 animated fadeInLeft">
                <span><?= $promoHeader->content;?></span>
                <p><?= $promoCaption->content;?></p>
            </div>
            <div class="col-md-3 btn-buy animated fadeInRight">
                <a href="<?= strip_tags($buttonLink->content);?>" class="btn-u btn-u-lg"><?= $buttonIcon->content;?> <?= $buttonCaption->content;?></a>
            </div>
        </div>
    </div>
</div><!--/row-->
<!-- End Purchase Block -->


<!--=== Content Part ===-->
<div class="container content-sm">
    <!-- Service Blocks -->
    <div class="row margin-bottom-30">
        
        <div class="col-md-4">
            <div class="service">
                <?php
                    $imagePinned    = (empty($blogPinned->author_id)) ? $unset : Html::a($blogPinned->author->title, $blogPinned->author->getImageUrl(), ['class' => '']);
                    $authorPinned   = str_replace('frontend', 'backend', $imagePinned);                     
                ?>
                <?= Html::img($authorPinned, ['class'=>'rounded-x img-bordered','style'=>'float:left;width:60px;height:60px'],['alt' => 'alt image']);?>
                <div class="desc">
                    <h4><?= (empty($blogPinned)) ? '' : $blogPinned->title;?></h4>
                    <p><?= (empty($blogPinned)) ? '' : strip_tags($blogPinned->readMore()).' '.$blogPinned->getLabel();?></p>
                    <p>
                        <span style="float:left"><small><i class="fa fa-calendar"></i> <?= (empty($blogPinned)) ? '' : Yii::$app->formatter->format($blogPinned->create_time, 'date');?></small></span>
                        <span style="float:right"><?= (empty($blogPinned)) ? '' : Html::a('<i class="fa fa-angle-double-right"></i> read more', $blogPinned->getUrl());?></span>
                    </p>                    
                </div>
            </div>
        </div>
        
        <?php
            foreach ($blogLatests as $i => $blogInfoModel) {
                if($i < 2){
                    $imageLastest   = (empty($blogInfoModel->author_id)) ? $blogInfoModel->getDefaultAuthorImage() : $blogInfoModel->author->getImageUrl();
                    $authorLatest   = str_replace('frontend', 'backend', $imageLastest);             
        ?>

                    <div class="col-md-4">
                        <div class="service">
                            <?= Html::img($authorLatest, ['class'=>'rounded-x img-bordered','style'=>'float:left;width:60px;height:60px'],['alt' => 'alt image']);?>
                            <div class="desc">
                                <h4><?= $blogInfoModel->title;?></h4>
                                <p><?= strip_tags($blogInfoModel->readMore()).' '.$blogInfoModel->getLabel();?></p>
                                <p>
                                    <span style="float:left"><small><i class="fa fa-calendar"></i> <?= Yii::$app->formatter->format($blogInfoModel->create_time, 'date');?></small></span>
                                    <span style="float:right"><?= Html::a('<i class="fa fa-angle-double-right"></i> read more', $blogInfoModel->getUrl());?></span>
                                </p>
                            </div>
                        </div>
                    </div>            

        <?php            
                }
            }
        ?>


    </div>
    <!-- End Service Blokcs -->

    <!-- Recent Works -->
    <div class="headline"><h2>Recent News</h2></div>
    <div class="row margin-bottom-20">
        
        <?php
            foreach ($blogLatests as $i => $blogInfoModel) {
                if($i >= 2){
                    
                    $imgCover = str_replace('frontend', 'backend', $blogInfoModel->getCover($blogInfoModel->content));
                    $vidCover = '';
                    if (strpos($imgCover, 'iframe') !== false) {
                        echo $vidCover=$imgCover;
                    }                      
           
        ?>
        
                    <div class="col-md-3 col-sm-6">
                        <div class="thumbnails thumbnail-style thumbnail-kenburn">
                            <div class="thumbnail-img">
                                <div class="overflow-hidden">
                                    <?=Html::img($imgCover, ['class' => 'img-responsive', 'style' => 'width:250px;height:160px']);?>
                                </div>
                                <?= Html::a('read more +', $blogInfoModel->getUrl(),['class'=>'btn-more hover-effect']); ?>
                            </div>
                            <div class="caption">
                                <h3><?= $blogInfoModel->title; ?></h3>
                                <p><?= strip_tags($blogInfoModel->readMore());?></p>
                            </div>
                        </div>
                    </div>
        

        <?php            
                }
            }
        ?>

    </div>
    <!-- End Recent Works -->


    <!-- Info Blokcs -->
    <div class="row margin-bottom-30">
        <!-- Welcome Block -->
        <div class="col-md-8 md-margin-bottom-40">
            <div class="headline"><h2><?= $welcomeHeader->content;?></h2></div>
            <div class="row">
                <div class="col-sm-4">
                    <?= Html::img(str_replace('frontend', 'backend', $welcomeImage->getImageUrl()), ['class'=>'img-responsive margin-bottom-20','style'=>'width:230px;height:145px'])?> 
                </div>
                <div class="col-sm-8">
                    <p>
                        <?= $welcomeCaption->content;?>
                    </p>

                </div>
            </div>

            <blockquote class="hero-unify">
                <p><?= $quoteBlock->content;?></p>
            </blockquote>
        </div><!--/col-md-8-->

        <!-- Latest Shots -->
        <div class="col-md-4">
            <div class="headline"><h2>Latest Shots</h2></div>
            <div id="myCarousel" class="carousel slide carousel-v1">
                <div class="carousel-inner">
                    <?php
                        $isItemActive = 'active';
                        foreach ($photos as $i => $photoModel) {
                            $isItemActive = ($i==0) ? 'active' :'';
                    ?>
                        <div class="item <?php echo $isItemActive;?>">
                            <?= Html::img(str_replace('frontend', 'backend', $photoModel->getImageUrl()), ['style'=>'width:360px;height:227px'])?> 
                            <div class="carousel-caption">
                                <p><?=$photoModel->description;?></p>
                            </div>
                        </div>                    
                    <?php
                        }
                    ?>
                </div>

                <div class="carousel-arrow">
                    <a class="left carousel-control" href="#myCarousel" data-slide="prev">
                        <i class="fa fa-angle-left"></i>
                    </a>
                    <a class="right carousel-control" href="#myCarousel" data-slide="next">
                        <i class="fa fa-angle-right"></i>
                    </a>
                </div>
            </div>
        </div><!--/col-md-4-->
    </div>
    <!-- End Info Blokcs -->      
</div>