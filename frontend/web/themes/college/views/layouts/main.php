<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use yii\data\ActiveDataProvider;
use common\widgets\Alert;

use backend\models\Page;
use backend\models\Office;
use backend\models\Content;
use backend\models\Blog;
use backend\models\Lookup;
use frontend\assets\CollegeAsset;

$office         = Office::findOne(1);
$description    = Content::getByToken(Yii::$app->params['ContentToken_Description']);
$keyword        = Content::getByToken(Yii::$app->params['ContentToken_Keyword']);

CollegeAsset::register($this);

$this->title = 'SMAN MBA';
?>

<?php $this->beginPage() ?>

<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <meta name="description" content="<?=$description->content?>">
    <meta name="keywords" content="<?=$keyword->content?>">
    <meta name="author" content="nanta es | www.escyber.com"/>
    <link rel="shortcut icon" href=<?= Yii::$app->urlManager->baseUrl .'/themes/college/favicon.ico'?>

    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>

<body>
<?php $this->beginBody() ?>
    <div class="wrapper">
        <!-- ******HEADER****** -->
        <header class="header">
            <div class="top-bar">
                <div class="container">
                    <div class="row">
                        <ul class="social-icons col-md-6 col-12 d-none d-md-block">
                            <li>
                                <?= Html::a('<i class="fa fa-home"></i>', ['site/index']);?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-newspaper-o"></i>', ['blog/index']);?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-archive"></i>', ['archive/index']);?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-calendar"></i>', ['event/index']);?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-picture-o"></i>', ['album/index']);?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-file-text-o"></i>', ['site/terms']);?>
                            </li>
                            <li class="row-end">
                                <?= Html::a('<i class="fa fa-university"></i>', ['site/about']);?>
                            </li>

                        </ul><!--//social-icons-->
                        <form class="col-md-6 col-12 search-form" role="search">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Search the site...">
                            </div>
                            <button type="submit" class="btn btn-theme">Go</button>
                        </form>
                    </div><!--//row-->
                </div>
            </div><!--//to-bar-->
            <div class="header-main container">
                <div class="row">
                    <h1 class="logo col-md-4 col-12">
                        <?php
                            $logo1 = Content::getByToken(Yii::$app->params['College_Logo_1']);
                            $image = Html::img(str_replace('frontend', 'backend', $logo1->getImageUrl()), ['id'=>'logo', 'alt'=>'Logo', 'style' => 'width:245px;height:55px']);
                            echo Html::a($image, ['site/index'])
                        ?>

                    </h1><!--//logo-->
                    <div class="info col-md-8 col-12">
                        <ul class="menu-top pull-right d-none d-md-block">
                            <li class="divider">
                                <?= Html::a('<i class="fa fa-home"></i>Home', ['site/index']) ?>
                            </li>
                            <?php
                                $backend = Yii::$app->urlManager->createUrl('./../../backend/web/site/index');
                                $frontend = Yii::$app->urlManager->createUrl('./../../frontend/web/site/index');

                                if(Yii::$app->user->getIsGuest()){

                                    echo '<li>';
                                        echo Html::a('<i class="fa fa-sign-in"></i> Login', ['user/security/login'], ['class' => '']);
                                    echo '</li>';
                                }
                                else{
                                    echo '<li class="divider">';
                                        echo Html::a('<i class="fa fa-dashboard"></i> Dashboard', ['/backend/web/site/index'], ['class' => '']) ;
                                    echo '</li>';
                                    echo '<li>';
                                        echo Html::a('<i class="fa fa-sign-out"></i> Sign Out', ['user/security/logout'], ['data-method' => 'POST']);
                                    echo '</li>';
                                }
                            ?>
                        </ul><!--//menu-top-->
                        <br />
                        <div class="contact pull-right">
                            <p class="phone" style="margin-top: -5px"><i class="fa fa-phone"></i><?= $office->phone_number;?></p>
                            <p class="email"><i class="fa fa-envelope"></i><?= $office->email;?></p>
                        </div><!--//contact-->
                    </div><!--//info-->
                </div><!--//row-->
            </div><!--//header-main-->
        </header><!--//header-->


        <!-- ******NAV****** -->
        <div class="main-nav-wrapper">
            <div class="container">
                <nav class="main-nav navbar navbar-expand-md" role="navigation">
                    <button class="navbar-toggler collapsed" type="button" data-toggle="collapse" data-target="#navbar-collapse">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button><!--//nav-toggle-->

                    <div class="navbar-collapse collapse" id="navbar-collapse">
                        <ul class="nav navbar-nav">
                            <li class="nav-item">
                                <?= Html::a('Home', ['site/index'],['class'=>'nav-link']);?>
                                <!--<a class="active nav-link" href="index.html">Home</a>-->
                            </li>
                            <li class="nav-item">
                                <?= Html::a('News', ['blog/index'],['class'=>'nav-link']);?>
                            </li>
                            <li class="nav-item">
                                <?= Html::a('Arsip', ['archive/index'],['class'=>'nav-link']);?>
                            </li>
                            <li class="nav-item">
                                <?= Html::a('Galeri', ['album/index'],['class'=>'nav-link']);?>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown-1" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Pages <i class="fa fa-angle-down"></i></a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <?php
                                        $pages = Page::find()->orderBy(['sequence'=>SORT_ASC])->all();
                                        foreach ($pages as $pageModel) {
                                    ?>
                                        <?= Html::a($pageModel->title, ['page/view','id'=>$pageModel->id,'title'=>$pageModel->title],['class'=>'dropdown-item']);?>
                                    <?php
                                        }
                                    ?>
                                </div><!--//dropdown-menu-->
                            </li>

                            <li class="nav-item">
                                <?= Html::a('Terms', ['site/terms'],['class'=>'nav-link']);?>
                            </li>
                            <li class="nav-item">
                                <?= Html::a('Contact', ['site/contact'],['class'=>'nav-link']);?>
                            </li>
                            <li class="nav-item">
                                <?= Html::a('About', ['site/about'],['class'=>'nav-link']);?>
                            </li>
                        </ul><!--//nav-->
                    </div><!--//navabr-collapse-->

                </nav><!--//main-nav-->
            </div><!--//container-->
        </div><!--//main-nav-container-->


        <div class="content container">
            <?= Alert::widget() ?>
            <?= $content ?>
        </div>


    </div>


    <!-- ******FOOTER****** -->
    <footer class="footer">
        <div class="footer-content">
            <div class="container">
                <div class="row">
                    
                <div class="footer-col col-md-3 about">
                    <div class="footer-col-inner">
                        <h3>About</h3>
                        <p><?= $office->description;?></p>
                    </div><!--//footer-col-inner-->
                </div><!--//foooter-col-->                      
                    
                <div class="footer-col col-md-2 about">
                    <div class="footer-col-inner">
                        <h3>Links</h3>
                        <ul>
                            <li>
                                <?= Html::a('<i class="fa fa-caret-right"></i>About', ['site/contact']);?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-caret-right"></i>Contact', ['site/contact']);?>
                            <li>
                                <?= Html::a('<i class="fa fa-caret-right"></i>Terms', ['site/terms']) ?>
                            </li>

                        </ul>
                    </div><!--//footer-col-inner-->
                </div><!--//foooter-col-->
                
                <div class="footer-col col-md-4 newsletter">
                    <div class="footer-col-inner">

                        <h3>Latest</h3>
                        <?php
                            /**
                             * W A R T A  T E R B A R U
                             */
                            $footerNewsQuery = Blog::find()->limit(3)
                                    ->where(['publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])]);

                            $footerNewsProvider = new ActiveDataProvider([
                                'query' => $footerNewsQuery,
                                'pagination' => false,
                                'sort' => [
                                    'defaultOrder' => [
                                        'create_time' => SORT_DESC,
                                    ]
                                ],
                            ]);


                            foreach ($footerNewsProvider->getModels() as $blogModel) {
                        ?>

                        
                                <div class="media">
                                    <div class="media-left">
                                        
                                        <?php $img = Html::img($blogModel->getCover($blogModel->content),[
                                            'class'=>'media-object',
                                            'style'=>'width:100px;height:75px;padding:5px'
                                        ]); ?>
                                        <?= Html::a(str_replace('frontend', 'backend', $img), $blogModel->getUrl()) ?>                                        
                                        
                                    </div>
                                    <div class="media-body">
                                        <h6 ><small><?= Html::a($blogModel->title, $blogModel->getUrl()) ?></small></h6>
                                        <p class="by-author"><?= Yii::$app->formatter->format($blogModel->create_time, 'date'); ?></p>
                                        <!--DESCRIPTION-->
                                    </div>
                                </div>                        
                        <?php
                            }
                        ?>

                    </div><!--//footer-col-inner-->
                    
                </div><!--//foooter-col-->
                
                <div class="footer-col col-lg-3 col-12 contact">
                    <div class="footer-col-inner">
                        <h3>Contact us</h3>
                        <div class="row">
                            <p class="adr clearfix col-lg-12 col-md-4 col-12">
                                <!--<i class="fa fa-map-marker pull-left"></i>-->
                                <span class="adr-group pull-left">
                                    <span class="street-address"><?= $office->title;?></span><br>
                                    <span class="region"><?= $office->address;?></span><br>
<!--                                    <span class="postal-code"></span><br>
                                    <span class="country-name"></span>-->
                                </span>
                            </p>
                            <p class="tel col-lg-12 col-md-4 col-12"><i class="fa fa-phone"></i><?= $office->phone_number;?></p>
                            <p class="email col-lg-12 col-md-4 col-12"><i class="fa fa-envelope"></i><?= $office->email;?></p>
                        </div>
                    </div><!--//footer-col-inner-->
                </div><!--//foooter-col-->
                </div>
            </div>
        </div><!--//footer-content-->
        <div class="bottom-bar">
            <div class="container">
                <div class="row">
                    <small class="copyright col-lg-6 col-12"><?= date('Y') ?> © <?php echo Yii::$app->params['Copyright']; ?></small>
                    <ul class="social pull-right col-lg-6 col-12">
                            <li>
                                <?= Html::a('<i class="fa fa-home"></i>', ['site/index']);?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-newspaper-o"></i>', ['blog/index']);?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-archive"></i>', ['archive/index']);?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-calendar"></i>', ['event/index']);?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-picture-o"></i>', ['album/index']);?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-file-text-o"></i>', ['site/terms']);?>
                            </li>
                            <li class="row-end">
                                <?= Html::a('<i class="fa fa-university"></i>', ['site/about']);?>
                            </li>
                    </ul><!--//social-->
                </div><!--//row-->
            </div><!--//container-->
        </div><!--//bottom-bar-->
    </footer><!--//footer-->


    <?php $this->endBody() ?>


    </body>
</html>
<?php $this->endPage() ?>

<script>
    var url = window.location;
    // Will only work if string in href matches with location
    $('ul.nav a[href="'+ url +'"]').parent().addClass('active');

    // Will also work for relative and absolute hrefs
    $('ul.nav a').filter(function() {
        return this.href == url;
    }).parent().addClass('active');
</script>
