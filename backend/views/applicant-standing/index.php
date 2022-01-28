<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\Pjax;

/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var backend\models\ApplicantStandingSearch $searchModel
 */

$this->title = 'Applicant Standings';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-standing-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php /* echo Html::a('Create Applicant Standing', ['create'], ['class' => 'btn btn-success'])*/  ?>
    </p>

    <?php Pjax::begin(); echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'applicant_record_number',
                'label' => Yii::$app->params['Attribute_RecordNumber'],
                'format'=>'html',
                'value' => function($model){
                    if ($model->applicant_id)
                    {return Html::a($model->applicant->record_number, $model->applicant->getUrl());}
                    else
                    {return NULL;}
                },                
            ],              
            [
                'attribute' => 'applicant_title',
                'label' => Yii::$app->params['Attribute_Applicant'],
                'format'=>'html',
                'value' => function($model){
                    if ($model->applicant_id)
                    {return $model->applicant->title;}
                    else
                    {return NULL;}
                },                
            ], 
                        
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
                    'filterInputOptions' => ['placeholder' => 'Dokumen', 'id' => 'grid-outlet-search-final_status']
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
                    'filterInputOptions' => ['placeholder' => 'Dokumen', 'id' => 'grid-outlet-search-approval_status']
            ],    
                            
            [
                'class' => 'common\widgets\ActionColumn',
                'contentOptions' => ['style' => 'white-space:nowrap;'],
                'template'=>'{update} {view}',                
                'buttons' => [
                    'update' => function ($url, $model) {
                        return Html::a('<span class="glyphicon glyphicon-pencil"></span>',
                            Yii::$app->urlManager->createUrl(['applicant-standing/view', 'id' => $model->id, 'edit' => 't']),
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
            'before' => Html::a('<i class="glyphicon glyphicon-plus"></i> Add', ['create'], ['class' => 'btn btn-success']),
            'after' => Html::a('<i class="glyphicon glyphicon-repeat"></i> Reset List', ['index'], ['class' => 'btn btn-info']),
            'showFooter' => false
        ],
    ]); Pjax::end(); ?>

</div>
