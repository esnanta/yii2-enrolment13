<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\ProductImage $model
 */

$this->title = 'Update Product Image: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Product Images', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                ProductImage            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="product-image-update">

            <?= $this->render('_form', [
                'model' => $model,
                'productList'=>$productList
            ]) ?>

        </div>
        
    </div>
</div>



