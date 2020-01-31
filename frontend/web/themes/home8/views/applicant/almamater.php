<?php

use kartik\detail\DetailView;
use kartik\datecontrol\DateControl;
use kartik\select2\Select2;
/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantAlmamater $model
 */

$this->title = 'Data Almamater '.$model->applicant->title;
$this->params['breadcrumbs'][] = ['label' => 'Applicant Almamaters', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-almamater-view">

    <?= DetailView::widget([
        'model' => $model,
        'condensed' => false,
        'hover' => true,
        'mode' => Yii::$app->request->get('edit') == 't' ? DetailView::MODE_EDIT : DetailView::MODE_VIEW,
        'panel' => [
            'heading' => 'Data Almamater '.' <span class="pull pull-right">Nomor : '.$model->applicant->record_number.'</span>',
            'type' => DetailView::TYPE_INFO,
        ],
        'buttons1' => '{update}',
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
                'label'=>'SECTION 1: Sekolah Asal',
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
                        'attribute'=>'educational_stage_id', 
                        'value'=>(!empty($model->educational_stage_id)) ? $model->educationalStage->title:'-',
                        'type'=>DetailView::INPUT_SELECT2, 
                        'options' => ['id' => 'educational_stage_id', 'prompt' => '', 'disabled'=>false],
                        'items' => $educationalStageList,
                        'widgetOptions'=>[
                            'class'=> Select2::className(),
                            'data'=>$educationalStageList,
                        ],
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
                        'options' => ['disabled'=>true],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                  
                    [
                        'attribute'=>'school_status', 
                        'format'=>'html',
                        'value'=>(!empty($model->school_status)) ? $model->getOneModule($model->school_status):'-',
                        'type'=>DetailView::INPUT_SELECT2, 
                        'options' => ['id' => 'school_status', 'prompt' => '', 'disabled'=>false],
                        'items' => $schoolStatusList,
                        'widgetOptions'=>[
                            'class'=> Select2::className(),
                            'data'=>$schoolStatusList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],
                ],
            ],            
            [
                'columns' => [
                    [
                        'attribute' => 'national_registration_number',
                        'type'=>DetailView::INPUT_TEXT, 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],       
                    [
                        'attribute' => 'school_registration_number',
                        'type'=>DetailView::INPUT_TEXT, 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                       
                ],
            ],             
            [
                'columns' => [
                    [
                        'attribute' => 'certificate_serial_number',
                        'type'=>DetailView::INPUT_TEXT, 
                        'valueColOptions'=>['style'=>'width:30%'],
                        'options' => ['disabled'=>false],
                    ],                   
                    [
                        'attribute' => 'examination_serial_number',
                        'type'=>DetailView::INPUT_TEXT, 
                        'valueColOptions'=>['style'=>'width:30%'],
                        'options' => ['disabled'=>false],
                    ],  
                ],
            ],
            [
                'columns' => [
                    [
                        'attribute' => 'examination_card_number',
                        'type'=>DetailView::INPUT_TEXT, 
                        'valueColOptions'=>['style'=>'width:30%'],
                        'options' => ['disabled'=>false],
                    ],                   
                    [
                        'attribute' => 'study_time_length',
                        'type'=>DetailView::INPUT_TEXT, 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],  
                ],
            ],            

            [
                'group'=>true,
                'label'=>'SECTION 2: Deskripsi',
                'rowOptions'=>['class'=>'default']
            ],   
                    [
                        'attribute' => 'phone_number',
                        'type'=>DetailView::INPUT_TEXT, 
                        //'valueColOptions'=>['style'=>'width:30%']
                    ],                     
                    [
                        'attribute' => 'description',
                        'format'=>'html',
                        'type'=>DetailView::INPUT_TEXTAREA, 
                        //'valueColOptions'=>['style'=>'width:30%']
                    ],               
 
        ],
        'deleteOptions' => [
            'url' => ['delete', 'id' => $model->id],
        ],
        'enableEditMode' => $editMode,
    ]) ?>

</div>
