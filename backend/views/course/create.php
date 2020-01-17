<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Course $model
 */

$this->title = 'Create Course';
$this->params['breadcrumbs'][] = ['label' => 'Courses', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                Course            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="course-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>