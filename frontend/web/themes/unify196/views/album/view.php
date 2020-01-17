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

    <div class="heading heading-v1 margin-bottom-40">
        <h2><?=$model->title;?></h2>
    </div>    

    <div class="page-content">
        <?=
            ListView::widget([
                'dataProvider' => $providerPhoto,
                'summary' => '',
                'options' => [
                     'tag' => 'div',
                     'class' => 'row  margin-bottom-30', 
                     'id' => '',
                 ],  

                'itemOptions' => [
                    'tag' => 'div',
                    'class' => 'col-sm-4 sm-margin-bottom-30', 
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

                'itemView' => '_view_gallery',
            ]);
        ?>              
    </div>
    
    
    
</div>
