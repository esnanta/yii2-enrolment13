<?php

use kartik\detail\DetailView;
use kartik\datecontrol\DateControl;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantFamily $model
 */
$this->title = $model->applicant->record_number.' : '.strip_tags($model->getOneModule($model->family_type)).' '.$model->applicant->title;
//$this->params['breadcrumbs'][] = ['label' => 'Applicant Families', 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
$editText = ($editMode==true) ? '<strong class="hidden-print">Edit</strong>':'Finalisasi '.Yii::$app->formatter->format($model->applicant->date_final, 'datetime');
?>
<div class="applicant-family-view">
    <?= DetailView::widget([
        'model' => $model,
        'condensed' => false,
        'hover' => true,
        'mode' => Yii::$app->request->get('edit') == 't' ? DetailView::MODE_EDIT : DetailView::MODE_VIEW,
        'panel' => [
            'heading'   => '<span style="color:white">'.$this->title.'</span>',
            'type'      => DetailView::TYPE_DANGER,
        ],
        'buttons1' => $editText.'{update}',
        'attributes' => [
            
            
            [
                'group'=>true,
                'label' => '<i class="fa fa-info-circle"></i> Mohon diisi sesuai dengan dokumen yang sah/berlaku.<br>'
                . '<i class="fa fa-info-circle"></i> Mohon diperhatikan penggunaan huruf besar dan kecil sesuai Ejaan Bahasa Indonesia.',
                'rowOptions'=>['class'=>'default']
            ],       
            
            [
                'group'=>true,
                'label'=>'',
                'rowOptions'=>['class'=>'default']
            ],               
            [
                'group'=>true,
                'label'=>'1: Biodata '.$model->getOneModule($model->family_type),
                'rowOptions'=>['class'=>'default']
            ],            
            [
                'columns' => [ 
                    [
                        'attribute' => 'title',
                        'type'=>DetailView::INPUT_TEXT, 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                           
                    [
                        'attribute' => 'identity_number',
                        'type'=>DetailView::INPUT_TEXT, 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                     
                ],
            ],            
            

            [
                'columns' => [
                    [
                        'attribute' => 'birth_place',
                        'type'=>DetailView::INPUT_TEXT, 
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
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                                             
                ],
            ], 
            
            [
                'columns' => [
                    [
                        'attribute'=>'religion_id', 
                        'format'=>'html',
                        'value'=>(!empty($model->religion_id)) ? $model->religion->title:'-',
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
                        'value'=>(!empty($model->citizenship_status)) ? $model->getOneCitizenshipStatus($model->citizenship_status):'-',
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
                'columns' => [
                    [
                        'attribute'=>'educational_stage_id', 
                        'format'=>'html',
                        'value'=>(!empty($model->educational_stage_id)) ? $model->educationalStage->title:'-',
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
                        'value'=>(!empty($model->occupation_id)) ? $model->occupation->title:'-',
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
                        'value'=>(!empty($model->income_id)) ? $model->income->title:'-',
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'income_id', 'prompt' => '', 'disabled'=>false],
                        'items' => $incomeList,
                        'widgetOptions'=>[
                            'data'=>$incomeList,
                        ],
                        'valueColOptions'=>['class'=>'pull-left','style'=>'width:38%']
                    ],                     
                ],
            ],          
            [
                'group'=>true,
                'label'=>'2: Alamat',
                'rowOptions'=>['class'=>'default']
            ],            
            [
                'columns' => [
                    [
                        'attribute' => 'address_street',
                        'type'=>DetailView::INPUT_TEXT, 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],  
                    [
                        'attribute' => 'address_village',
                        'type'=>DetailView::INPUT_TEXT, 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                      
                ],
            ],             
            [
                'columns' => [
                    [
                        'attribute' => 'address_sub_district',
                        'type'=>DetailView::INPUT_TEXT, 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],  
                    [
                        'attribute' => 'address_city',
                        'type'=>DetailView::INPUT_TEXT, 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                      
                ],
            ], 
            [
                'columns' => [
                    [
                        'attribute' => 'address_province',
                        'type'=>DetailView::INPUT_TEXT, 
                        'valueColOptions'=>['class'=>'pull-left','style'=>'width:38%']
                    ],                       
                ],
            ],            
            [
                'group'=>true,
                'label'=>'3: Deskripsi',
                'rowOptions'=>['class'=>'default']
            ],   
                    [
                        'attribute' => 'phone_number',
                        'type'=>DetailView::INPUT_TEXT, 
                        //'valueColOptions'=>['style'=>'width:30%']
                    ],                     
//                    [
//                        'attribute' => 'description',
//                        'type'=>DetailView::INPUT_TEXTAREA, 
//                        //'valueColOptions'=>['style'=>'width:30%']
//                    ],  
        ],
        'deleteOptions' => [
            'url' => ['delete', 'id' => $model->id],
        ],
        'enableEditMode' => $editMode,
    ]) ?>

</div>
