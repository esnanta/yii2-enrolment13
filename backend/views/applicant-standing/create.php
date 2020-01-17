<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantStanding $model
 */

$this->title = 'Create Applicant Standing';
$this->params['breadcrumbs'][] = ['label' => 'Applicant Standings', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                ApplicantStanding            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="applicant-standing-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>