<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\Pjax;
use yii\widgets\ListView;

/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var backend\models\AlbumSearch $searchModel
 */

$this->title = 'Albums';
$this->params['breadcrumbs'][] = $this->title;
?>


<?=
    ListView::widget([
        'dataProvider' => $dataProvider,
        'summary' => '',
        'options' => [
             'tag' => 'div',
             'class' => 'row page-row', 
             'id' => '',
         ],  
        
        'itemOptions' => [
            'tag' => 'div',
            'class' => 'col-md-6 col-12 text-center', 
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
        
        'itemView' => '_index_gallery',
    ]);
?>                         
