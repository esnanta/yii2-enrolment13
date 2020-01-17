<?php

use yii\widgets\ListView;

/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var backend\models\ArchiveSearch $searchModel
 */

$this->title = 'Archives';
?>

<?= $this->render('_search', ['model' => $searchModel]); ?>

<?=
    ListView::widget([
        'dataProvider' => $dataProvider,
        'summary' => '',
        'options' => [
             'tag' => 'div',
             'class' => 'card page-row', //Masonry Box
             'id' => '',//list-wrapper
         ],        
//        'itemOptions' => [
//            'tag' => 'div',
//            'class' => 'card page-row', //
//            'id' => '',//list-wrapper
//        ],    
        
        'pager' => [
//            'firstPageLabel' => '<<',
//            'lastPageLabel' => '>>',
//            'prevPageLabel' => '<span class="glyphicon glyphicon-chevron-left"></span>',
//            'nextPageLabel' => '<span class="glyphicon glyphicon-chevron-right"></span>',
            'maxButtonCount' => 3,
            // Customzing options for pager container tag
            'options' => [
                'tag' => 'nav',
                'class' => 'pagination-container text-center pagination',
                //'id' => 'pager-container',
            ],
            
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
        
        'itemView' => '_index_item',
    ]);
?>         


