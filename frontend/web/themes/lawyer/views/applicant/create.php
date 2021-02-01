<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Applicant $model
 */

$this->title = 'Create Applicant';
//$this->params['breadcrumbs'][] = ['label' => 'Applicants', 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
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

        <div class="applicant-create">

            <?= $this->render('_form', [
                'model' => $model,
                'userList'=>$userList,
                'religionList'=>$religionList,
                'citizenshipList'=>$citizenshipList,
                'ganderList'=>$ganderList
            ]) 
            ?>

        </div>
        
    </div>
</div>