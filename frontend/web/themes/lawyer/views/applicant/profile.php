<?php
use kartik\detail\DetailView;
use kartik\datecontrol\DateControl;

/**
 * @var yii\web\View $this
 * @var backend\models\Applicant $model
 */

$this->title = $model->record_number.' : Biodata '.$model->title;
//$this->params['breadcrumbs'][] = ['label' => 'Applicants', 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
$editText = ($editMode==true) ? '<strong class="hidden-print">Edit</strong>':'Finalisasi '.Yii::$app->formatter->format($model->date_final, 'datetime');
?>
<div class="applicant-view">

    <?= DetailView::widget([
        'model' => $model,
        'condensed' => false,
        'hover' => true,
        'mode' => Yii::$app->request->get('edit') == 't' ? DetailView::MODE_EDIT : DetailView::MODE_VIEW,
        'panel' => [
            'heading' => '<span style="color:white">'.$this->title.'</span>',
            'type' => DetailView::TYPE_DANGER,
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
                'label'=>'1: Biodata',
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
                        'attribute'=>'user_id', 
                        'format'=>'html',
                        'value'=> (!empty($model->user_id)) ? $model->user->email:'-',
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'user_id', 'prompt' => '', 'disabled'=>true],
                        'items' => $userList,
                        'widgetOptions'=>[
                            'data'=>$userList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],
                ],
            ],

            [
                'columns' => [
                    [
                        'attribute' => 'nick_name',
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
                        'attribute' => 'family_card_number',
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
                        'value'=> (!empty($model->religion_id)) ? $model->religion->title:'-',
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
                        'attribute'=>'gender_status', 
                        'format'=>'html',
                        'value'=> (!empty($model->gender_status)) ? $model->getOneGenderStatus($model->gender_status):'-',
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'gender_status', 'prompt' => '', 'disabled'=>false],
                        'items' => $ganderList,
                        'widgetOptions'=>[
                            'data'=>$ganderList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],
                    [
                        'attribute'=>'blood_type', 
                        'format'=>'html',
                        'value'=> (!empty($model->blood_type)) ? $model->getOneBloodType($model->blood_type):'-',
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'blood_type', 'prompt' => '', 'disabled'=>false],
                        'items' => $bloodTypeList,
                        'widgetOptions'=>[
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
                'attribute' => 'head_circle',
                'type'=>DetailView::INPUT_TEXT,
                'valueColOptions'=>['class'=>'pull-left','style'=>'width:38%']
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
                'label'=>'3: Keluarga',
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
                        'value'=> (!empty($model->child_status)) ? $model->getOneChildStatus($model->child_status):'-',
                        'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                        'options' => ['id' => 'child_status', 'prompt' => '', 'disabled'=>false],
                        'items' => $childStatusList,
                        'widgetOptions'=>[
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
                'label'=>'4: Lainnya',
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
                'label'=>'5: Tentang saya dan motivasi bersekolah di Modal Bangsa Arun',
                'rowOptions'=>['class'=>'default']
            ],

            [
                'columns' => [
                    [
                        'attribute' => 'description',
                        'label'=>'',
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
