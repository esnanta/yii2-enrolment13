<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use kartik\datecontrol\DateControl;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $model backend\models\Pricing */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Pricing', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="pricing-view">

    <div class="row">
        <div class="col-sm-9">
            <h2><?= 'Pricing'.' '. Html::encode($this->title) ?></h2>
        </div>
        <div class="col-sm-3" style="margin-top: 15px">
            <?= Html::a('Create', ['select','module'=>'pricing'], ['class' => 'btn btn-success']) ?>
            <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Delete', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Are you sure you want to delete this item?',
                    'method' => 'post',
                ],
            ])
            ?>
        </div>
    </div>

    <?= DetailView::widget([
        'model' => $model,
        'condensed' => false,
        'hover' => true,
        'mode' => Yii::$app->request->get('edit') == 't' ? DetailView::MODE_EDIT : DetailView::MODE_VIEW,
        'panel' => [
            'heading' => $this->title,
            'type' => DetailView::TYPE_INFO,
        ],
        'attributes' => [

            [
                'columns' => [

                    [
                        'attribute'=>'title', 
                        'format'=>'html',
                        'type'=>DetailView::INPUT_TEXT,    
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                         

                    [
                        'attribute'=>'product_id', 
                        'value'=>($model->product_id!=null) ? Html::a($model->product->title, $model->product->getUrl()):'',
                        'format'=>'html',
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'product_id', 'prompt' => ''],
                        'items' => $productList,
                        'widgetOptions'=>[
                            'data'=>$productList,
                        ], 
                        'valueColOptions'=>['style'=>'width:30%']                 
                    ],                                                                           
                ],
            ],            

            [
                'columns' => [
                    [
                        'attribute' => 'quantity',
                        'format' => ['decimal'],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],      
                    [
                        'attribute'=>'measure_id', 
                        'value'=>($model->measure_id!=null) ? Html::a($model->measure->title, $model->measure->getUrl()):'',
                        'format'=>'html',
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'measure_id', 'prompt' => ''],
                        'items' => $measureList,
                        'widgetOptions'=>[
                            'data'=>$measureList,
                        ], 
                        'valueColOptions'=>['style'=>'width:30%']                 
                    ],                                                                                                                     
                ],
            ],  
            
            [
                'columns' => [
                    [
                        'attribute' => 'price',
                        'format' => ['decimal'],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],      
                    
                    [
                        'attribute' => 'sequence',
                        'format' => ['decimal'],
                    ],                                                                                                                                        
                ],
            ],             
            
            
        ],
        'deleteOptions' => [
            'url' => ['delete', 'id' => $model->id],
        ],
        'enableEditMode' => false,
    ]) ?>        
        
    <?php
        if($providerPricingDetail->totalCount){
            $gridColumnPricingDetail = [
                ['class' => 'yii\grid\SerialColumn'],
                ['attribute' => 'id', 'visible' => false],
                [
                    'attribute' => 'feature.icon',
                    'label' => 'Icon',
                    'format' => 'html'
                ],                
                [
                    'attribute' => 'feature.title',
                    'label' => 'Feature'
                ],
                'title',
                'sequence',
                'description:ntext',
                ['attribute' => 'verlock', 'visible' => false],
            ];
            echo Gridview::widget([
                'dataProvider' => $providerPricingDetail,
                'pjax' => true,
                'pjaxSettings' => ['options' => ['id' => 'kv-pjax-container-tx-pricing-detail']],
                'panel' => [
                    'type' => GridView::TYPE_PRIMARY,
                    'heading' => '<span class="glyphicon glyphicon-book"></span> ' . Html::encode('Pricing Detail'),
                ],
                'export' => false,
                'columns' => $gridColumnPricingDetail
            ]);
        }
    ?>

</div>
