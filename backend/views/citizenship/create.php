<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Citizenship $model
 */

$this->title = 'Create Citizenship';
$this->params['breadcrumbs'][] = ['label' => 'Citizenships', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                Citizenship            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="citizenship-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>