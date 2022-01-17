<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use kartik\widgets\FileInput;
/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantDocument $model
 */

$this->title = $model->title.' - '.$model->applicant->title;
$this->params['breadcrumbs'][] = ['label' => 'Applicant Documents', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$backToBio = Html::a('Kembali ke biodata <i class="glyphicon glyphicon-user"></i>', ['/applicant/view','id'=>$model->applicant_id,'title'=>$model->applicant->title], ['class' => 'pull-right detail-button','style'=>'padding:0 5px']);
?>
<div class="applicant-document-view">

    <?= DetailView::widget([
        'model' => $model,
        'condensed' => false,
        'hover' => true,
        'mode' => Yii::$app->request->get('edit') == 't' ? DetailView::MODE_EDIT : DetailView::MODE_VIEW,
        'panel' => [
            'heading' => $this->title.$backToBio,
            'type' => DetailView::TYPE_INFO,
        ],
        'attributes' => [
            
            [
                'attribute'=>'file',
                'value'=>Html::a('DOWNLOAD', ['applicant-document/download','id'=>$model->id,'title'=>$model->title],['class'=>'btn-u btn-u-md btn-u-dark']), 
                'format'=>'html',
                'type'=>DetailView::INPUT_HIDDEN,                    
            ],             
            [
                'attribute'=>'applicant_id', 
                'format'=>'html',
                'value'=>Html::a('['.$model->applicant->record_number.'] '.$model->applicant->title, $model->applicant->getUrl()),
                'type'=>DetailView::INPUT_DROPDOWN_LIST, 
                'options' => ['id' => 'applicant_id', 'prompt' => '', 'disabled'=>true],
                'items' => $applicantList,
                'widgetOptions'=>[
                    'data'=>$applicantList,
                ]                
            ], 
            [
                'attribute'=>'title', 
                'value'=>$model->title,
                'options' => ['id' => 'applicant_id', 'prompt' => '', 'disabled'=>true],             
            ],             
            [
                'attribute'=>'quantity', 
                'value'=> $model->quantity.' of '. $model->document->quantity,               
            ],              
            [
                'attribute'=>'document_status', 
                'format'=>'html',
                'value'=> (empty($model->document_status)) ? '-' : $model->getOneModule($model->document_status),
                'type'=>DetailView::INPUT_HIDDEN, //DetailView::INPUT_DROPDOWN_LIST, 
                'options' => ['id' => 'document_status', 'prompt' => '', 'disabled'=>true],
                'items' => $documentStatusList,
                'widgetOptions'=>[
                    'data'=>$documentStatusList,
                ]                
            ], 
            
            'description:ntext',   
            [
                'label'=>'Url', 
                'value' => (empty($model->file_name)) ? '-':'https://'.Yii::$app->getRequest()->serverName.$model->getAssetUrl(),
                'format'=>'raw',
                'type'=>DetailView::INPUT_HIDDEN,   
            ],              
            [
                'attribute' => 'asset',
                'value' => ($model->getAssetUrl()),
                'format' => ['image',['width'=>'500px','height'=>'100%']],
                'type'=>DetailView::INPUT_WIDGET, 
                'widgetOptions'=>[
                    'class'=> FileInput::classname(),
                ]           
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
