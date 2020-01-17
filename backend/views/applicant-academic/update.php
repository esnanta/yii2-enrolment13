<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantAcademic $model
 */

$this->title = 'Update Applicant Academic: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Applicant Academics', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                ApplicantAcademic            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="applicant-academic-update">

            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>

        </div>
        
    </div>
</div>



