<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\ProductImage $model
 */

$this->title = 'Create Product Image';
$this->params['breadcrumbs'][] = ['label' => 'Product Images', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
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

        <div class="product-image-create">

            <?= $this->render('_form', [
                'model' => $model,
                'productList'=>$productList
            ]) 
            ?>

        </div>
        
    </div>
</div>