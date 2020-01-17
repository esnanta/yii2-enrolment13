<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use kartik\widgets\FileInput;
use bajadev\ckeditor\CKEditor;
/**
 * @var yii\web\View $this
 * @var backend\models\Author $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Authors', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$create = Html::a('<i class="glyphicon glyphicon-plus"></i>', ['create'], ['class' => 'pull-right detail-button','style'=>'padding:0 5px']);
?>
<div class="author-view">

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
                'attribute'=>'title', 
                //'valueColOptions'=>['style'=>'width:30%']
            ],       
            [
                'columns' => [
                    [
                        'attribute'=>'phone_number', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                    
                    [
                        'attribute'=>'email', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                        
                ],
            ],  
            [
                'columns' => [
                    [
                        'attribute'=>'google_plus', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                       
                    [
                        'attribute'=>'instagram', 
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
                        'attribute'=>'facebook', 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                              
                ],
            ],  
            
            [
                'attribute'=>'description', 
                'format'=>'html',
                'value'=>$model->description,
                'type'=>DetailView::INPUT_WIDGET, 
                'widgetOptions'=>[
                    'class'=> CKEditor::className(),
                    'editorOptions' => [
                        'preset' => 'basic', // basic, standard, full
                        'inline' => false,
//                        'filebrowserBrowseUrl' => 'browse-images',
//                        'filebrowserUploadUrl' => 'upload-images',
//                        'extraPlugins' => 'imageuploader',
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
                        'type'=>DetailView::INPUT_HIDDEN,
                        'valueColOptions'=>['style'=>'width:30%']
                    ],
                    [
                        'attribute'=>'update_by',
                        'type'=>DetailView::INPUT_HIDDEN,
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                                
                ],
            ],
            
        ],
        'deleteOptions' => [
            'url' => ['delete', 'id' => $model->id],
        ],
        'enableEditMode' => Yii::$app->user->can('update-author'),
    ]) ?>

</div>
