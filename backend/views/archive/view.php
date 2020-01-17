<?php
use yii\helpers\Html;
use kartik\detail\DetailView;
use kartik\widgets\FileInput;
/**
 * @var yii\web\View $this
 * @var backend\models\Archive $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Archives', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$create = Html::a('<i class="glyphicon glyphicon-plus"></i>', ['create'], ['class' => 'pull-right detail-button','style'=>'padding:0 5px']);
?>
<div class="archive-view">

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
                'attribute'=>'file',
                'value'=>Html::a('DOWNLOAD', ['archive/download','id'=>$model->id,'title'=>$model->title],['class'=>'btn-u btn-u-md btn-u-dark']), 
                'format'=>'html',
                'type'=>DetailView::INPUT_HIDDEN,                    
            ],         
            [
                'attribute'=>'url',
                'value'=>Yii::$app->getRequest()->serverName.$model->getAssetUrl(), 
                'format'=>'html',
                'type'=>DetailView::INPUT_HIDDEN,                    
            ],             
            'title',
            'description:ntext',
            [
                'attribute' => 'asset',
                'value' => $model->file_name,
                'format' => ['raw'],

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
        'enableEditMode' => Yii::$app->user->can('update-archive'),
    ]) ?>
    
</div>
