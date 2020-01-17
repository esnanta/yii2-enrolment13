<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Feature $model
 */

$this->title = 'Create Feature';
$this->params['breadcrumbs'][] = ['label' => 'Features', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                Feature            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="feature-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>