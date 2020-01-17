<?php

use yii\helpers\Html;
use backend\models\ThemeDetail;

$aboutHeroTitle     = ThemeDetail::getByToken('441');
$aboutHeroCaption   = ThemeDetail::getByToken('442');
$aboutHeroImage     = ThemeDetail::getByToken('443');

$aboutTitle         = ThemeDetail::getByToken('446');
$aboutCaption       = ThemeDetail::getByToken('447');
$aboutLabel         = ThemeDetail::getByToken('448');
$aboutImage         = ThemeDetail::getByToken('449');

$contentSliders     = ThemeDetail::find()
                        ->where(['token' => '451'])
                        ->orWhere(['token' => '452'])
                        ->orWhere(['token' => '453'])
                        ->orderBy(['create_time'=>SORT_ASC])
                        ->all();  


$img                = Html::img(str_replace('frontend', 'backend', $aboutImage->getImageUrl()), 
                        ['class'=>'img-responsive img-thumbnail full-width']);

$imgBackground      = Html::img(str_replace('frontend', 'backend', $aboutHeroImage->getImageFile()), 
                        ['class'=>'img-responsive','style'=>'width:1287px;height:503px']);

$this->title = Yii::$app->name;
?>

    

<div class="breadcrumbs-v3 breadcrumbs-lg" style="width:1287px;height:503px;background:url('<?= str_replace('frontend', 'backend', $aboutHeroImage->getImageUrl())?>')">
    <div class="container">
        <h1><?= $aboutHeroTitle->content;?></h1>
        <p><?= $aboutHeroCaption->content;?></p>
    </div>
</div>


<div class="container content-sm">
    <div class="row">
        
        <div class="col-md-6 md-margin-bottom-50">
            <div class="headline-left margin-bottom-30">
                <h2 class="headline-brd heading-md"><?=$aboutTitle->content;?> <span class="color-green"><?=$aboutLabel->content;?></span></h2>
            </div>
            <p><?= $aboutCaption->content; ?></p>
            
        </div>
        
        <div class="col-md-6 md-margin-bottom-50">
            <div class="headline-left margin-bottom-30">
                <h2 class="headline-brd heading-md">Galeri <span class="color-green">Galeri</span></h2>
            </div>
            
            <div id="myCarousel" class="carousel slide carousel-v1">
                <div class="carousel-inner">
                    <?php

                        $isItemActive = '';
                        foreach ($contentSliders as $i => $photoModel) {
                            $isItemActive = ($i==0) ? 'active' :'';
                    ?>
                        <div class="item <?=$isItemActive;?>">
                            <?= Html::img(str_replace('frontend', 'backend', $photoModel->getImageUrl()), 
                                    ['class'=>'img-responsive','style'=>'width:555px;height:365px'])?> 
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

        </div>

    </div>

    <hr>
    
    <div class="row">
        <div class="col-md-12 md-margin-bottom-50">          
            <?=
                $this->render('map', [
                    'model' => $model,
                    'office' => $office   
                ]);
            ?>              
        </div>    
    </div>
    
    <br>
    
    <div class="row">
        <div class="col-md-12 md-margin-bottom-50">
            <?=
                $this->render('contact', [
                    'model' => $model,
                    'office' => $office   
                ]);
            ?>            
        </div>
    </div>
    
</div>
