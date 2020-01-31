<?php

use yii\helpers\Html;
use backend\models\ThemeDetail;

$contentSliders = ThemeDetail::find()
                    ->where(['token' => Yii::$app->params['Unify196_About_Slider_1']])
                    ->orWhere(['token' => Yii::$app->params['Unify196_About_Slider_2']])
                    ->orWhere(['token' => Yii::$app->params['Unify196_About_Slider_3']])
                    ->orderBy(['create_time'=>SORT_ASC])
                    ->all();  

$about          = ThemeDetail::getByToken(Yii::$app->params['Unify196_About']);

$img            = Html::img(str_replace('frontend', 'backend', $about->getImageUrl()), 
                    ['class'=>'img-responsive img-thumbnail full-width']);

$this->title = Yii::$app->name;
?>

    

<div class="breadcrumbs-v3 breadcrumbs-lg img-v3">
    <div class="container">
        <h1>SMAN MODAL BANGSA ARUN</h1>
        <p>BERKARYA MEMBANGUN NEGERI</p>
    </div>
</div>


<div class="container content-sm">
    <div class="row">
        
        <div class="col-md-6 md-margin-bottom-50">
            <div class="headline-left margin-bottom-30">
                <h2 class="headline-brd heading-md"><?=$about->title;?> <span class="color-green"><?=$about->label;?></span></h2>
            </div>
            <p><?= $about->content; ?></p>
            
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
                    'about' => $about,
                    'office' => $office   
                ]);
            ?>            
        </div>
    </div>
    
</div>
