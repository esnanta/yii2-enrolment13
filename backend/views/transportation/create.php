<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Transportation $model
 */

$this->title = 'Create Transportation';
$this->params['breadcrumbs'][] = ['label' => 'Transportations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                Transportation            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="transportation-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>