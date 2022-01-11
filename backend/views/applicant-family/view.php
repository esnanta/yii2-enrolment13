<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use kartik\datecontrol\DateControl;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantFamily $model
 */

$this->title = strip_tags($model->getOneModule($model->family_type)).' - '.$model->applicant->title;
$this->params['breadcrumbs'][] = ['label' => 'Applicant Families', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$backToBio = Html::a('Kembali ke biodata <i class="glyphicon glyphicon-user"></i>', ['/applicant/view','id'=>$model->applicant_id,'title'=>$model->applicant->title], ['class' => 'pull-right detail-button','style'=>'padding:0 5px']);
?>
<div class="applicant-family-view">

    <?= DetailView::widget([
        'model' => $model,
        'condensed' => false,
        'hover' => true,
        'buttons1' => '{update}',
        'mode' => Yii::$app->request->get('edit') == 't' ? DetailView::MODE_EDIT : DetailView::MODE_VIEW,
        'panel' => [
            'heading' => $this->title.$backToBio,
            'type' => DetailView::TYPE_INFO,
        ],
        'attributes' => [

            [
                'columns' => [
                    [
                        'attribute'=>'applicant_id', 
                        'format'=>'html',
                        'value'=>Html::a('['.$model->applicant->record_number.'] '.$model->applicant->title, $model->applicant->getUrl()),
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'applicant_id', 'prompt' => '', 'disabled'=>true],
                        'items' => $applicantList,
                        'widgetOptions'=>[
                            'data'=>$applicantList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],
                    [
                        'attribute'=>'family_type', 
                        'format'=>'html',
                        'value'=> (empty($model->family_type)) ? '-' : $model->getOneModule($model->family_type),
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'family_type', 'prompt' => '', 'disabled'=>true],
                        'items' => $familyTypeList,
                        'widgetOptions'=>[
                            'data'=>$familyTypeList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                 
                ],
            ],

            [
                'columns' => [
                    [
                        'attribute'=>'title', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],  
                    [
                        'attribute'=>'identity_number', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                 
                ],
            ],              
            
            [
                'columns' => [
                    [
                        'attribute'=>'birth_place', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                       
                    [
                        'attribute'=>'date_birth', 
                        'format'=>'date',
                        'type'=>DetailView::INPUT_WIDGET,             
                        'widgetOptions'=>[
                            'class'=>DateControl::classname(),
                            'type'=>DateControl::FORMAT_DATE,  
                        ],            
                    ],                               
                ],
            ],              
            
            [
                'columns' => [
                    [
                        'attribute'=>'religion_id', 
                        'format'=>'html',
                        'value'=>(empty($model->religion_id)) ? '-' : Html::a($model->religion->title, $model->religion->getUrl()),
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'religion_id', 'prompt' => '', 'disabled'=>false],
                        'items' => $religionList,
                        'widgetOptions'=>[
                            'data'=>$religionList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],
                    [
                        'attribute'=>'citizenship_status', 
                        'format'=>'html',
                        'value'=> (empty($model->citizenship_status)) ? '-' : $model->getOneCitizenshipStatus($model->citizenship_status),
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'citizenship_status', 'prompt' => '', 'disabled'=>false],
                        'items' => $citizenshipList,
                        'widgetOptions'=>[
                            'data'=>$citizenshipList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                 
                ],
            ],            
            [
                'group'=>true,
                'rowOptions'=>['class'=>'default']
            ],   

            
            [
                'columns' => [
                    [
                        'attribute'=>'educational_stage_id', 
                        'format'=>'html',
                        'value'=>(empty($model->educational_stage_id)) ? '-' : Html::a($model->educationalStage->title, $model->educationalStage->getUrl()),
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'educational_stage_id', 'prompt' => '', 'disabled'=>false],
                        'items' => $educationalStageList,
                        'widgetOptions'=>[
                            'data'=>$educationalStageList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],
                    [
                        'attribute'=>'occupation_id', 
                        'format'=>'html',
                        'value'=> (empty($model->occupation_id)) ? '-' : Html::a($model->occupation->title, $model->occupation->getUrl()),
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'occupation_id', 'prompt' => '', 'disabled'=>false],
                        'items' => $occupationList,
                        'widgetOptions'=>[
                            'data'=>$occupationList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                 
                ],
            ],            

            [
                'columns' => [
                    [
                        'attribute'=>'income_id', 
                        'format'=>'html',
                        'value'=> (empty($model->income_id)) ? '-' : Html::a($model->income->title, $model->income->getUrl()),
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'income_id', 'prompt' => '', 'disabled'=>false],
                        'items' => $incomeList,
                        'widgetOptions'=>[
                            'data'=>$incomeList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],         
                    [
                        'attribute'=>'phone_number', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                 
                ],
            ],             
            
            [
                'group'=>true,
                'rowOptions'=>['class'=>'default']
            ],  
            [
                'columns' => [
                    [
                        'attribute'=>'address_street', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],  
                    [
                        'attribute'=>'address_village', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                 
                ],
            ],
            [
                'columns' => [
                    [
                        'attribute'=>'address_sub_district', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],  
                    [
                        'attribute'=>'address_city', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                 
                ],
            ],            
            [
                'columns' => [
                    [
                        'attribute'=>'address_province', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],  
                    [
                        'attribute'=>'description', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                 
                ],
            ], 
            
            [
                'group'=>true,
                'rowOptions'=>['class'=>'default']
            ],                        
            [
                'columns' => [
                    [
                        'attribute'=>'created_at', 
                        'format'=>'date',
                        'type'=>DetailView::INPUT_HIDDEN,      
                        'valueColOptions'=>['style'=>'width:30%']
                    ],  
                    [
                        'attribute'=>'updated_at', 
                        'format'=>'date',
                        'type'=>DetailView::INPUT_HIDDEN, 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                
                ],
            ],
            [
                'columns' => [
                    [
                        'attribute'=>'created_by',
                        'value'=>($model->created_by!=null) ? \backend\models\User::getName($model->created_by):'',
                        'type'=>DetailView::INPUT_HIDDEN,
                        'valueColOptions'=>['style'=>'width:30%']
                    ],
                    [
                        'attribute'=>'updated_by',
                        'value'=>($model->updated_by!=null) ? \backend\models\User::getName($model->updated_by):'',
                        'type'=>DetailView::INPUT_HIDDEN,
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                
                ],
            ],
            
            [
                'group'=>true,
                'rowOptions'=>['class'=>'default']
            ],              

            [
                'columns' => [
                    [
                        'attribute'=>'created_at', 
                        'format'=>'date',
                        'type'=>DetailView::INPUT_HIDDEN,      
                        'valueColOptions'=>['style'=>'width:30%']
                    ],  
                    [
                        'attribute'=>'updated_at', 
                        'format'=>'date',
                        'type'=>DetailView::INPUT_HIDDEN, 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                
                ],
            ],
            [
                'columns' => [
                    [
                        'attribute'=>'created_by',
                        'value'=>($model->created_by!=null) ? \backend\models\User::getName($model->created_by):'',
                        'type'=>DetailView::INPUT_HIDDEN,
                        'valueColOptions'=>['style'=>'width:30%']
                    ],
                    [
                        'attribute'=>'updated_by',
                        'value'=>($model->updated_by!=null) ? \backend\models\User::getName($model->updated_by):'',
                        'type'=>DetailView::INPUT_HIDDEN,
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                
                ],
            ],             
            
            
        ],
        'deleteOptions' => [
            'url' => ['delete', 'id' => $model->id],
        ],
        'enableEditMode' => true,
    ]) ?>

</div>
