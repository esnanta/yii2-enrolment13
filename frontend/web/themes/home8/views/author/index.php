<?php

use yii\widgets\ListView;

/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var \common\models\StaffSearch $searchModel
 */

$this->title = 'Staff';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="heading heading-v4 margin-bottom-40">
    <h2>Meet Authors</h2>
</div>

<div class="team-v1">
    <?=
        ListView::widget([
            'dataProvider' => $dataProvider,
            'summary' => '',
            'options' => [
                 'tag' => 'ul',
                 'class' => 'list-unstyled row', //Masonry Box
                 'id' => '',//list-wrapper
             ],        
            'itemOptions' => [
                'tag' => 'li',
                'class' => 'col-sm-3 col-xs-12 md-margin-bottom-60', //Blog Grid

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

            'itemView' => '_index_feature',
        ]);
    ?>  
</div>