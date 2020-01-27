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
                    'attribute' => 'gender_status',
                    'format'=>'html',
                    'label' => Yii::$app->params['Attribute_Status'],
                    'value' => function($model){
                        if ($model->gender_status)
                        {return ($model->gender_status!=null) ? $model->getOneGenderStatus($model->gender_status):'-';}
                        else
                        {return NULL;}
                    },
                    'filterType' => GridView::FILTER_SELECT2,
                    'filter' => $genderStatusList,
                    'filterWidgetOptions' => [
                        'pluginOptions' => ['allowClear' => true],
                    ],
                    'filterInputOptions' => ['placeholder' => 'Status', 'id' => 'grid-applicant-search-gender_status']
            ], 
//            'birth_place', 
//            'date_birth', 
//            'religion_id', 
//            'citizenship_id', 
//            'address_street', 
//            'address_village', 
//            'address_sub_district', 
//            'address_city', 
//            'address_province', 
//            'phone_number', 
//            'hobby:ntext', 
//            'blood_type', 
//            'height', 
//            'weight', 
//            'illness:ntext', 
//            'disablility:ntext', 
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
                            Yii::$app->urlManager->createUrl(['applicant/view/view', 'id' => $model->id, 'edit' => 't']),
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
            //'before' => Html::a('<i class="glyphicon glyphicon-plus"></i> Add', ['create'], ['class' => 'btn btn-success']),
            'after' => Html::a('<i class="glyphicon glyphicon-repeat"></i> Reset List', ['index'], ['class' => 'btn btn-info']),
            'showFooter' => false
        ],
    ]); Pjax::end(); ?>

</div>
