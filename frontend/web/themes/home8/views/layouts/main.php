<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use yii\data\ActiveDataProvider;

use frontend\assets\Home8;

use backend\models\Office as Office;
use backend\models\Blog as Blog;
use backend\models\Lookup as Lookup;
use backend\models\Content as Content;
use backend\models\Category as Category;
use backend\models\PageType as PageType;

use common\widgets\Alert;

$this->registerMetaTag(Yii::$app->params['og_title'], 'og_title');
$this->registerMetaTag(Yii::$app->params['og_description'], 'og_description');
$this->registerMetaTag(Yii::$app->params['og_type'], 'og_type');
$this->registerMetaTag(Yii::$app->params['og_url'], 'og_url');
$this->registerMetaTag(Yii::$app->params['og_image'], 'og_image');

$this->registerMetaTag(Yii::$app->params['twitter_title'], 'twitter_title');
$this->registerMetaTag(Yii::$app->params['twitter_description'], 'twitter_description');
$this->registerMetaTag(Yii::$app->params['twitter_card'], 'twitter_card');
$this->registerMetaTag(Yii::$app->params['twitter_url'], 'twitter_url');
$this->registerMetaTag(Yii::$app->params['twitter_image'], 'twitter_image');

$this->registerMetaTag(Yii::$app->params['googleplus_name'], 'googleplus_name');
$this->registerMetaTag(Yii::$app->params['googleplus_description'], 'googleplus_description');
$this->registerMetaTag(Yii::$app->params['googleplus_image'], 'googleplus_image');

$office         = Office::findOne(1);
$categories     = Category::find()->orderBy(['sequence' => SORT_ASC])->all();
$pageTypes      = PageType::find()->orderBy(['sequence' => SORT_ASC])->all();


$cache                  = Yii::$app->cache; 
$cacheModel             = Yii::$app->params['Cache_Model'];
$cacheToken             = Yii::$app->params['Cache_Token'];

//CACHE TOKEN
$lookupTokenPublish     = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_Publish'], function () {
                                        return Lookup::getId(Yii::$app->params['LookupToken_Publish']);
                        }); 

//CACHE MODEL
$footerLinks            = $cache->getOrSet($cacheModel.Yii::$app->params['ContentToken_Links'], function () {
                                return Content::getByToken(Yii::$app->params['ContentToken_Links']);
                        });
                        
$description            = $cache->getOrSet($cacheModel.Yii::$app->params['ContentToken_Description'], function () {
                                return Content::getByToken(Yii::$app->params['ContentToken_Description']);
                        });
                        
$keyword                = $cache->getOrSet($cacheModel.Yii::$app->params['ContentToken_Keyword'], function () {
                                return Content::getByToken(Yii::$app->params['ContentToken_Keyword']);
                        });

$logo1                  = $cache->getOrSet($cacheModel.Yii::$app->params['ContentToken_Logo1'], function () {
                                return Content::getByToken(Yii::$app->params['ContentToken_Logo1']);
                        });                    
                        
$logo1Url               = str_replace('frontend', 'backend', $logo1->getImageUrl());
$logo1Image             = Html::img($logo1Url, ['style'=>'height:45px'],['alt' => 'alt image']);

$logo2                  = $cache->getOrSet($cacheModel.Yii::$app->params['ContentToken_Logo2'], function () {
                                return Content::getByToken(Yii::$app->params['ContentToken_Logo2']);
                        }); 
                            
$logo2Url               = str_replace('frontend', 'backend', $logo2->getImageUrl());
$logo2Image             = Html::img($logo2Url, ['class' => 'footer-logo','id'=>'logo-footer', 'alt' => 'alt image','style'=>'height:35px']);

Home8::register($this);

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html">
    <meta name="robots" content="follow"/>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="<?=$description->content?>">
    <meta name="keywords" content="<?=$keyword->content?>">
    <meta name="author" content="nanta es | www.escyber.com"/>

    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
    
<?php $this->beginBody() ?>

    <!-- Header -->
    
    <div class="header hidden-print">
        <div class="container">
            <!-- Logo -->
            <?= str_replace('user/', '', Html::a($logo1Image, ['site/index'], ['class' => 'logo', 'alt'=>'Logo'])); ?>
            <!-- End Logo -->

            <!-- Topbar -->
            <div class="topbar">
                <ul class="loginbar pull-right">
                    <?php                 
                        if(Yii::$app->user->getIsGuest()){
                            echo '<li>';
                                $home = Html::a('<i class="fa fa-home"></i> Home', ['site/index'], ['class' => '']);
                                echo str_replace('user/', '', $home) ;
                            echo '</li>';
                            echo '<li class="topbar-devider"></li>';
                            echo '<li>';
                                $register = Html::a('<i class="fa fa-pencil-square-o"></i> Sign Up', ['user/registration/register'], ['class' => '']);
                                echo str_replace('user/user/', 'user/', $register);
                            echo '</li>';                            
                            echo '<li class="topbar-devider"></li>';
                            echo '<li>';
                                $login = Html::a('<i class="fa fa-sign-in"></i> Login', ['user/security/login'], ['class' => '']);
                                echo str_replace('user/user/', 'user/', $login);
                            echo '</li>';
                        }
                        else{
                            echo '<li>';
                                echo Html::a('<i class="fa fa-user"></i> '.Yii::$app->user->identity->username, ['site/index'], ['class' => '']) ;
                            echo '</li>';
                            echo '<li class="topbar-devider"></li>';
                            if(Yii::$app->user->identity->isAdmin==true){
                                echo '<li>';
                                    echo Html::a('<i class="fa fa-dashboard"></i> Dashboard', ['/backend/web/site/index'], ['class' => '']) ;
                                echo '</li>';
                                echo '<li class="topbar-devider"></li>';                                
                            }
                            echo '<li>';
                                echo Html::a(
                                    '<i class="fa fa-sign-out"></i> Sign Out',
                                    ['/site/logout'],
                                    ['data-method' => 'post','title'=>'Sign Out']
                                );                                
                            echo '</li>';
                        }
                    ?>
                </ul>
            </div>
            <!-- End Topbar -->

            <!-- Toggle get grouped for better mobile display -->
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-responsive-collapse">
                <span class="sr-only">Toggle navigation</span>
                <span class="fa fa-bars"></span>
            </button>
            <!-- End Toggle -->
        </div><!--/end container-->

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse mega-menu navbar-responsive-collapse">
            <div class="container">
                <ul class="nav navbar-nav">
                    <!-- Home -->
                    <li>
                        <?= str_replace('user/', '', Html::a('Home', ['site/index'], ['class' => ''])) ?>
                    </li>
                    <li>
                        <?= str_replace('user/', '', Html::a('Informasi', ['blog/index'], ['class' => ''])) ?>
                    </li> 
                    <?php
                        if(Yii::$app->user->getIsGuest()==false){   
                    ?>
                            <li>
                                <?= str_replace('user/', '', Html::a('PSB', ['applicant/summary', 'title'=>Yii::$app->user->identity->username], ['class' => ''])) ?>
                            </li>   
                    <?php
                        }
                    ?>
                    <!-- End Home -->
                    <!-- Search Block -->
                    <li>
                        <i class="search fa fa-search search-btn"></i>
                        <div class="search-open">
                            <div class="input-group animated fadeInDown">
                                <input type="text" class="form-control" placeholder="Search">
                                <span class="input-group-btn">
                                    <button class="btn-u" type="button">Go</button>
                                </span>
                            </div>
                        </div>
                    </li>
                    <!-- End Search Block -->
                </ul>
            </div><!--/end container-->
        </div><!--/navbar-collapse-->
    </div>
    
    <!-- END HEADER -->  

    
    
    
    <div class="wrapper">
        
        <?= Alert::widget() ?>         
        <?= $content ?>
    </div>

    <!--=== Footer Version 1 ===-->
    <div class="footer-v1 hidden-print">
        <div class="footer">
            <div class="container">
                <div class="row">
                    <!-- About -->
                    <div class="col-md-3 md-margin-bottom-40">
                        
                        <?= str_replace('user/', '', Html::a($logo2Image, ['site/index'], ['class' => '','id'=>''])) ?>
                        
                        <p>
                            <?= $office->description; ?> 
                        </p>
                    </div><!--/col-md-3-->
                    <!-- End About -->

                    <!-- Latest -->
                    <div class="col-md-3 md-margin-bottom-40">
                        <div class="posts">
                            <div class="headline"><h2>Terbaru</h2></div>

                            <ul class="list-unstyled latest-list">
                                <?php
                                    $footerQuery = Blog::find()->where(['publish_status' => $lookupTokenPublish]);

                                    $footerProvider = new ActiveDataProvider([
                                        'query' => $footerQuery,
                                        'pagination' => [
                                            'pageSize' => 3,
                                        ],
                                        'sort' => [
                                            'defaultOrder' => [
                                                'create_time' => SORT_DESC,
                                                'title' => SORT_ASC,
                                            ]
                                        ],
                                    ]);

                                    // returns an array of Blog objects
                                    $footerBlogs = $footerProvider->getModels();
                                ?>
                                <?php foreach ($footerBlogs as $footerBlogItemData) { ?>
                                    <li>
                                        <?= Html::a($footerBlogItemData->title, $footerBlogItemData->getUrl(), ['class' => '']) ?>
 
                                        <small>
                                            <?php
                                                echo Yii::$app->formatter->format($footerBlogItemData->create_time, 'date');
                                            ?>
                                        </small>
                                    </li>

                                <?php } ?>                                
                            </ul>
                        </div>
                    </div><!--/col-md-3-->  
                    <!-- End Latest --> 

                    <!-- Link List -->
                    <div class="col-md-3 md-margin-bottom-40">

                        <div class="headline"><h2><?= $footerLinks->title ?></h2></div>
                        
                        <ul class="list-unstyled link-list">
                            
                        <?php
                            $content = $footerLinks->content;
                            $content = str_replace('<ul>', '', $content);
                            $content = str_replace('</ul>', '', $content);
                            echo str_replace('<li>', '<li><i class="fa fa-angle-right"></i>', $content);
                        ?>                             
                            
                        </ul>                        
                        
                    </div><!--/col-md-3-->
                    <!-- End Link List -->                    

                    <!-- Address -->
                    <div class="col-md-3 map-img md-margin-bottom-40">

                        <div class="headline"><h2>Alamat</h2></div>                         
                        <address class="md-margin-bottom-40">
                            <?php
                                echo '<strong> '.$office->title.'</strong>';
                                $address = $office->address;
                                echo '<p>'.$address.'</p>';
                                echo '<p><i class="fa fa-phone"></i> : '.$office->phone_number.'</p>';
                                echo '<p><i class="fa fa-envelope"></i> : '.$office->email.'</p>';
                            ?>                              
                        </address>
                    </div><!--/col-md-3-->
                    <!-- End Address -->
                </div>
            </div> 
        </div><!--/footer-->

        <div class="copyright">
            <div class="container">
                <div class="row">
                    <div class="col-md-10">                               
                        <p>
                            <?= date('Y') ?> © <?php echo Yii::$app->params['Copyright']; ?> | 
                            <i class="fa fa-globe"></i> <a href="<?php echo Yii::$app->params['Website']; ?>">EsCyber</a>  | 
                            App Version <?php echo Yii::$app->params['App Version']; ?>
                        </p>
                    </div>
                </div>
            </div> 
        </div><!--/copyright-->
    </div>     
    <!--=== End Footer Version 1 ===-->    
    
    
    

    <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>



<script>
    var url = window.location;
    // Will only work if string in href matches with location
    $('li.nav a[href="'+ url +'"]').parent().addClass('active');

    // Will also work for relative and absolute hrefs
    $('ul.nav a').filter(function() {
        return this.href == url;
    }).parent().addClass('active');
</script>