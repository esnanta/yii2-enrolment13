<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Applicant $model
 */

$this->title = 'Update Applicant: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Applicants', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                Applicant            
            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="applicant-update">

            <?= $this->render('_form', [
                'model' => $model,
                'userList'=>$userList,
                'religionList'=>$religionList,
                'citizenshipList'=>$citizenshipList,
                'ganderList'=>$ganderList
            ]) ?>

        </div>
        
    </div>
</div>



