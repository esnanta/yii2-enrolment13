<?php
use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\Pjax;
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
if ($providerProductFeature->totalCount) { 
    Pjax::begin(); echo GridView::widget([
        'dataProvider' => $providerProductFeature,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],                               
            [
                'attribute'=>'feature_id', 
                'format'=>'html',
                'vAlign'=>'middle',
                'value'=>function ($model, $key, $index, $widget) { 
                    return (!empty($model->feature->title)) ? $model->feature->title: 'NA';
                },
            ],  
            [
                'attribute'=>'sequence', 
                'vAlign'=>'middle',
                'value'=>function ($model, $key, $index, $widget) { 
                    return (!empty($model->sequence)) ? $model->sequence: '';
                },
            ],                         
            [
                'attribute'=>'description', 
                'format'=>'html',
                'vAlign'=>'middle',
                'value'=>function ($model, $key, $index, $widget) { 
                    return (!empty($model->description)) ? $model->description: 'NA';
                },
            ],                          
                        
            [
                'class' => 'yii\grid\ActionColumn',
                'buttons' => [
                    'view' => function ($url, $model) {
                        return Html::a('<span class="glyphicon glyphicon-eye-open"></span>',
                            Yii::$app->urlManager->createUrl(['product-feature/view', 'id' => $model->id]),
                            ['title' => Yii::t('yii', 'View'),]
                        );
                    },                    
                    'update' => function ($url, $model) {
                        return Html::a('<span class="glyphicon glyphicon-pencil"></span>',
                            Yii::$app->urlManager->createUrl(['product-feature/view', 'id' => $model->id, 'edit' => 't']),
                            ['title' => Yii::t('yii', 'Edit'),]
                        );
                    },
                    'delete' => function ($url, $model) {
                        return Html::a('<span class="glyphicon glyphicon-trash"></span>',
                            Yii::$app->urlManager->createUrl(['product-feature/delete', 'id' => $model->id]),
                            [
                                'title' => Yii::t('yii', 'Delete'),
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this item?',
                                    'method' => 'post',
                                ],                                 
                            ]
                        );
                    }                    
                ],
            ],                        
        ],
        'responsive' => true,
        'hover' => true,
        'condensed' => true,
        'floatHeader' => true,

        'panel' => [
            'heading' => '<h3 class="panel-title"><i class="glyphicon glyphicon-th-list"></i> Product Feature </h3>',
            'type' => 'info',
            //'before' => Html::a('<i class="glyphicon glyphicon-plus"></i> Add', ['create'], ['class' => 'btn btn-success']),
            //'after' => Html::a('<i class="glyphicon glyphicon-repeat"></i> Reset List', ['index'], ['class' => 'btn btn-info']),
            'showFooter' => false
        ],
    ]); Pjax::end(); 
}

    