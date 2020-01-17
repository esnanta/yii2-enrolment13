<?php
use yii\helpers\Html;
use kartik\detail\DetailView;
use kartik\widgets\FileInput;
use kartik\widgets\Select2;

/**
 * @var yii\web\View $this
 * @var backend\models\Staff $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Staff', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$create = Html::a('<i class="glyphicon glyphicon-plus"></i>', ['create'], ['class' => 'pull-right detail-button','style'=>'padding:0 5px']);
?>
<div class="staff-view">

    <?= DetailView::widget([
        'model' => $model,
        'condensed' => false,
        'hover' => true,
        'mode' => Yii::$app->request->get('edit') == 't' ? DetailView::MODE_EDIT : DetailView::MODE_VIEW,
        'panel' => [
            'heading' => $this->title.$create,
            'type' => DetailView::TYPE_INFO,
        ],
        'attributes' => [

  
            
            
            [
                'attribute' => 'image',
                'value' => ($model->getImageUrl()),
                'format' => ['image',['width'=>'100','height'=>'100']],

                'type'=>DetailView::INPUT_WIDGET, 
                'widgetOptions'=>[
                    'class'=> FileInput::classname(),
                ]           
            ],    
            
            
            [
                'columns' => [
                    [
                        'attribute'=>'title', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                              
                    [
                        'attribute'=>'initial', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],    
                ],
            ],     
            
            [
                'columns' => [
                    [
                        'attribute'=>'employment_id', 
                        'value'=>($model->employment_id!=null) ? $model->employment->title:'',
                        'type'=>DetailView::INPUT_SELECT2, 
                        'options' => ['id' => 'employment_id', 'prompt' => '', 'disabled'=>false],
                        'items' => $employmentList,
                        'widgetOptions'=>[
                            'class'=> Select2::className(),
                            'data'=>$employmentList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],             

                    [
                        'attribute'=>'gender_status', 
                        'value'=>($model->gender_status!=null) ? $model->genderStatus->getLabel():'',
                        'format'=>'html',
                        'type'=>DetailView::INPUT_SELECT2, 
                        'options' => ['id' => 'gender_status', 'prompt' => '', 'disabled'=>false],
                        'items' => $genderList,
                        'widgetOptions'=>[
                            'class'=> Select2::className(),
                            'data'=>$genderList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],      
                ],
            ],              
            
            
            [
                'columns' => [
                    [
                        'attribute'=>'email', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],   
                    [
                        'attribute'=>'google_plus', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                        
                ],
            ],  
            [
                'columns' => [
                    [
                        'attribute'=>'instagram', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],   
                    [
                        'attribute'=>'facebook', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                        
                ],
            ],            

            [
                'columns' => [                   
                    [
                        'attribute'=>'twitter', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],  
                    [
                        'attribute'=>'phone_number', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                      
                ],
            ],  
               
            [
                'columns' => [
                    [
                        'attribute'=>'description', 
                        'format'=>'html',
                        'type'=>DetailView::INPUT_TEXTAREA,                           
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                    
                    [
                        'attribute'=>'file_name',
                        'type'=>DetailView::INPUT_TEXT,
                        'options' => ['disabled'=>true],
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
                        'attribute'=>'create_time', 
                        'format'=>'date',
                        'type'=>DetailView::INPUT_HIDDEN,      
                        'valueColOptions'=>['style'=>'width:30%']
                    ],  
                    [
                        'attribute'=>'update_time', 
                        'format'=>'date',
                        'type'=>DetailView::INPUT_HIDDEN, 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                
                ],
            ],
            [
                'columns' => [
                    [
                        'attribute'=>'create_by',
                        'value'=>($model->create_by!=null) ? \backend\models\User::getName($model->create_by):'',
                        'type'=>DetailView::INPUT_HIDDEN,
                        'valueColOptions'=>['style'=>'width:30%']
                    ],
                    [
                        'attribute'=>'update_by',
                        'value'=>($model->update_by!=null) ? \backend\models\User::getName($model->update_by):'',
                        'type'=>DetailView::INPUT_HIDDEN,
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                
                ],
            ],
            
        ],
        'deleteOptions' => [
            'url' => ['delete', 'id' => $model->id],
        ],
        'enableEditMode' => Yii::$app->user->can('update-staff'),
    ]) ?>

</div>
