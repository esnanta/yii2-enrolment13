<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantAcademic $model
 */

$this->title = 'Create Applicant Academic';
$this->params['breadcrumbs'][] = ['label' => 'Applicant Academics', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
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

        <div class="applicant-academic-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>