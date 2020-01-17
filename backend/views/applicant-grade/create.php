<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantGrade $model
 */

$this->title = 'Create Applicant Grade';
$this->params['breadcrumbs'][] = ['label' => 'Applicant Grades', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                ApplicantGrade            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="applicant-grade-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>