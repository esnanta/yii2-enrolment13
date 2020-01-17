<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantDocument $model
 */

$this->title = 'Update Applicant Document: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Applicant Documents', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                ApplicantDocument            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="applicant-document-update">

            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>

        </div>
        
    </div>
</div>



