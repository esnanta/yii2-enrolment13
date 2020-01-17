<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Document $model
 */

$this->title = 'Update Document: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Documents', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                Document            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="document-update">

            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>

        </div>
        
    </div>
</div>



