<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use kartik\datecontrol\DateControl;
use kartik\widgets\FileInput;
use kartik\select2\Select2;
/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantDocument $model
 */

$this->title = 'Data Dokumen '.$model->applicant->title;
//$this->params['breadcrumbs'][] = ['label' => 'Applicant Documents', 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-document-view">

    <?= DetailView::widget([
        'model' => $model,
        'condensed' => false,
        'hover' => true,
        'mode' => Yii::$app->request->get('edit') == 't' ? DetailView::MODE_EDIT : DetailView::MODE_VIEW,
        'panel' => [
            'heading' => $this->title,
            'type' => DetailView::TYPE_INFO,
        ],
        'buttons1' => '{update}',
        'attributes' => [

            [
                'columns' => [                                    
                    [
                        'attribute'=>'document_id', 
                        'value'=>(!empty($model->document_id)) ? $model->document->title:'-',
                        'type'=>DetailView::INPUT_SELECT2, 
                        'options' => ['id' => 'income_id', 'prompt' => '', 'disabled'=>true],
                        'items' => $documentList,
                        'widgetOptions'=>[
                            'class'=> Select2::className(),
                            'data'=>$documentList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ], 
                    [
                        'attribute'=>'document_status', 
                        'format'=>'html',
                        'value'=>(!empty($model->document_status)) ? $model->getOneModule($model->document_status):'-',
                        'type'=>DetailView::INPUT_SELECT2, 
                        'options' => ['id' => 'document_status', 'prompt' => '', 'disabled'=>true],
                        'items' => $documentStatusList,
                        'widgetOptions'=>[
                            'class'=> Select2::className(),
                            'data'=>$documentStatusList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                    
                ],
            ],            
            [
                'columns' => [
                    [
                        'attribute' => 'quantity',
                        'type'=>DetailView::INPUT_TEXT, 
                        'options' => ['disabled'=>true],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                      
                    [
                        'attribute' => 'description',
                        'type'=>DetailView::INPUT_TEXT, 
                        'options' => ['disabled'=>true],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                             
                ],
            ],            
            [
                'attribute' => 'asset',
                'value' => ($model->getAssetUrl()),
                'format' => ['image',['width'=>'100%','height'=>'100%']],

                'type'=>DetailView::INPUT_WIDGET, 
                'widgetOptions'=>[
                    'class'=> FileInput::classname(),
                ]           
            ],            
        ],
        'deleteOptions' => [
            'url' => ['delete', 'id' => $model->id],
        ],
        'enableEditMode' => true,
    ]) ?>

</div>
