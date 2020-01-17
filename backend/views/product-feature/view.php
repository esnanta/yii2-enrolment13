<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use kartik\widgets\FileInput;
use kartik\select2\Select2;

/**
 * @var yii\web\View $this
 * @var backend\models\ProductFeature $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Product Features', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-feature-view">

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
                'attribute'=>'product_id', 
                'format' => ['html'],
                'value'=>(!empty($model->product_id)) ? Html::a($model->product->title, $model->product->getUrl()):'',
                'type'=>DetailView::INPUT_SELECT2, 
                'options' => ['id' => 'product_id', 'prompt' => '', 'disabled'=>true],
                'items' => $productList,
                'widgetOptions'=>[
                    'class'=> Select2::className(),
                    'data'=>$productList,
                ],
            ],   
            [
                'attribute'=>'feature_id', 
                'format' => ['html'],
                'value'=>(!empty($model->feature_id)) ? $model->feature->title:'',
                'type'=>DetailView::INPUT_SELECT2, 
                'options' => ['id' => 'feature_id', 'prompt' => '', 'disabled'=>true],
                'items' => $productList,
                'widgetOptions'=>[
                    'class'=> Select2::className(),
                    'data'=>$featureList,
                ],
            ],             
            [
                'attribute' => 'title',
                'options' => ['disabled'=>true],
                'type'=>DetailView::INPUT_TEXT, 
            ],                      
            [
                'attribute' => 'sequence',
                'type'=>DetailView::INPUT_TEXT, 
            ],              
            'description:ntext',
        ],
        'deleteOptions' => [
            'url' => ['delete', 'id' => $model->id],
        ],
        'enableEditMode' => true,
    ]) ?>

</div>
