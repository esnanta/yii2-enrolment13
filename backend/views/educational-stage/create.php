<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\EducationalStage $model
 */

$this->title = 'Create Educational Stage';
$this->params['breadcrumbs'][] = ['label' => 'Educational Stages', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                EducationalStage            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="educational-stage-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>