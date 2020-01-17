<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use yii\data\ActiveDataProvider;

use frontend\assets\Blog19Asset;
use common\widgets\Alert;
use common\widgets\Blog19TagCloud2;

use backend\models\Office as Office;
use backend\models\Blog as Blog;
use backend\models\Lookup as Lookup;
use backend\models\ThemeDetail as ThemeDetail;
use backend\models\Category as Category;
use backend\models\PageType as PageType;
use backend\models\Page as Page;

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
$timeLine       = Category::find()->where(['time_line'=>Lookup::getId(Yii::$app->params['LookupToken_YES'])])->orderBy(['sequence' => SORT_ASC])->one();

$footerLinks    = ThemeDetail::getByToken(Yii::$app->params['ContentToken_Links']);
$description    = ThemeDetail::getByToken(Yii::$app->params['ContentToken_Description']);
$keyword        = ThemeDetail::getByToken(Yii::$app->params['ContentToken_Keyword']);

$logo1          = ThemeDetail::getByToken(Yii::$app->params['ContentToken_Logo1']);
$logo1Url       = str_replace('frontend', 'backend', $logo1->getImageUrl());
$logo1Image     = Html::img($logo1Url, ['style'=>'width:200px;height:40px'],['alt' => 'alt image']);

$logo2          = ThemeDetail::getByToken(Yii::$app->params['ContentToken_Logo2']);
$logo2Url       = str_replace('frontend', 'backend', $logo2->getImageUrl());
$logo2Image     = Html::img($logo2Url, ['style'=>'width:200px;height:40px'],['alt' => 'alt image']);

Blog19Asset::register($this);

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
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
    <div class="header-v8 header-sticky">
        <!-- Topbar blog -->
        <div class="blog-topbar">
            <div class="topbar-search-block">
                <div class="container">
                    <form action="">
                        <input type="text" class="form-control" placeholder="Search">
                        <div class="search-close"><i class="icon-close"></i></div>
                    </form>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-sm-8 col-xs-8">
                        <div class="topbar-time">

                            <?php echo Yii::$app->formatter->format('now', 'date'); ?>

                        </div>
                        <div class="topbar-toggler"><span class="fa fa-angle-down"></span></div>
                        <ul class="topbar-list topbar-menu">
                            <li><?php echo $office->title;?></li>
                            <li><i class="fa fa-phone"></i> <?php echo $office->phone_number;?></li>
                            <li><i class="fa fa-fax"></i> <?php echo $office->fax_number;?></li>
                        </ul>
                    </div>
                    <div class="col-sm-4 col-xs-4 clearfix">
                        <i class="fa fa-search search-btn pull-right"></i>
                        <ul class="topbar-list topbar-log_reg pull-right visible-sm-block visible-md-block visible-lg-block">


                            <?php
                            
                                if(Yii::$app->user->getIsGuest()){
                                    echo '<li>';
                                        $home = Html::a('<i class="fa fa-home"></i> Home', ['site/index'], ['class' => '']);
                                        echo str_replace('user/', '', $home) ;
                                    echo '</li>';
                                    echo '<li>';
                                        //FRONTEND
                                        //$login = Html::a('<i class="fa fa-sign-in"></i> Login', ['user/security/login'], ['class' => '']);
                                    
                                        //BACKEND
                                        $login = Html::a('<i class="fa fa-sign-in"></i> Login', ['admin/user/login'], ['class' => '']);
                                        echo str_replace('user/user/', 'user/', $login);
                                    echo '</li>';
                                }
                                else{
                                    echo '<li>';
                                        echo Html::a('<i class="fa fa-home"></i> Home', ['site/index'], ['class' => '']) ;
                                    echo '</li>';
                                    
                                    if(Yii::$app->user->identity->isAdmin==true){
                                        echo '<li>';
                                            echo Html::a('<i class="fa fa-dashboard"></i> Dashboard', ['/backend/web/site/index'], ['class' => '']) ;
                                        echo '</li>';                           
                                    }                                    
                                    
                                    echo '<li>';
                                        echo Html::a('<i class="fa fa-sign-out"></i> Sign Out', ['user/security/logout'], ['data-method' => 'POST']);
                                    echo '</li>';
                                }
                            ?>

                        </ul>
                    </div>
                </div><!--/end row-->
            </div><!--/end container-->
        </div>
        <!-- End Topbar blog -->



        <!-- Navbar -->
        <div class="navbar mega-menu" role="navigation">
            <div class="container">
                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="res-container">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-responsive-collapse">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>

                    <div class="navbar-brand">
                        <?= str_replace('user/', '', Html::a($logo1Image, ['site/index'], ['class' => ''])); ?>
                    </div>
                </div><!--/end responsive container-->

                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse navbar-responsive-collapse">
                    <div class="res-container">
                        <ul class="nav navbar-nav">

                            <li>
                                <?= str_replace('user/', '',Html::a('Beranda', ['site/index'], ['class' => ''])) ?>
                            </li>
                            
                            <?php if($timeLine != null) { ?>

                                <li>
                                    <?= str_replace('user/', '',Html::a($timeLine->title, ['category/time-line'], ['class' => ''])) ?>
                                </li>
                                
                            <?php } ?>
                                
                            <li>
                                <?= str_replace('user/', '',Html::a('Artikel', ['blog/index'], ['class' => ''])) ?>
                            </li>

<!--                            <li>
                                <?php // str_replace('user/', '', Html::a('Arsip', ['archive/index'], ['class' => ''])) ?>
                            </li>-->
                            
                            
                            <!-- PAGE -->
                            <li class="dropdown home" style="padding-left: 20px">
                                <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown">
                                    Pages
                                </a>
                                <ul class="dropdown-menu">

                                    <?php
                                        foreach ($pageTypes as $pageTypeModel) {
                                            $pages      = Page::find()->where(['page_type_id'=>$pageTypeModel->id])->orderBy(['sequence' => SORT_ASC])->all();
                                    ?>
                                        <!-- Post Layouts -->
                                        <li class="dropdown-submenu">
                                            <a href="javascript:void(0);"><?= $pageTypeModel->title ?></a>
                                            <ul class="dropdown-menu">
                                                <?php
                                                    foreach ($pages as $pageModel) {
                                                        echo '<li>'.Html::a($pageModel->title, $pageModel->getUrl()).'</li>';
                                                    }
                                                ?>
                                            </ul>
                                        </li>
                                    <?php
                                        }
                                    ?>
                                </ul>
                            </li>
                            <!-- END PAGE -->
                            
                            
<!--                            <li>
                                <?php // str_replace('user/', '', Html::a('Penulis', ['author/index'], ['class' => ''])) ?>
                            </li>-->


<!--                            <li>
                                <?php //str_replace('user/', '', Html::a('Staff', ['staff/index'], ['class' => ''])) ?>
                            </li>-->
                            
                            
                            <li>
                                <?= str_replace('user/', '', Html::a('Terms', ['site/terms'], ['class' => ''])) ?>
                            </li>      
                            <li>
                                <?= str_replace('user/', '', Html::a('About', ['site/about'], ['class' => ''])) ?>
                            </li>
<!--                            <li>
                                <?php //Html::a('Contact', ['site/contact'], ['class' => '']) ?>
                            </li>                              -->


                        </ul>
                    </div><!--/responsive container-->
                </div><!--/navbar-collapse-->
            </div><!--/end contaoner-->
        </div>
        <!-- End Navbar -->
    </div>
    <!-- End Header -->


    <div class="container content" style="padding-top: 10px">
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>


    <!-- Footer -->
    <!--=== Footer v8 ===-->
    <div class="footer-v8">
        <footer class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 col-sm-6 column-one md-margin-bottom-50">

                        <?= str_replace('user/', '', Html::a($logo2Image, ['site/index'], ['class' => ''])) ?>

                        <p class="margin-bottom-20 margin-top-20">
                            <?= $office->description; ?>
                        </p>

                        <span>Kantor:</span>
                        <p><?= $office->address;?></p>
                        <hr>
                        <span>Contact:</span>
                        <p><i class='fa fa-phone'></i> <?= $office->phone_number;?></p>
                        <p><i class='fa fa-fax'></i> <?= $office->fax_number;?></p>
                        <hr>
                        <span>Email Address:</span>
                        <a href="#"><?= $office->email;?></a>
                    </div>

                    <div class="col-md-3 col-sm-6 md-margin-bottom-50">
                        <h2>Tags</h2>
                        <!-- Tag Links v4 -->
                        <?= Blog19TagCloud2::widget([
                            'title' => 'Tags',
                            'maxTags' => 5,
                        ]) ?>
                        <!-- End Tag Links v4 -->

                    </div>

                    <div class="col-md-3 col-sm-6 md-margin-bottom-50">
                        <h2>Latest News</h2>
                        <?php
                            $footerQuery = Blog::find()->where(['publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])]);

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

                            <div class="latest-news margin-bottom-20">

                                <?php
                                    $html = $footerBlogItemData->content;
                                    $imgSource = str_replace('frontend', 'backend', $footerBlogItemData->getCover($html));
                                    echo Html::img($imgSource, ['style'=>'width:65px;height:45px'],['alt' => 'alt image']);
                                ?>

                                <h3>
                                    <?= Html::a($footerBlogItemData->title, $footerBlogItemData->getUrl(), ['class' => '']) ?>
                                </h3>
                                <p>
                                    <?php
                                        echo Yii::$app->formatter->format($footerBlogItemData->create_time, 'date');
                                    ?>
                                </p>
                            </div>

                        <?php } ?>

                        <!-- End Latest News -->
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <h2><?php echo $footerLinks->title ?></h2>
                        <!-- Footer Lists -->
                        <ul class="footer-lists">
                            <?php
                                $contentLinks   = $footerLinks->content;
                                $contentReplace = str_replace('<ul>', '', $contentLinks);
                                $contentNew     = str_replace('</ul>', '', $contentReplace);
                                echo str_replace('<li>', '<li><i class="fa fa-angle-right"></i>', $contentNew);
                            ?>
                        </ul>
                        <!-- End Footer Lists -->
                    </div>
                </div><!--/end row-->
            </div><!--/end container-->
        </footer>

        <footer class="copyright">
            <div class="container">
                <ul class="list-inline terms-menu">
                    <li><?= date('Y') ?> © <?php echo Yii::$app->params['Copyright']; ?></li>
                    <li class="home"><i class="fa fa-globe"></i> <a href="<?php echo Yii::$app->params['Website']; ?>">EsCyber</a> </li>
                    <li>All rights reserved.</li>
                    <li>Version <?php echo Yii::$app->params['App Version']; ?></li>
                </ul>
            </div><!--/end container-->
        </footer>
    </div>
    <!--=== End Footer v8 ===-->
    <!-- End Footer -->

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