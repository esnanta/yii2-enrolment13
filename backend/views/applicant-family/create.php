<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantFamily $model
 */

$this->title = 'Create Applicant Family';
$this->params['breadcrumbs'][] = ['label' => 'Applicant Families', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                ApplicantFamily            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="applicant-family-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>