<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\Pjax;

/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var backend\models\ApplicantFamilySearch $searchModel
 */

$this->title = 'Applicant Families';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-family-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php /* echo Html::a('Create Applicant Family', ['create'], ['class' => 'btn btn-success'])*/  ?>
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
                    'attribute' => 'family_type',
                    'format'=>'html',
                    'label' => Yii::$app->params['Attribute_Type'],
                    'value' => function($model){
                        if ($model->family_type)
                        {return ($model->family_type!=null) ? $model->getOneModule($model->family_type):'-';}
                        else
                        {return NULL;}
                    },
                    'filterType' => GridView::FILTER_SELECT2,
                    'filter' => $familyTypeList,
                    'filterWidgetOptions' => [
                        'pluginOptions' => ['allowClear' => true],
                    ],
                    'filterInputOptions' => ['placeholder' => 'Status', 'id' => 'grid-outlet-search-family_type']
            ],                        
    
            'title',
            'identity_number',
//            'birth_place', 
//            'date_birth', 
//            'religion_id', 
//            'educational_stage_id', 
//            'occupation_id', 
//            'income_id', 
            'phone_number', 
//            'citizenship_id', 
//            'address_street', 
//            'address_village', 
//            'address_sub_district', 
//            'address_city', 
//            'address_province', 
//            'description:ntext', 
//            'create_time:datetime', 
//            'update_time:datetime', 
//            'create_by', 
//            'update_by', 
//            'verlock', 
            [
                'class' => 'common\widgets\ActionColumn',
                'contentOptions' => ['style' => 'white-space:nowrap;'],
                'template'=>'{update} {view}',                
                'buttons' => [
                    'update' => function ($url, $model) {
                        return Html::a('<span class="glyphicon glyphicon-pencil"></span>',
                            Yii::$app->urlManager->createUrl(['applicant-family/view', 'id' => $model->id, 'edit' => 't']),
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
        'floatHeader' => true,

        'panel' => [
            'heading' => '<h3 class="panel-title"><i class="glyphicon glyphicon-th-list"></i> '.Html::encode($this->title).' </h3>',
            'type' => 'info',
            'before' => Html::a('<i class="glyphicon glyphicon-plus"></i> Add', ['create'], ['class' => 'btn btn-success']),
            'after' => Html::a('<i class="glyphicon glyphicon-repeat"></i> Reset List', ['index'], ['class' => 'btn btn-info']),
            'showFooter' => false
        ],
    ]); Pjax::end(); ?>

</div>
