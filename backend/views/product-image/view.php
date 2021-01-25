<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use kartik\widgets\FileInput;
use kartik\select2\Select2;

/**
 * @var yii\web\View $this
 * @var backend\models\ProductImage $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Product Images', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-image-view">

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
                'columns' => [
                    [
                        'attribute' => 'title',
                        'type'=>DetailView::INPUT_TEXT, 
                        'valueColOptions'=>['style'=>'width:30%']
                    ],                             
                    [
                        'attribute'=>'product_id', 
                        'format' => ['html'],
                        'value'=>(!empty($model->product_id)) ? Html::a($model->product->title, $model->product->getUrl()):'',
                        'type'=>DetailView::INPUT_SELECT2, 
                        'options' => ['id' => 'product_id', 'prompt' => '', 'disabled'=>false],
                        'items' => $productList,
                        'widgetOptions'=>[
                            'class'=> Select2::className(),
                            'data'=>$productList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],   
                ],
            ],                 
            [
                'attribute' => 'description',
                'format' => ['html'],
            ],   
            [
                'label'=>'Url', 
                'value' => 'https://'.Yii::$app->getRequest()->serverName.$model->getImageUrl(),
                'format'=>'raw',
                'type'=>DetailView::INPUT_HIDDEN,   
            ],             
            [
                'attribute' => 'image',
                'value' => ($model->getImageUrl()),
                'format' => ['image',['width'=>'150','height'=>'150']],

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
        ],
        'deleteOptions' => [
            'url' => ['delete', 'id' => $model->id],
        ],
        'enableEditMode' => true,
    ]) ?>

</div>
