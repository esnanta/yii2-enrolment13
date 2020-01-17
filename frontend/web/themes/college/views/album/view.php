<?php
use yii\helpers\Html;
use yii\widgets\ListView;
/**
 * @var yii\web\View $this
 * @var backend\models\Album $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Albums', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="gallery-album-page">

    <header class="page-heading clearfix">
        <h1 class="heading-title pull-left"><?=$model->title;?></h1>
    </header>    

    <div class="page-content">
        <?=
            ListView::widget([
                'dataProvider' => $providerPhoto,
                'summary' => '',
                'options' => [
                     'tag' => 'div',
                     'class' => 'gallery-album row page-row', 
                     'id' => 'gallery-album',
                 ],  

                'itemOptions' => [
                    'tag' => 'div',
                    'class' => 'item col-md-3 col-6', 
                ],      

                'pager' => [
        //            'firstPageLabel' => '<<',
        //            'lastPageLabel' => '>>',
        //            'prevPageLabel' => '<span class="glyphicon glyphicon-chevron-left"></span>',
        //            'nextPageLabel' => '<span class="glyphicon glyphicon-chevron-right"></span>',
                    'maxButtonCount' => 3,
                    // Customzing options for pager container tag
        //            'options' => [
        //                'tag' => 'div',
        //                'class' => 'row page-row',
        //                //'id' => 'pager-container',
        //            ],

                    // Customzing CSS class for pager link
                    'linkOptions' => ['class' => 'page-link'],
                    'activePageCssClass' => 'page-item active',
                    'disabledPageCssClass' => 'page-link page-item disabled',

                    // Customzing CSS class for navigating link
                    'prevPageCssClass' => 'page-item',
                    'nextPageCssClass' => 'page-item',
                    'firstPageCssClass' => 'page-item',
                    'lastPageCssClass' => 'page-item',
                ],

                'itemView' => '_view_gallery',
            ]);
        ?>              
    </div>
    
    
    
</div>

<!-- The Gallery as lightbox dialog, should be a child element of the document body -->
<div id="blueimp-gallery" class="blueimp-gallery blueimp-gallery-controls">
    <div class="slides"></div>
    <h3 class="title"></h3>
    <a class="prev">‹</a>
    <a class="next">›</a>
    <a class="close">×</a>
    <a class="play-pause"></a>
    <ol class="indicator"></ol>
</div>










