<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Residence $model
 */

$this->title = 'Create Residence';
$this->params['breadcrumbs'][] = ['label' => 'Residences', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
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

        <div class="residence-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>