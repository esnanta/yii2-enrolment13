<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model \common\models\Pricing */

$this->title = 'Update Pricing: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Pricing', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>



<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                <?= Html::encode($this->title) ?>            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="pricing-update">

            <div class="row">
                <div class="col-md-12">
                    <?= $this->render('_form', [
                            'model'         => $model,
                            'productList'   => $productList,
                            'measureList'   => $measureList,
                            'pricingDetails'=> $model->pricingDetails          
                    ]) ?>                 
                </div>               
            </div>
        </div>
        
    </div>
</div>