<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use kartik\datecontrol\DateControl;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantAlmamater $model
 */

$this->title = 'Data Almamater ['.$model->applicant->record_number.'] '.$model->applicant->title;
$this->params['breadcrumbs'][] = ['label' => 'Applicant Almamaters', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$backToBio = Html::a('Kembali ke biodata <i class="glyphicon glyphicon-user"></i>', ['/applicant/view','id'=>$model->applicant_id,'title'=>$model->applicant->title], ['class' => 'pull-right detail-button','style'=>'padding:0 5px']);
?>
<div class="applicant-almamater-view">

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
                'group'=>true,
                'label'=>'Almamater',
                'rowOptions'=>['class'=>'default']
            ],              
                   
            [
                'columns' => [
                    [
                        'attribute'=>'title', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                     
                    [
                        'attribute'=>'national_school_principal_number', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                                   
                ],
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
                        'attribute'=>'school_status', 
                        'format'=>'html',
                        'value'=> (empty($model->school_status)) ? '-' : $model->getOneSchoolStatus($model->school_status),
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'school_status', 'prompt' => '', 'disabled'=>false],
                        'items' => $schoolStatusList,
                        'widgetOptions'=>[
                            'data'=>$schoolStatusList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                 
                ],
            ],                           

            [
                'group'=>true,
                'label'=>'Siswa',
                'rowOptions'=>['class'=>'default']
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
                'columns' => [
                    [
                        'attribute'=>'date_graduation', 
                        'format'=>'date',
                        'type'=>DetailView::INPUT_WIDGET,             
                        'widgetOptions'=>[
                            'class'=>DateControl::classname(),
                            'type'=>DateControl::FORMAT_DATE,  
                        ],            
                    ], 
                    [
                        'attribute'=>'study_time_length', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                 
                ],
            ],              
            [
                'columns' => [  
                    [
                        'attribute'=>'tuition_payer', 
                        'format'=>'html',
                        'value'=> (empty($model->tuition_payer)) ? '-' : $model->getOneTuitionPayer($model->tuition_payer),
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'tuition_payer', 'prompt' => '', 'disabled'=>false],
                        'items' => $tuitionPayerList,
                        'widgetOptions'=>[
                            'data'=>$tuitionPayerList,
                        ],
                        'valueColOptions'=>['class'=>'pull-left','style'=>'width:38%']
                    ],                                                  
                ],
            ],
            
            [
                'group'=>true,
                'label'=>'Kelulusan',
                'rowOptions'=>['class'=>'default']
            ], 
            
            [
                'columns' => [
                    [
                        'attribute'=>'certificate_serial_number', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],  
                    [
                        'attribute'=>'examination_serial_number', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                 
                ],
            ],     
            
            [
                'columns' => [
                    [
                        'attribute'=>'examination_card_number', 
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
                'label'=>'Alamat Sekolah',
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
                        'attribute'=>'phone_number', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                 
                ],
            ],
            
            [
                'group'=>true,
                'label'=>'Rumah Ke Sekolah',
                'rowOptions'=>['class'=>'default']
            ],             
            
            
            [
                'columns' => [  
                    [
                        'attribute'=>'residence_id', 
                        'format'=>'html',
                        'value'=>(empty($model->residence_id)) ? '-' : Html::a($model->residence->title, $model->residence->getUrl()),
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'residence_id', 'prompt' => '', 'disabled'=>false],
                        'items' => $residenceList,
                        'widgetOptions'=>[
                            'data'=>$residenceList,
                        ],
                    ],                     
                    [
                        'attribute'=>'transportation_id', 
                        'format'=>'html',
                        'value'=>(empty($model->transportation_id)) ? '-' : Html::a($model->transportation->title, $model->transportation->getUrl()),
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'transportation_id', 'prompt' => '', 'disabled'=>false],
                        'items' => $transportationList,
                        'widgetOptions'=>[
                            'data'=>$transportationList,
                        ],
                    ],                                               
                ],
            ],             
            
            [
                'columns' => [  
                    [
                        'attribute'=>'distance', 
                        'valueColOptions'=>['class'=>'pull-left','style'=>'width:38%']
                    ],                                                  
                ],
            ],             

            [
                'group'=>true,
                'label'=>'System',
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
