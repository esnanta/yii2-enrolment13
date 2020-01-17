<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var backend\models\ProductSearch $searchModel
 */

$this->title = 'Products';
$this->params['breadcrumbs'][] = $this->title;
?>


<!--=== Cube-Portfdlio ===-->
<div class="cube-portfolio container margin-bottom-60">
    <div class="content-xs">
        <div id="filters-container" class="cbp-l-filters-text content-xs">
            <div data-filter="*" class="cbp-filter-item-active cbp-filter-item"> All </div> |
            
            <?php
                foreach ($productTypes as $productTypeModel) {
            ?>
                    <div data-filter=<?=".".$productTypeModel->title ?> class="cbp-filter-item"> 
                        <?=$productTypeModel->title ?> 
                    </div> |
            <?php
                }
            ?>            
        </div><!--/end Filters Container-->
    </div>

    <div id="grid-container" class="cbp-l-grid-agency">
        
        <?php 
            foreach ($products as $productModel) {
        ?>                
                <div class="cbp-item <?=$productModel->productType->title?>">
                    <div class="cbp-caption margin-bottom-20">
                        <div class="cbp-caption-defaultWrap">
                            <?=Html::img($productModel->cover, ['class' => 'img-responsive', 'style' => 'width:336px;height:231px']);?>
                        </div>
                        <div class="cbp-caption-activeWrap">
                            <div class="cbp-l-caption-alignCenter">
                                <div class="cbp-l-caption-body">
                                    <ul class="link-captions no-bottom-space">
                                        <li><?= Html::a('<i class="rounded-x fa fa-link"></i>', Yii::$app->getUrlManager()->createUrl(['portfolio/view', 'id' => $productModel->id, 'title' => $productModel->title])); ?></li>
                                        <li><?= Html::a('<i class="rounded-x fa fa-search"></i>', $productModel->getCoverUrl(),['class'=>'cbp-lightbox','data-title'=>$productModel->title]); ?></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="cbp-title-dark">
                        <div class="cbp-l-grid-agency-title"><?=$productModel->title;?></div>
                        <div class="cbp-l-grid-agency-desc"><?=$productModel->description;?></div>
                    </div>
                </div>
        <?php
            }
        ?>

    </div><!--/end Grid Container-->
</div>
<!--=== End Cube-Portfdlio ===-->

