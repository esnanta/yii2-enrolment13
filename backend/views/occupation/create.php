<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Occupation $model
 */

$this->title = 'Create Occupation';
$this->params['breadcrumbs'][] = ['label' => 'Occupations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                Occupation            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="occupation-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>