<?php
use yii\helpers\Html;
use yii\data\ActiveDataProvider;
use yii\db\Expression;

use backend\models\Album;
use backend\models\Blog;
use backend\models\Event;
use backend\models\Content;
use backend\models\Lookup;
use backend\models\Quote;
/* @var $this yii\web\View */

$this->title = Yii::$app->name;
?>

<?php
    /**
     * S L I D E R
     */
    $slider1 = Content::getByToken(Yii::$app->params['College_Slider_1']); 
    $slider2 = Content::getByToken(Yii::$app->params['College_Slider_2']); 
    $slider3 = Content::getByToken(Yii::$app->params['College_Slider_3']); 
    $slider4 = Content::getByToken(Yii::$app->params['College_Slider_4']); 
    $slider5 = Content::getByToken(Yii::$app->params['College_Slider_5']);
?>

<div class="home-page">

    <div id="promo-slider" class="slider flexslider">
        <ul class="slides">
            <li>
                <?= Html::img(str_replace('frontend', 'backend', $slider1->getImageUrl()), ['style' => 'width:1110px;height:340px']); ?>
                <p class="flex-caption">
                    <span class="main" ><?= $slider1->label; ?></span>
                    <br />
                    <span class="secondary clearfix" ><?= strip_tags($slider1->content); ?></span>
                </p>
            </li>
            <li>
                <?= Html::img(str_replace('frontend', 'backend', $slider2->getImageUrl()), ['style' => 'width:1110px;height:340px']); ?>
                <p class="flex-caption">
                    <span class="main" ><?= $slider2->label; ?></span>
                    <br />
                    <span class="secondary clearfix" ><?= strip_tags($slider2->content); ?></span>
                </p>
            </li>
            <li>
                <?= Html::img(str_replace('frontend', 'backend', $slider3->getImageUrl()), ['style' => 'width:1110px;height:340px']); ?>
                <p class="flex-caption">
                    <span class="main" ><?= $slider3->label; ?></span>
                    <br />
                    <span class="secondary clearfix" ><?= strip_tags($slider3->content); ?></span>
                </p>
            </li>
            <li>
                <?= Html::img(str_replace('frontend', 'backend', $slider4->getImageUrl()), ['style' => 'width:1110px;height:340px']); ?>
                <p class="flex-caption">
                    <span class="main" ><?= $slider4->label; ?></span>
                    <br />
                    <span class="secondary clearfix" ><?= strip_tags($slider4->content); ?></span>
                </p>
            </li>
            <li>
                <?= Html::img(str_replace('frontend', 'backend', $slider5->getImageUrl()), ['style' => 'width:1110px;height:340px']); ?>
                <p class="flex-caption">
                    <span class="main" ><?= $slider5->label; ?></span>
                    <br />
                    <span class="secondary clearfix" ><?= strip_tags($slider5->content); ?></span>
                </p>
            </li>        
        </ul><!--//slides-->
    </div><!--//flexslider-->

<!--<section class="promo box box-dark">     
    <div class="row">  
        <div class="col-lg-9 col-12">
            <h1 class="section-heading">Why College Green</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed bibendum orci eget nulla mattis, quis viverra tellus porta. Donec vitae neque ut velit eleifend commodo. Maecenas turpis odio, placerat eu lorem ut, suscipit commodo augue.  </p>   
        </div>  
        <div class="col-lg-3 col-12">
            <a class="btn btn-cta" href="#"><i class="fa fa-play-circle"></i>Apply Now</a>  
        </div>
    </div>//row
</section>//promo-->

    <?php 
        $blogMain = Blog::find()->limit(1)
            ->where([
                'publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])
            ])
            ->orderBy(['create_time' => SORT_DESC])
            ->one();

        $mainImage = Html::img(str_replace('frontend', 'backend', $blogMain->getCover($blogMain->content)), [
            'class' => 'img-responsive img-thumbnail',
            'style' => 'width:482px;height:350px'
        ]);
    ?>
    
    <section class="news">
        <h1 class="section-heading text-highlight"><span class="line">Warta Terbaru</span></h1>  

        <div class="section-content clearfix">
            <div class="row">
                <div class="col-md-5 col-lg-5">
                    <!-- featured-article -->
                    <div class="featured-article">
                        <?= Html::a($mainImage, $blogMain->getUrl()) ?>
                        <div class="block-title">
                            <h3 class="title"><?= Html::a($blogMain->title, $blogMain->getUrl(),['style'=>'color:#FFFFFF']) ?></h3>
                            <p class="by-author">
                                By
                                <?= Html::a($blogMain->author->title, $blogMain->author->getUrl()) ?> 
                                on 
                                <?= Yii::$app->formatter->format($blogMain->create_time, 'date'); ?>
                            </p>
                        </div>
                    </div>
                    <!-- /.featured-article -->
                </div>
                <div class="col-md-7 col-lg-7">
                        
                    <ul class="media-list " >

                        <?php                        
                            /**
                             * W A R T A  T E R B A R U
                             */
                            $wartaQuery = Blog::find()->limit(3)
                                    ->where(['publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])])
                                    ->andWhere(['<>', 'id', $blogMain->id]);

                            $wartaProvider = new ActiveDataProvider([
                                'query' => $wartaQuery,
                                'pagination' => false,
                                'sort' => [
                                    'defaultOrder' => [
                                        'create_time' => SORT_DESC,
                                    ]
                                ],
                            ]);  

                        ?>                            
                        <?=
                            $this->render('_blog_article_latest', [
                                'dataProvider' => $wartaProvider,
                            ])
                        ?>                        
                        
                    </ul>
                </div>
            </div>           
        </div>
        
    </section>
    
    
    
    <section class="news">
        <h1 class="section-heading text-highlight"><span class="line">Feature</span></h1>     

        <?php
        /**
         * S L I D E R
         */
        $sliderQuery = Blog::find()->limit(6)
                ->where(['publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])])
                ->andWhere(['<>', 'id', $blogMain->id]);

        $sliderProvider = new ActiveDataProvider([
            'query' => $sliderQuery,
            'pagination' => false,
            'sort' => [
                'defaultOrder' => [
                    'create_time' => SORT_DESC,
                ]
            ],
        ]);
        ?>
               
        <div class="carousel-controls">
            <a class="prev" href="#news-carousel" data-slide="prev"><i class="fa fa-caret-left"></i></a>
            <a class="next" href="#news-carousel" data-slide="next"><i class="fa fa-caret-right"></i></a>
        </div><!--//carousel-controls-->     
        <div class="section-content clearfix">
            <div id="news-carousel" class="news-carousel carousel slide">
                <div class="carousel-inner">
<!--                    <div class="index-content" style="padding-top:0px">
                        <div class="">-->
                            <?=
                                $this->render('_blog_carousel_slide_default', [
                                    'dataProvider' => $sliderProvider,
                                ])
                            ?>                            
<!--                        </div>
                    </div>                    -->

                </div>  
            </div>
        </div>

    </section><!--//news-->

    <div class="row cols-wrapper">
        <div class="col-lg-4 col-12">
            <section class="news">
                <h1 class="section-heading text-highlight"><span class="line">Pinned</span></h1> 

                <?php
                
                    $pinnedMain = Blog::find()->limit(1)
                            ->where(['publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])])
                            ->andWhere(['pinned_status' => Lookup::getId(Yii::$app->params['LookupToken_YES'])])
                            ->orderBy(['create_time' => SORT_DESC])
                            ->one();

                    $pinnedImage = Html::img(str_replace('frontend', 'backend', $blogMain->getCover($blogMain->content)), [
                        'class' => 'img-responsive img-thumbnail',
                        'style' => 'width:320px;height:320px'
                    ]);              

                    /**
                     * PINNED STATUS
                     */
                    if(!empty($pinnedMain)){
                        
                        $pinnedQuery = Blog::find()->limit(4)
                                ->where(['publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])])
                                ->andWhere(['pinned_status' => Lookup::getId(Yii::$app->params['LookupToken_YES'])])
                                ->andWhere(['<>', 'id', $pinnedMain->id]);

                        $pinnedProvider = new ActiveDataProvider([
                            'query' => $pinnedQuery,
                            'pagination' => false,
                            'sort' => [
                                'defaultOrder' => [
                                    'create_time' => SORT_DESC,
                                ]
                            ],
                        ]);                        
                        
                    }
                ?>                
                
                
                <div class="section-content clearfix">

                    <?php if(!empty($pinnedMain)){ ?>
                    
                        <?= $pinnedImage ?>  
                    
                        <br>
                        
                        <h2 class="title" style="padding-top:10px"><?= Html::a($pinnedMain->title, $pinnedMain->getUrl()) ?></h2>                            
                        <p class="by-author" style="margin-bottom: 5px">
                            By
                            <?= Html::a($pinnedMain->author->title, $pinnedMain->author->getUrl()) ?>
                            on
                            <?= Yii::$app->formatter->format($pinnedMain->create_time, 'date'); ?>
                        </p>                    
                        <p>
                            <?=$pinnedMain->readMore(150).' ... '.Html::a('read more', $pinnedMain->getUrl())?>
                            
                        </p>        

                        <?=
                            $this->render('_blog_list_pinned', [
                                'dataProvider' => $pinnedProvider,
                            ])
                        ?>   
                        
                    <?php } ?>
                </div>
                
                
            </section>
        </div>
        
        
        
        
        <div class="col-lg-8 col-12">
            <section class="news">
                <h1 class="section-heading text-highlight"><span class="line">Redaksi</span></h1>  
                <div class="section-content clearfix">
                    <?php
                        $redaksiMain = Blog::find()->limit(1)
                                ->where(['publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])])
                                ->orderBy(['create_time' => SORT_DESC])
                                ->one();

                        $redaksiImage = Html::img(str_replace('frontend', 'backend', $blogMain->getCover($blogMain->content)), [
                            'class' => 'img-responsive img-thumbnail',
                            'style' => 'width:320px;height:320px'
                        ]);                  
                    ?>
                    <div class="row">
                        <div class="col-lg-6"><?= $redaksiImage;?></div>
                        <div class="col-lg-6">
                            <h2 class="title" style="padding-top:10px"><?= Html::a($redaksiMain->title, $redaksiMain->getUrl()) ?></h2>                            
                            <p class="by-author" style="margin-bottom: 5px">
                                By
                                <?= Html::a($redaksiMain->author->title, $redaksiMain->author->getUrl()) ?>
                                on
                                <?= Yii::$app->formatter->format($redaksiMain->create_time, 'date'); ?>
                            </p>                    
                            <p>
                                <?= $redaksiMain->readMore(500).' ... '.Html::a('read more', $redaksiMain->getUrl()); ?>

                            </p>                           
                        </div>
                    </div>
                    <br>
                    <hr>
                    <br>
                    <div class="row">
                        <?php
                            $redaksiQuery = Blog::find()->limit(6)
                                    ->where(['publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])])
                                    ->andWhere(['<>', 'id', $redaksiMain->id]);

                            $redaksiProvider = new ActiveDataProvider([
                                'query' => $redaksiQuery,
                                'pagination' => false,
                                'sort' => [
                                    'defaultOrder' => [
                                        'create_time' => SORT_DESC,
                                    ]
                                ],
                            ]);
                        ?>
                        
                        <?=
                            $this->render('_blog_list_redaksi', [
                                'dataProvider' => $redaksiProvider,
                            ])
                        ?>                         
                        
                    </div>
                    
                </div>
            </section>
            
        </div>   
        
        
        
        
    </div>
    
    
    <div class="row cols-wrapper">
        <div class="col-lg-4 col-12">
            <section class="events">
                <h1 class="section-heading text-highlight"><span class="line">Agenda</span></h1>
                <div class="section-content">
                    
                    <?php
                    /**
                     * E V E N T
                     */
                    $eventQuery = Event::find()->limit(3);

                    $eventProvider = new ActiveDataProvider([
                        'query' => $eventQuery,
                        'pagination' => false,
                        'sort' => [
                            'defaultOrder' => [
                                'create_time' => SORT_DESC,
                            ]
                        ],
                    ]);
                    ?>                    
                    <?=
                        $this->render('_event_item', [
                            'dataProvider' => $eventProvider,
                        ])
                    ?>                        
                    <?= Html::a('All events <i class="fa fa-chevron-right"></i>', ['event/index'],['class'=>'read-more']) ?>
                    
                    
                </div><!--//section-content-->
            </section><!--//events-->
            <section class="testimonials">
                <h1 class="section-heading text-highlight"><span class="line"> Quote</span></h1>
                
                <?php
                    /**
                     * Q U O T E
                     */
                    $quoteQuery = Quote::find()->orderBy(new Expression('rand()'))->limit(5);

                    $quoteProvider = new ActiveDataProvider([
                        'query' => $quoteQuery,
                        'pagination' => false,
                        'sort' => [
                            'defaultOrder' => [
                                'create_time' => SORT_DESC,
                            ]
                        ],
                    ]);
                ?>   
                
                <div class="carousel-controls">
                    <a class="prev" href="#testimonials-carousel" data-slide="prev"><i class="fa fa-caret-left"></i></a>
                    <a class="next" href="#testimonials-carousel" data-slide="next"><i class="fa fa-caret-right"></i></a>
                </div><!--//carousel-controls-->
                <div class="section-content">
                    <div id="testimonials-carousel" class="testimonials-carousel carousel slide">
                        <div class="carousel-inner">
                            
                            <?=
                                $this->render('_quote_carousel', [
                                    'dataProvider' => $quoteProvider,
                                ])
                            ?>                            

                        </div><!--//carousel-inner-->
                    </div><!--//testimonials-carousel-->
                </div><!--//section-content-->
            </section><!--//testimonials-->            
            
            
            
        </div><!--//col-md-3-->
        
        
        
        <div class="col-lg-8 col-12">
            <section class="video">
                <h1 class="section-heading text-highlight"><span class="line">Gallery</span></h1>
                
                <?php
                    /**
                     * G A L L E R Y
                     */
                    $albumQuery = Album::find()
                            ->where(['album_type'=> Lookup::getId(Yii::$app->params['LookupToken_Public'])])
                            ->orderBy(new Expression('rand()'))->limit(4);

                    $albumProvider = new ActiveDataProvider([
                        'query' => $albumQuery,
                        'pagination' => false,
                        'sort' => [
                            'defaultOrder' => [
                                'create_time' => SORT_DESC,
                            ]
                        ],
                    ]);
                ?>   
                
                <div class="page-wrapper">
                    
                    <div class="page-content" style="padding:15px">
                        <div class="row page-row">

                            <?=
                                $this->render('_album_gallery', [
                                    'dataProvider' => $albumProvider,
                                ])
                            ?>                         

                        </div>
                    </div>                
                </div>
            </section>
        </div>

    </div><!--//cols-wrapper-->
    

</div>