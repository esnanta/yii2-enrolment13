<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use yii\data\ActiveDataProvider;

use frontend\assets\ComingSoon;

use backend\models\Office as Office;
use backend\models\Blog as Blog;
use backend\models\ThemeDetail as ThemeDetail;
use backend\models\Category as Category;
use backend\models\PageType as PageType;

use common\helper\CacheCloud;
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

$footerLinks    = ThemeDetail::getByToken(Yii::$app->params['ContentToken_Links']);
$description    = ThemeDetail::getByToken(Yii::$app->params['ContentToken_Description']);
$keyword        = ThemeDetail::getByToken(Yii::$app->params['ContentToken_Keyword']);

$logo1          = ThemeDetail::getByToken(Yii::$app->params['ContentToken_Logo1']);
$logo1Url       = str_replace('frontend', 'backend', $logo1->getImageUrl());
$logo1Image     = Html::img($logo1Url, ['style'=>'height:45px'],['alt' => 'alt image']);

$logo2          = ThemeDetail::getByToken(Yii::$app->params['ContentToken_Logo2']);
$logo2Url       = str_replace('frontend', 'backend', $logo2->getImageUrl());
$logo2Image     = Html::img($logo2Url, ['class' => 'footer-logo','id'=>'logo-footer', 'alt' => 'alt image','style'=>'height:35px']);

$cacheCloud     = new CacheCloud();
$blogLatests    = Blog::find()->limit(3)
                    ->where([
                        'publish_status' => $cacheCloud->getLookupToken(Yii::$app->params['LookupToken_Publish']) 
                    ])
                    ->orderBy(['create_time'=>SORT_DESC])
                    ->all();

ComingSoon::register($this);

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
    
        <?= Alert::widget() ?>         
        <?= $content ?>    

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>