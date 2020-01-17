<?php

use yii\widgets\ListView;

/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var backend\models\ArchiveSearch $searchModel
 */

$this->title = 'Archives';
$this->params['breadcrumbs'][] = $this->title;
?>

<?php echo $this->render('_search', ['model' => $searchModel]); ?>

<?=
    ListView::widget([
        'dataProvider' => $dataProvider,
        'summary' => '',
//        'options' => [
//             //'tag' => 'div',
//             'class' => 'call-action-v1 call-action-v1-boxed shadow-effect-5 margin-bottom-40', //Masonry Box
//             'id' => '',//list-wrapper
//         ],        
        'itemOptions' => [
            //'tag' => 'li',
            'class' => 'call-action-v1 call-action-v1-boxed shadow-effect-5 margin-bottom-40', //Blog Grid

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
        
        'itemView' => '_index_call_action',
    ]);
?> 
