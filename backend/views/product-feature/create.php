<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\ProductFeature $model
 */

$this->title = 'Create Product Feature';
$this->params['breadcrumbs'][] = ['label' => 'Product Features', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                ProductFeature            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="product-feature-create">

            <?= $this->render('_form', [
                'model' => $model,
                'productList'=>$productList,
                'featureList'=>$featureList,                
            ]) 
            ?>

        </div>
        
    </div>
</div>