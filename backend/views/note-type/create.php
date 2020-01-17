<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\NoteType $model
 */

$this->title = 'Create Note Type';
$this->params['breadcrumbs'][] = ['label' => 'Note Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="panel panel-info">
    <div class="panel-heading">
        <div class="panel-title">
            Please fill out the form below
            <div class="pull-right">
                NoteType            </div>            
        </div>
    </div>
    <div class="panel-body">

        <div class="note-type-create">

            <?= $this->render('_form', [
                'model' => $model,
            ]) 
            ?>

        </div>
        
    </div>
</div>