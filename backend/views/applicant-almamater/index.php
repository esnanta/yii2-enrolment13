<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\Pjax;

/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var backend\models\ApplicantAlmamaterSearch $searchModel
 */

$this->title = 'Applicant Almamaters';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-almamater-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php /* echo Html::a('Create Applicant Almamater', ['create'], ['class' => 'btn btn-success'])*/  ?>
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
            'title',
            'national_registration_number',
            [
                'attribute'=>'educational_stage_id', 
                'vAlign'=>'middle',
                'width'=>'180px',
                'value'=>function ($model, $key, $index, $widget) { 
                    return (!empty($model->educational_stage_id)) ? $model->educationalStage->title:'';
                },
                'filterType'=>GridView::FILTER_SELECT2,
                'filter'=>$educationalStageList, 
                'filterWidgetOptions'=>[
                    'pluginOptions'=>['allowClear'=>true],
                ],
                'filterInputOptions'=>['placeholder'=>''],
                'format'=>'raw'
            ],  
            [
                    'attribute' => 'school_status',
                    'format'=>'html',
                    'label' => Yii::$app->params['Attribute_Status'],
                    'value' => function($model){
                        if ($model->school_status)
                        {return ($model->school_status!=null) ? $model->getOneSchoolStatus($model->school_status):'-';}
                        else
                        {return NULL;}
                    },
                    'filterType' => GridView::FILTER_SELECT2,
                    'filter' => $schoolStatusList,
                    'filterWidgetOptions' => [
                        'pluginOptions' => ['allowClear' => true],
                    ],
                    'filterInputOptions' => ['placeholder' => 'Status', 'id' => 'grid-outlet-search-document_status']
            ],                        
//            'educational_stage_id', 
//            'school_status', 
//            'date_graduation', 
//            'study_time_length:datetime', 
//            'certificate_serial_number', 
//            'examination_serial_number', 
//            'examination_card_number', 
//            'description:ntext', 
//            'created_at:datetime', 
//            'updated_at:datetime', 
//            'created_by', 
//            'updated_by', 
//            'verlock', 

            [
                'class' => 'common\widgets\ActionColumn',
                'contentOptions' => ['style' => 'white-space:nowrap;'],
                'template'=>'{update} {view}',                
                'buttons' => [
                    'update' => function ($url, $model) {
                        return Html::a('<span class="glyphicon glyphicon-pencil"></span>',
                            Yii::$app->urlManager->createUrl(['applicant-almamater/view', 'id' => $model->id, 'edit' => 't']),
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
