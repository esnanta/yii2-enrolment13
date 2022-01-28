<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\Pjax;

/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var backend\models\ApplicantSearch $searchModel
 */

$this->title = 'Applicants';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php /* echo Html::a('Create Applicant', ['create'], ['class' => 'btn btn-success'])*/  ?>
    </p>

    <?php Pjax::begin(); echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [           
                'attribute' => 'user_email',
                'label' => 'User',
                'format'=>'html',
                'value' => function($model){
                    if ($model->user_id)
                    {return $model->user->email;}
                    else
                    {return NULL;}
                },                
            ],             
            'record_number',
            'identity_number',
            'title',
            [
                    'attribute' => 'final_status',
                    'format'=>'html',
                    'label' => Yii::$app->params['Attribute_FinalStatus'],
                    'value' => function($model){
                        if ($model->final_status)
                        {return ($model->final_status!=null) ? $model->getOneFinalStatus($model->final_status):'';}
                        else
                        {return NULL;}
                    },
                    'filterType' => GridView::FILTER_SELECT2,
                    'filter' => $finalStatusList,
                    'filterWidgetOptions' => [
                        'pluginOptions' => ['allowClear' => true],
                    ],
                    'filterInputOptions' => ['placeholder' => '', 'id' => 'grid-outlet-search-final_status']
            ],                         
                        
            [
                    'attribute' => 'approval_status',
                    'format'=>'html',
                    'label' => Yii::$app->params['Attribute_ApprovalStatus'],
                    'value' => function($model){
                        if ($model->approval_status)
                        {return ($model->approval_status!=null) ? $model->getOneApprovalStatus($model->approval_status):'';}
                        else
                        {return NULL;}
                    },
                    'filterType' => GridView::FILTER_SELECT2,
                    'filter' => $approvalStatusList,
                    'filterWidgetOptions' => [
                        'pluginOptions' => ['allowClear' => true],
                    ],
                    'filterInputOptions' => ['placeholder' => '', 'id' => 'grid-outlet-search-approval_status']
            ],  

            [
                'label' => '',
                'vAlign'=>'middle',
                'format' => 'raw',
                //'contentOptions' => ['class' => 'text-center'],
                'value'=> function ($model)   { 
                    return Html::a('<i class="fa fa-check"></i>',
                            Yii::$app->urlManager->createUrl(['applicant/approve', 'id' => $model->id]),
                            [
                                'title' => Yii::t('yii', 'Approve'),
                                'class'=>'btn btn-sm btn-success',
                            ]);
                },                
            ], 
            [
                'label' => '',
                'vAlign'=>'middle',
                'format' => 'raw',
                //'contentOptions' => ['class' => 'text-center'],
                'value'=> function ($model)   { 
                    return Html::a('<i class="fa fa-remove"></i>',
                            Yii::$app->urlManager->createUrl(['applicant/reject', 'id' => $model->id]),
                            [
                                'title' => Yii::t('yii', 'Reject'),
                                'class'=>'btn btn-sm btn-danger',
                            ]);
                },                
            ],                         
                        
            [
                'class' => 'common\widgets\ActionColumn',
                'contentOptions' => ['style' => 'white-space:nowrap;'],
                'template'=>'{view}',                
                'buttons' => [
                    'update' => function ($url, $model) {
                        return Html::a('<span class="glyphicon glyphicon-pencil"></span>',
                            Yii::$app->urlManager->createUrl(['applicant/view', 'id' => $model->id, 'title'=>$model->title,'edit' => 't']),
                            [
                                'title' => Yii::t('yii', 'Edit'),
                                'class'=>'btn btn-sm btn-info',
                            ]
                        );
                    }
                ],
            ],
        ],
        'responsive' => true,
        'hover' => true,
        'condensed' => true,
        'floatHeader' => false,
                        
        'bordered' => true,
        'striped' => false,
        'responsiveWrap' => false,

        'panel' => [
            'heading' => '<h3 class="panel-title"><i class="glyphicon glyphicon-th-list"></i> '.Html::encode($this->title).' </h3>',
            'type' => 'info',
            //'before' => Html::a('<i class="glyphicon glyphicon-plus"></i> Add', ['create'], ['class' => 'btn btn-success']),
            'after' => Html::a('<i class="glyphicon glyphicon-repeat"></i> Reset List', ['index'], ['class' => 'btn btn-info']),
            'showFooter' => false
        ],
    ]); Pjax::end(); ?>

</div>
