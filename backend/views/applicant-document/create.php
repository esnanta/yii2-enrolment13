<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantDocument $model
 */

$this->title = 'Create Applicant Document';
$this->params['breadcrumbs'][] = ['label' => 'Applicant Documents', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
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

        <div class="applicant-document-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>