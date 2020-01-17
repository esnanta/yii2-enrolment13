<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Measure $model
 */

$this->title = 'Create Measure';
$this->params['breadcrumbs'][] = ['label' => 'Measures', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                Measure            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="measure-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>