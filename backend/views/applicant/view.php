<?php

use kartik\datecontrol\DateControl;
use kartik\detail\DetailView;
use kartik\select2\Select2;
use kartik\widgets\FileInput;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var \common\models\Applicant $model
 */

$this->title = $model->record_number.' - '.$model->title;
$this->params['breadcrumbs'][] = ['label' => 'Applicants', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$finalIcon      = ($model->final_status== \common\models\Applicant::FINAL_STATUS_NO) ? '<i class="fa fa-check"></i> Finalisasi':'<i class="fa fa-remove"></i> Batalkan';
$finalText      = ($model->final_status== \common\models\Applicant::FINAL_STATUS_NO) ? 'Final':'Batal';
$finalButton    = ($model->final_status== \common\models\Applicant::FINAL_STATUS_NO) ? 'btn btn-sm btn-success pull-right':'btn btn-sm btn-danger pull-right';

$finalCancelButton = Html::a($finalIcon,
                            Yii::$app->urlManager->createUrl(['applicant/finalize', 'id' => $model->id]),
                            [
                                'title' => Yii::t('yii', $finalText),
                                'class'=> $finalButton,
                            ]);
?>
<div class="applicant-view">
    <div class="nav-tabs-custom">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#tab_1" data-toggle="tab">Biodata</a></li>
            <li class=""><a href="#tab_2" data-toggle="tab">Almamater</a></li>
            <li class=""><a href="#tab_3" data-toggle="tab">Ayah</a></li>
            <li class=""><a href="#tab_4" data-toggle="tab">Ibu</a></li>
            <li class=""><a href="#tab_5" data-toggle="tab">Wali</a></li>
            <li class=""><a href="#tab_6" data-toggle="tab">Nilai</a></li>
            <li class=""><a href="#tab_7" data-toggle="tab">Dokumen</a></li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane active" id="tab_1">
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
                            'attribute'=>'email',
                            'value'=>(!empty($model->email)) ? $model->email:'-',
                            'type'=>DetailView::INPUT_SELECT2,
                            'options' => ['id' => 'user_id', 'prompt' => '', 'disabled'=>false],
                            'items' => $userList,
                            'widgetOptions'=>[
                                'class'=> Select2::className(),
                                'data'=>$userList,
                            ],
                            //'valueColOptions'=>['style'=>'width:30%']
                        ],
                        [
                            'attribute' => 'image',
                            'value' => ($model->getImageUrl()),
                            'format' => ['image',['width'=>'130','height'=>'150']],

                            'type'=>DetailView::INPUT_WIDGET,
                            'widgetOptions'=>[
                                'class'=> FileInput::classname(),
                            ]
                        ],
                        [
                            'group'=>true,
                            'label'=>'',
                            'rowOptions'=>['class'=>'default']
                        ],

                        [
                            'group'=>true,
                            'label'=>'Finalisasi',
                            'rowOptions'=>['class'=>'default']
                        ],

                        [
                            'columns' => [
                                [
                                    'attribute'=>'final_status',
                                    'format'=>'html',
                                    'value'=>(!empty($model->final_status)) ? $model->getOneFinalStatus($model->final_status).$finalCancelButton:'-',
                                    'type'=>DetailView::INPUT_SELECT2,
                                    'options' => ['id' => 'final_status', 'prompt' => '', 'disabled'=>false],
                                    'items' => $finalStatusList,
                                    'widgetOptions'=>[
                                        'class'=> Select2::className(),
                                        'data'=>$finalStatusList,
                                    ],
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                                [
                                    'attribute'=>'date_final',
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
                                    'attribute'=>'approval_status',
                                    'format'=>'html',
                                    'value'=>(!empty($model->approval_status)) ? $model->getOneApprovalStatus($model->approval_status):'-',
                                    'type'=>DetailView::INPUT_SELECT2,
                                    'options' => ['id' => 'approval_status', 'prompt' => '', 'disabled'=>false],
                                    'items' => $approvalStatusList,
                                    'widgetOptions'=>[
                                        'class'=> Select2::className(),
                                        'data'=>$approvalStatusList,
                                    ],
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                                [
                                    'attribute'=>'date_approval',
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
                            'group'=>true,
                            'label'=>'Biodata',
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
                                    'attribute' => 'nick_name',
                                    'type'=>DetailView::INPUT_TEXT,
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                            ],
                        ],

                        [
                            'columns' => [
                                [
                                    'attribute' => 'identity_number',
                                    'type'=>DetailView::INPUT_TEXT,
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                                [
                                    'attribute' => 'birth_certificate_number',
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
                                    'type'=>DetailView::INPUT_SELECT2,
                                    'options' => ['id' => 'religion_id', 'prompt' => '', 'disabled'=>false],
                                    'items' => $religionList,
                                    'widgetOptions'=>[
                                        'class'=> Select2::className(),
                                        'data'=>$religionList,
                                    ],
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                                [
                                    'attribute'=>'citizenship_status',
                                    'format'=>'html',
                                    'value'=>(!empty($model->citizenship_status)) ? $model->getOneCitizenshipStatus($model->citizenship_status):'-',
                                    'type'=>DetailView::INPUT_SELECT2,
                                    'options' => ['id' => 'citizenship_status', 'prompt' => '', 'disabled'=>false],
                                    'items' => $citizenshipList,
                                    'widgetOptions'=>[
                                        'class'=> Select2::className(),
                                        'data'=>$citizenshipList,
                                    ],
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                            ],
                        ],
                        [
                            'columns' => [
                                [
                                    'attribute'=>'gender_status',
                                    'format'=>'html',
                                    'value'=>(!empty($model->gender_status)) ? $model->getOneGenderStatus($model->gender_status):'-',
                                    'type'=>DetailView::INPUT_SELECT2,
                                    'options' => ['id' => 'gender_status', 'prompt' => '', 'disabled'=>false],
                                    'items' => $ganderList,
                                    'widgetOptions'=>[
                                        'class'=> Select2::className(),
                                        'data'=>$ganderList,
                                    ],
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                                [
                                    'attribute'=>'blood_type',
                                    'format'=>'html',
                                    'value'=>(!empty($model->blood_type)) ? $model->getOneBloodType($model->blood_type):'-',
                                    'type'=>DetailView::INPUT_SELECT2,
                                    'options' => ['id' => 'blood_type', 'prompt' => '', 'disabled'=>false],
                                    'items' => $bloodTypeList,
                                    'widgetOptions'=>[
                                        'class'=> Select2::className(),
                                        'data'=>$bloodTypeList,
                                    ],
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                            ],
                        ],

                        [
                            'columns' => [
                                [
                                    'attribute' => 'height',
                                    'type'=>DetailView::INPUT_TEXT,
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                                [
                                    'attribute' => 'weight',
                                    'type'=>DetailView::INPUT_TEXT,
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                            ],
                        ],

                        [
                            'group'=>true,
                            'label'=>'Alamat',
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
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                                [
                                    'attribute' => 'phone_number',
                                    'type'=>DetailView::INPUT_TEXT,
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                            ],
                        ],

                        [
                            'group'=>true,
                            'label'=>'Keluarga',
                            'rowOptions'=>['class'=>'default']
                        ],

                        [
                            'columns' => [
                                [
                                    'attribute' => 'birth_order',
                                    'type'=>DetailView::INPUT_TEXT,
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                                [
                                    'attribute'=>'child_status',
                                    'format'=>'html',
                                    'value'=>(!empty($model->child_status)) ? $model->getOneChildStatus($model->child_status):'-',
                                    'type'=>DetailView::INPUT_SELECT2,
                                    'options' => ['id' => 'child_status', 'prompt' => '', 'disabled'=>false],
                                    'items' => $childStatusList,
                                    'widgetOptions'=>[
                                        'class'=> Select2::className(),
                                        'data'=>$childStatusList,
                                    ],
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                            ],
                        ],
                        [
                            'columns' => [
                                [
                                    'attribute' => 'number_of_sibling',
                                    'type'=>DetailView::INPUT_TEXT,
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                                [
                                    'attribute' => 'number_of_step_sibling',
                                    'type'=>DetailView::INPUT_TEXT,
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                            ],
                        ],

                        [
                            'columns' => [
                                [
                                    'attribute' => 'number_of_dependent',
                                    'type'=>DetailView::INPUT_TEXT,
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                                [
                                    'attribute' => 'native_language',
                                    'type'=>DetailView::INPUT_TEXT,
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                            ],
                        ],

                        [
                            'group'=>true,
                            'label'=>'Lainnya',
                            'rowOptions'=>['class'=>'default']
                        ],
                        [
                            'attribute' => 'hobby',
                            'type'=>DetailView::INPUT_TEXTAREA,
                            //'valueColOptions'=>['style'=>'width:30%']
                        ],
                        [
                            'attribute' => 'illness',
                            'type'=>DetailView::INPUT_TEXTAREA,
                            //'valueColOptions'=>['style'=>'width:30%']
                        ],
                        [
                            'attribute' => 'disability',
                            'type'=>DetailView::INPUT_TEXTAREA,
                            //'valueColOptions'=>['style'=>'width:30%']
                        ],
                        [
                            'group'=>true,
                            'label'=>'Deskripsi',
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

                        [
                            'group'=>true,
                            'label'=>'Sistem',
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
                                    'value'=>($model->created_by!=null) ? \common\models\User::getName($model->created_by):'',
                                    'type'=>DetailView::INPUT_HIDDEN,
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                                [
                                    'attribute'=>'updated_by',
                                    'value'=>($model->updated_by!=null) ? \common\models\User::getName($model->updated_by):'',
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
            <div class="tab-pane" id="tab_2">
                <?php if(!empty($almamaterModel)){ ?>
                    <?=$this->render('view_applicant_almamater',[
                        'model'                 => $almamaterModel,
                        'educationalStageList'  => $educationalStageList,
                        'residenceList'         => $residenceList,
                        'transportationList'    => $transportationList,
                        'schoolStatusList'      => $schoolStatusList,
                        'tuitionPayerList'      => $tuitionPayerList
                    ])
                    ?>
                <?php } ?>
            </div>
            <div class="tab-pane" id="tab_3">
                <?php if(!empty($fatherModel)){ ?>
                    <?php
                    if(!empty($fatherModel)){
                        echo $this->render('view_applicant_family',[
                            'model'                 => $fatherModel,
                            'applicantList'         => $applicantList,
                            'familyTypeList'        => $familyTypeList,
                            'religionList'          => $religionList,
                            'educationalStageList'  => $educationalStageList,
                            'occupationList'        => $occupationList,
                            'incomeList'            => $incomeList,
                            'citizenshipList'       => $citizenshipList,
                        ]);
                    }
                    else{
                        echo 'Tidak ada data';
                    }
                    ?>
                <?php } ?>
            </div>
            <div class="tab-pane" id="tab_4">
                <?php if(!empty($motherModel)){ ?>
                    <?php
                    if(!empty($motherModel)){
                        echo $this->render('view_applicant_family',[
                            'model'                 => $motherModel,
                            'applicantList'         => $applicantList,
                            'familyTypeList'        => $familyTypeList,
                            'religionList'          => $religionList,
                            'educationalStageList'  => $educationalStageList,
                            'occupationList'        => $occupationList,
                            'incomeList'            => $incomeList,
                            'citizenshipList'       => $citizenshipList,
                        ]);
                    }
                    else{
                        echo 'Tidak ada data';
                    }
                    ?>
                <?php } ?>
            </div>
            <div class="tab-pane" id="tab_5">
                <?php if(!empty($guardianModel)){ ?>
                    <?php
                    if(!empty($guardianModel)){
                        echo $this->render('view_applicant_family',[
                            'model'                 => $guardianModel,
                            'applicantList'         => $applicantList,
                            'familyTypeList'        => $familyTypeList,
                            'religionList'          => $religionList,
                            'educationalStageList'  => $educationalStageList,
                            'occupationList'        => $occupationList,
                            'incomeList'            => $incomeList,
                            'citizenshipList'       => $citizenshipList,
                        ]);
                    }
                    else{
                        echo 'Tidak ada data';
                    }
                    ?>
                <?php } ?>
            </div>
            <div class="tab-pane" id="tab_6">
                <?=$this->render('view_applicant_grade',[
                    'searchModel'            => $gradeSearchModel,
                    'dataProvider'          => $gradeDataProvider,
                    'semesterList'=>$semesterList,
                    'courseList'=>$courseList,
                    'editMode'=>true

                ])
                ?>
            </div>
            <div class="tab-pane" id="tab_7">
                <?=$this->render('view_applicant_document',[
                    'searchModel' => $documentSearchModel,
                    'dataProvider' => $documentDataProvider,
                    'documentStatusList'=>$documentStatusList,
                    'editMode'=>true

                ])
                ?>
            </div>
        </div>
    </div>
    
    

</div>
