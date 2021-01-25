<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use kartik\datecontrol\DateControl;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantAcademic $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Applicant Academics', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-academic-view">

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
                        'attribute'=>'academic_year_id', 
                        'format'=>'html',
                        'value'=> (empty($model->academic_year_id)) ? '-' : Html::a($model->academicYear->title, $model->academicYear->getUrl()),
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'academic_year_id', 'prompt' => '', 'disabled'=>true],
                        'items' => $academicYearList,
                        'widgetOptions'=>[
                            'data'=>$academicYearList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                 
                ],
            ],            
            
            [
                'columns' => [
                    [
                        'attribute'=>'national_registration_number', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],  
                    [
                        'attribute'=>'school_registration_number', 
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
                        'attribute'=>'residence_id', 
                        'format'=>'html',
                        'value'=> (empty($model->residence_id)) ? '-' : Html::a($model->residence->title, $model->residence->getUrl()),
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'residence_id', 'prompt' => '', 'disabled'=>false],
                        'items' => $residenceList,
                        'widgetOptions'=>[
                            'data'=>$residenceList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],     
                    [
                        'attribute'=>'transportation_id', 
                        'format'=>'html',
                        'value'=> (empty($model->transportation_id)) ? '-' : Html::a($model->transportation->title, $model->transportation->getUrl()),
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'transportation_id', 'prompt' => '', 'disabled'=>false],
                        'items' => $transportationList,
                        'widgetOptions'=>[
                            'data'=>$transportationList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                 
                ],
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
                        'attribute'=>'distance', 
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
                        'attribute'=>'tuition_payer_status', 
                        'format'=>'html',
                        'value'=> (empty($model->tuition_payer_status)) ? '-' : $model->getOneModule($model->tuition_payer_status),
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'tuition_payer_status', 'prompt' => '', 'disabled'=>false],
                        'items' => $tuitionPayerList,
                        'widgetOptions'=>[
                            'data'=>$tuitionPayerList,
                        ],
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
