<?php

use kartik\detail\DetailView;
use kartik\select2\Select2;

/**
 * @var yii\web\View $this
 * @var \common\models\Applicant $model
 */
$this->title = 'Data Akademik '.$model->applicant->title;
//$this->params['breadcrumbs'][] = ['label' => 'Applicants', 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-view">

    <?= DetailView::widget([
        'model' => $model,
        'condensed' => false,
        'hover' => true,
        'mode' => Yii::$app->request->get('edit') == 't' ? DetailView::MODE_EDIT : DetailView::MODE_VIEW,
        'panel' => [
            'heading' => 'Data Akademik '.' <span class="pull pull-right">Nomor : '.$model->applicant->record_number.'</span>',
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
                'label'=>'SECTION 1: Profil Akademik',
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
                        'attribute'=>'academic_year_id', 
                        'value'=>(!empty($model->academic_year_id)) ? $model->academicYear->title:'-',
                        'type'=>DetailView::INPUT_SELECT2, 
                        'options' => ['id' => 'academic_year_id', 'prompt' => '', 'disabled'=>false],
                        'items' => $academicYearList,
                        'widgetOptions'=>[
                            'class'=> Select2::className(),
                            'data'=>$academicYearList,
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
                'group'=>true,
                'label'=>'SECTION 2: Alamat Sekolah',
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
                        //'valueColOptions'=>['style'=>'width:30%']
                    ],                             
                ],
            ], 
            [
                'group'=>true,
                'label'=>'SECTION 3: Tempat Tinggal',
                'rowOptions'=>['class'=>'default']
            ],  
            
            [
                'columns' => [
                    [
                        'attribute'=>'residence_id', 
                        'value'=>(!empty($model->residence_id)) ? $model->residence->title:'-',
                        'type'=>DetailView::INPUT_SELECT2, 
                        'options' => ['id' => 'residence_id', 'prompt' => '', 'disabled'=>false],
                        'items' => $residenceList,
                        'widgetOptions'=>[
                            'class'=> Select2::className(),
                            'data'=>$residenceList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                           
                    [
                        'attribute'=>'transportation_id', 
                        'value'=>(!empty($model->transportation_id)) ? $model->transportation->title:'-',
                        'type'=>DetailView::INPUT_SELECT2, 
                        'options' => ['id' => 'transportation_id', 'prompt' => '', 'disabled'=>false],
                        'items' => $transportationList,
                        'widgetOptions'=>[
                            'class'=> Select2::className(),
                            'data'=>$transportationList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                                       
                ],
            ],         
            [
                'columns' => [        
                    [
                        'attribute'=>'tuition_payer_status', 
                        'format'=>'html',
                        'value'=>(!empty($model->tuition_payer_status)) ? $model->getOneModule($model->tuition_payer_status):'-',
                        'type'=>DetailView::INPUT_SELECT2, 
                        'options' => ['id' => 'tuition_payer_status', 'prompt' => '', 'disabled'=>false],
                        'items' => $tuitionPayerList,
                        'widgetOptions'=>[
                            'class'=> Select2::className(),
                            'data'=>$tuitionPayerList,
                        ],
                        //'valueColOptions'=>['style'=>'width:30%']
                    ],                           
                ],
            ],  
            [
                'group'=>true,
                'label'=>'SECTION 4: Deskripsi',
                'rowOptions'=>['class'=>'default']
            ],   
            [
                'columns' => [
                    [
                        'attribute' => 'description',
                        'type'=>DetailView::INPUT_TEXTAREA, 
                        //'valueColOptions'=>['style'=>'width:30%']
                    ],                             
                ],
            ],
        ],
        'deleteOptions' => [
            'url' => ['delete', 'id' => $model->id],
        ],
        'enableEditMode' => $editMode,
    ]) ?>

</div>
