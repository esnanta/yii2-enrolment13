<?php

use yii\helpers\Html;
use kartik\detail\DetailView;

/**
 * @var yii\web\View $this
 * @var backend\models\PageType $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Page Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$create = Html::a('<i class="glyphicon glyphicon-plus"></i>', ['create'], ['class' => 'pull-right detail-button','style'=>'padding:0 5px']);
?>
<div class="page-type-view">

    <?= DetailView::widget([
        'model' => $model,
        'condensed' => false,
        'hover' => true,
        'mode' => Yii::$app->request->get('edit') == 't' ? DetailView::MODE_EDIT : DetailView::MODE_VIEW,
        'panel' => [
            'heading' => $this->title.$create,
            'type' => DetailView::TYPE_INFO,
        ],
        'attributes' => [
            'title',
            'sequence',
            [
                'attribute'=>'description', 
                'type'=>DetailView::INPUT_TEXTAREA,                    
            ],  
            [
                'attribute'=>'create_time', 
                'format'=>'date',
                'type'=>DetailView::INPUT_HIDDEN,                    
            ],  
            [
                'attribute'=>'update_time', 
                'format'=>'date',
                'type'=>DetailView::INPUT_HIDDEN,                    
            ],              
            [
                'attribute'=>'create_by',
                'type'=>DetailView::INPUT_HIDDEN,
            ],
            [
                'attribute'=>'update_by',
                'type'=>DetailView::INPUT_HIDDEN,
            ],           
        ],
        'deleteOptions' => [
            'url' => ['delete', 'id' => $model->id],
        ],
        'enableEditMode' => Yii::$app->user->can('update-page-type'),
    ]) ?>

</div>
