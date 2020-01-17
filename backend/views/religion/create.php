<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Religion $model
 */

$this->title = 'Create Religion';
$this->params['breadcrumbs'][] = ['label' => 'Religions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                Religion            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="religion-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>