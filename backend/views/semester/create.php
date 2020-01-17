<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Semester $model
 */

$this->title = 'Create Semester';
$this->params['breadcrumbs'][] = ['label' => 'Semesters', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                Semester            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="semester-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>