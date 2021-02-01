<?php
use yii\widgets\ListView;
$this->title = 'Blogs';
?>

<?php //echo $this->render('_search', ['model' => $searchModel]); ?>


<?=
    ListView::widget([
        'dataProvider' => $dataProvider,
        'summary' => '',
        'options' => [
             'tag' => 'div',
             'class' => 'masonry-grid row g-mb-70', //Masonry Box
             'id' => '',//list-wrapper
         ],        
        'itemOptions' => [
            'tag' => 'div',
            'class' => 'masonry-grid-item col-sm-6 g-mb-30', //Blog Grid
        ],      
        
        'pager' => [
            'firstPageLabel' => 'first',
            'lastPageLabel' => 'last',
            'prevPageLabel' => '<span class="glyphicon glyphicon-chevron-left"></span>',
            'nextPageLabel' => '<span class="glyphicon glyphicon-chevron-right"></span>',
            'maxButtonCount' => 3,
            // Customzing options for pager container tag
            'options' => [
                //'tag' => 'div',
                'class' => 'pager pager-v4 margin-bottom-50',
                //'id' => 'pager-container',
            ],
            
            // Customzing CSS class for pager link
            'linkOptions' => ['class' => 'rounded-3x'],
            'activePageCssClass' => 'active',
            'disabledPageCssClass' => 'disabled',
            
            // Customzing CSS class for navigating link
            'prevPageCssClass' => 'previous',
            'nextPageCssClass' => 'next',
            'firstPageCssClass' => 'first',
            'lastPageCssClass' => 'last',
        ],
        
        'itemView' => '_index_grid',
    ]);
?>                         
