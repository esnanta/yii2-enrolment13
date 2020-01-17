<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Document $model
 */

$this->title = 'Create Document';
$this->params['breadcrumbs'][] = ['label' => 'Documents', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                Document            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="document-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>