<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;

use backend\models\Office;
use backend\models\Archive;
use backend\models\Blog;
use backend\models\ThemeDetail;
use frontend\assets\LawyerAsset;


$this->registerMetaTag(Yii::$app->params['meta_author'], 'meta_author');
$this->registerMetaTag(Yii::$app->params['meta_description'], 'meta_description');
$this->registerMetaTag(Yii::$app->params['meta_keywords'], 'meta_keywords');

$this->registerMetaTag(Yii::$app->params['og_site_name'], 'og_site_name');
$this->registerMetaTag(Yii::$app->params['og_title'], 'og_title');
$this->registerMetaTag(Yii::$app->params['og_description'], 'og_description');
$this->registerMetaTag(Yii::$app->params['og_type'], 'og_type');
$this->registerMetaTag(Yii::$app->params['og_url'], 'og_url');
$this->registerMetaTag(Yii::$app->params['og_image'], 'og_image');
$this->registerMetaTag(Yii::$app->params['og_width'], 'og_width');
$this->registerMetaTag(Yii::$app->params['og_height'], 'og_height');
$this->registerMetaTag(Yii::$app->params['og_updated_time'], 'og_updated_time');

$this->registerMetaTag(Yii::$app->params['twitter_title'], 'twitter_title');
$this->registerMetaTag(Yii::$app->params['twitter_description'], 'twitter_description');
$this->registerMetaTag(Yii::$app->params['twitter_card'], 'twitter_card');
$this->registerMetaTag(Yii::$app->params['twitter_url'], 'twitter_url');
$this->registerMetaTag(Yii::$app->params['twitter_image'], 'twitter_image');

$this->registerMetaTag(Yii::$app->params['googleplus_name'], 'googleplus_name');
$this->registerMetaTag(Yii::$app->params['googleplus_description'], 'googleplus_description');
$this->registerMetaTag(Yii::$app->params['googleplus_image'], 'googleplus_image');

$footerLinks    = ThemeDetail::getByToken(Yii::$app->params['ContentToken_Links']);
$description    = ThemeDetail::getByToken(Yii::$app->params['ContentToken_Description']);
$keyword        = ThemeDetail::getByToken(Yii::$app->params['ContentToken_Keyword']);

$logo1          = ThemeDetail::getByToken(Yii::$app->params['ContentToken_Logo1']);
$logo1Url       = str_replace('frontend', 'backend', $logo1->getImageUrl());
$logo1Image     = Html::img($logo1Url, ['style'=>'width:200px;height:60px'],['alt' => 'alt image']);

$office         = Office::findOne(1);
$blogLatests    = Blog::find()->limit(3)
                    ->where([
                        'publish_status' => Blog::PUBLISH_STATUS_YES
                    ])
                    ->orderBy(['created_at'=>SORT_DESC])
                    ->all();

$countNewBlogs = 0;
foreach ($blogLatests as $blogModel) {
    $daysAgo        = (time() - $blogModel->created_at);
    $formatToDays   = intval($daysAgo / 86400);
    
    if($formatToDays < 4){
        $countNewBlogs = $countNewBlogs+1;
    }
}

$archiveLatests    = Archive::find()->limit(3)
                    ->where([
                        'archive_type' => Archive::IS_VISIBLE_PUBLIC
                    ])
                    ->orderBy(['created_at'=>SORT_DESC])
                    ->all();

$countNewArchives = 0;
foreach ($archiveLatests as $model) {
    $daysAgo        = (time() - $model->created_at);
    $formatToDays   = intval($daysAgo / 86400);
    
    if($formatToDays < 4){
        $countNewArchives = $countNewArchives+1;
    }
}

LawyerAsset::register($this);

?>

<?php $this->beginPage() ?>

<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">

<head>
    <meta http-equiv="Content-Type" content="text/html">
    <meta name="robots" content="follow" />
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php
        Yii::$app->params['meta_author']['content']         = 'Nanta Es | '.Yii::$app->params['Website'];
        Yii::$app->params['meta_description']['content']    = strip_tags($description->content);
        Yii::$app->params['meta_keywords']['content']       = strip_tags($keyword->content);

        Yii::$app->params['og_site_name']['content']        = Yii::$app->name;
    ?>

    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>

<body>
    <?php $this->beginBody() ?>
    <main class="g-pt-65 g-pt-90--md">
        <!-- Header -->
        <header id="js-header" class="u-header u-header--sticky-top u-header--change-appearance g-z-index-9999"
                data-header-fix-moment="100">
            <div class="u-header__section g-bg-white g-transition-0_3 g-py-6 g-py-18--md"
                 data-header-fix-moment-exclude="g-py-18--md"
                 data-header-fix-moment-classes="u-shadow-v18 g-py-13--md">
                <nav class="navbar navbar-expand-lg g-py-0">
                    <div class="container g-pos-rel">
                        <!-- Logo -->
                        <a href="#" class="js-go-to navbar-brand u-header__logo hidden-print"
                           data-type="static">
                            <?= str_replace('user/', '', Html::a($logo1Image, ['site/index'],
                                    ['class' => 'u-header__logo-img u-header__logo-img--main hidden-print', 'alt'=>'Logo'])); ?>

                        </a>
                        <!-- End Logo -->

                        <!-- Navigation -->
                        <div class="collapse navbar-collapse align-items-center flex-sm-row" id="navBar" data-mobile-scroll-hide="true">
                            <ul id="js-scroll-nav" class="navbar-nav text-uppercase g-font-weight-700 g-font-size-11 g-pt-20 g-pt-5--lg ml-auto">
                                <li class="nav-item g-mr-15--lg g-mb-7 g-mb-0--lg">
                                    <?php
                                        $siteIndex = Html::a('Beranda', ['site/index'], ['class' => 'nav-link p-0']);
                                        echo str_replace('user/', '', $siteIndex);
                                    ?>
                                </li>
                                <li class="nav-item g-mr-15--lg g-mb-7 g-mb-0--lg">
                                    <?php
                                        $daysBlog = '';
                                        if($countNewBlogs > 0){
                                            $daysBlog = '<span class="float-right u-label u-label-num u-label--sm u-label-default g-color-white g-rounded-15 g-ml-5">'.$countNewBlogs.'</span>';
                                        }
                                        $blog = Html::a('Informasi'.$daysBlog, ['blog/index'], ['class' => 'nav-link p-0']);
                                        echo str_replace('user/', '', $blog);
                                    ?>
                                </li>
                                <li class="nav-item g-mr-15--lg g-mb-7 g-mb-0--lg">
                                    <?php
                                        $daysArchive = '';
                                        if($countNewArchives > 0){
                                            $daysArchive = '<span class="float-right u-label u-label-num u-label--sm u-label-default g-color-white g-rounded-15 g-ml-5">'.$countNewArchives.'</span>';
                                        }
                                        $archive = Html::a('Download'.$daysArchive, ['archive/index'], ['class' => 'nav-link p-0']);
                                        echo str_replace('user/', '', $archive);
                                    ?>
                                </li>

                                <?php
                                    if(Yii::$app->user->getIsGuest()){
                                        echo '<li class="nav-item g-mr-15--lg g-mb-7 g-mb-0--lg">';
                                            $register = Html::a('Daftar Akun', ['user/registration/register'], ['class' => 'nav-link p-0']);
                                            echo str_replace('user/user/', 'user/', $register);
                                        echo '</li>';

                                        echo '<li class="nav-item g-mr-15--lg g-mb-7 g-mb-0--lg">';
                                            $login = Html::a('Login', ['user/security/login'], ['class' => 'nav-link p-0']);
                                            echo str_replace('user/user/', 'user/', $login);
                                        echo '</li>';
                                    }
                                    else{
                                        if(Yii::$app->user->identity->isAdmin==true){
                                            echo '<li class="nav-item g-mr-15--lg g-mb-7 g-mb-0--lg">';
                                                echo Html::a('Dashboard', ['/backend/web/site/index'],
                                                        ['class' => 'nav-link p-0']);
                                            echo '</li>';
                                            echo '<li class="nav-item g-mr-15--lg g-mb-7 g-mb-0--lg">';
                                                echo Html::a('Manage Users', ['/user/admin/index'],
                                                        ['class' => 'nav-link p-0']);
                                            echo '</li>';
                                        }
                                        else{
                                            echo '<li class="nav-item g-mr-15--lg g-mb-7 g-mb-0--lg">';
                                                echo str_replace('user/', '', Html::a('Pendaftaran ('.Yii::$app->user->identity->username.')', ['applicant/summary', 'title'=>Yii::$app->user->identity->username],
                                                        ['class' => 'nav-link p-0'])) ;
                                            echo '</li>';
                                        }
                                        echo '<li class="nav-item g-mr-15--lg g-mb-7 g-mb-0--lg">';
                                            echo Html::a(
                                                '<i class="fa fa-sign-out"></i> Sign Out',
                                                ['/site/logout'],
                                                ['class' => 'nav-link p-0','data-confirm' => "Logout?", 'data-method' => 'POST','title'=>'Sign Out']
                                            );
                                        echo '</li>';
                                    }
                                ?>
                            </ul>
                        </div>
                        <!-- End Navigation -->

                         <!--Responsive Toggle Button-->
                        <button class="navbar-toggler btn g-line-height-1 g-brd-none g-pa-0 g-pos-abs g-top-20 g-right-0" type="button"
                                aria-label="Toggle navigation"
                                aria-expanded="false"
                                aria-controls="navBar"
                                data-toggle="collapse"
                                data-target="#navBar">
                            <span class="hamburger hamburger--slider">
                                <span class="hamburger-box">
                                    <span class="hamburger-inner"></span>
                                </span>
                            </span>
                        </button>
                         <!--End Responsive Toggle Button-->
                    </div>
                </nav>
            </div>
        </header>
        <!-- End Header -->
    </main>



    <div class="">
        <?php
//            Breadcrumbs::widget([
//                'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
//            ])
        ?>
        <?= $content ?>
    </div>



    <!-- Copyright Footer -->
    <footer class="g-bg-gray-dark-v1 g-color-white-opacity-0_8 g-py-20 hidden-print">
        <div class="container">
            <div class="row">
                <div class="col-md-8 text-center text-md-left g-mb-10 g-mb-0--md">
                    <div class="d-lg-flex">
                        <small class="d-block g-font-size-default g-mr-10 g-mb-10 g-mb-0--md"><?= date('Y') ?> ©
                            <?php echo Yii::$app->params['Copyright']; ?>.</small>
                        <ul class="u-list-inline">
                            <li class="list-inline-item">
                                <a class="g-color-white-opacity-0_8 g-color-white--hover" href="#">Privacy Policy</a>
                            </li>
                            <li class="list-inline-item">
                                <span>|</span>
                            </li>
                            <li class="list-inline-item">
                                <?= Html::a('Terms of Use', ['site/terms'], ['class' => 'g-color-white-opacity-0_8 g-color-white--hover']) ?>
                            </li>
                            <li class="list-inline-item">
                                <span>|</span>
                            </li>
                            <li class="list-inline-item">
                                <a class="g-color-white-opacity-0_8 g-color-white--hover" href="#">License</a>
                            </li>
                            <li class="list-inline-item">
                                <span>|</span>
                            </li>
                            <li class="list-inline-item">
                                <a class="g-color-white-opacity-0_8 g-color-white--hover" href="#">Support</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-4 align-self-center">
                    <ul class="list-inline text-center text-md-right mb-0">
                        <li class="list-inline-item g-mx-10" data-toggle="tooltip" data-placement="top"
                            title="Facebook">
                            <a href="#" class="g-color-white-opacity-0_5 g-color-white--hover">
                                <i class="fa fa-facebook"></i>
                            </a>
                        </li>
                        <li class="list-inline-item g-mx-10" data-toggle="tooltip" data-placement="top" title="Skype">
                            <a href="#" class="g-color-white-opacity-0_5 g-color-white--hover">
                                <i class="fa fa-skype"></i>
                            </a>
                        </li>
                        <li class="list-inline-item g-mx-10" data-toggle="tooltip" data-placement="top"
                            title="Linkedin">
                            <a href="#" class="g-color-white-opacity-0_5 g-color-white--hover">
                                <i class="fa fa-linkedin"></i>
                            </a>
                        </li>
                        <li class="list-inline-item g-mx-10" data-toggle="tooltip" data-placement="top"
                            title="Pinterest">
                            <a href="#" class="g-color-white-opacity-0_5 g-color-white--hover">
                                <i class="fa fa-pinterest"></i>
                            </a>
                        </li>
                        <li class="list-inline-item g-mx-10" data-toggle="tooltip" data-placement="top" title="Twitter">
                            <a href="#" class="g-color-white-opacity-0_5 g-color-white--hover">
                                <i class="fa fa-twitter"></i>
                            </a>
                        </li>
                        <li class="list-inline-item g-mx-10" data-toggle="tooltip" data-placement="top"
                            title="Dribbble">
                            <a href="#" class="g-color-white-opacity-0_5 g-color-white--hover">
                                <i class="fa fa-dribbble"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
    <!-- End Copyright Footer -->

    <a class="js-go-to u-go-to-v1" href="#" data-type="fixed" data-position='{
       "bottom": 15,
       "right": 15
       }' data-offset-top="400" data-compensation="#js-header" data-show-effect="zoomIn">
        <i class="hs-icon hs-icon-arrow-top"></i>
    </a>

    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>

