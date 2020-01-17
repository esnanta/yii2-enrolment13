<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantAlmamater $model
 */

$this->title = 'Create Applicant Almamater';
$this->params['breadcrumbs'][] = ['label' => 'Applicant Almamaters', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                ApplicantAlmamater            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="applicant-almamater-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>