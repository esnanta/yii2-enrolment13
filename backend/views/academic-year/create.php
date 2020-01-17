<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\AcademicYear $model
 */

$this->title = 'Create Academic Year';
$this->params['breadcrumbs'][] = ['label' => 'Academic Years', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                AcademicYear            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="academic-year-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>