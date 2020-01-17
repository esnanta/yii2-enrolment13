<?php
    use yii\widgets\ListView;
?>


<?php
$this->title = 'Blogs';
?>

<?= $this->render('_search', ['model' => $searchModel]); ?>

<?=
    ListView::widget([
        'dataProvider' => $dataProvider,
        'summary' => '',
//        'options' => [
//             'tag' => 'article',
//             'class' => 'news-item page-row has-divider clearfix row', 
//             'id' => '',
//         ],        
//        'itemOptions' => [
//            'tag' => 'article',
//            'class' => 'news-item', 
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
        
        'itemView' => '_index_article',
    ]);
?>                         
