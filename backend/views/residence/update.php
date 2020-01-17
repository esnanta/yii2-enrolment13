<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Residence $model
 */

$this->title = 'Update Residence: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Residences', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                Residence            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="residence-update">

            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>

        </div>
        
    </div>
</div>



