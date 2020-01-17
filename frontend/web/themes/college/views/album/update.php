<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Album $model
 */

$this->title = 'Update Album: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Albums', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>

<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                Album        </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="album-update">

            <?= $this->render('_form', [
                'model' => $model,
                'dataList'=>$dataList
            ]) ?>

        </div>
        
    </div>
</div>

