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

<?php echo $this->render('_search', ['model' => $searchModel]); ?>


<?=
    ListView::widget([
        'dataProvider' => $dataProvider,
        'summary' => '',
        'options' => [
             'tag' => 'div',
             'class' => 'row news-v1', 
             'id' => '',
         ],  
        
        'itemOptions' => [
            'tag' => 'div',
            'class' => 'col-md-4 md-margin-bottom-40', 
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
        
        'itemView' => '_index_gallery',
    ]);
?>                         
