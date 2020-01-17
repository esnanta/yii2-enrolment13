<?php

use yii\helpers\Html;
use kartik\widgets\ActiveForm;
use kartik\builder\Form;
use kartik\datecontrol\DateControl;
use kartik\widgets\FileInput;
/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantDocument $model
 * @var yii\widgets\ActiveForm $form
 */
?>

<div class="applicant-document-form">

    <?php $form = ActiveForm::begin(['type' => ActiveForm::TYPE_HORIZONTAL]); echo Form::widget([

        'model' => $model,
        'form' => $form,
        'columns' => 1,
        'attributes' => [

            'applicant_id' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Applicant ID...']],

            'document_id' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Document ID...']],

            'document_status' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Document Status...']],

            'create_time' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Create Time...']],

            'update_time' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Update Time...']],

            'create_by' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Create By...']],

            'update_by' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Update By...']],

            'verlock' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Verlock...', 'maxlength' => 20]],

            'description' => ['type' => Form::INPUT_TEXTAREA, 'options' => ['placeholder' => 'Enter Description...','rows' => 6]],

            'title' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter Title...', 'maxlength' => 100]],

            'file_name' => ['type' => Form::INPUT_TEXT, 'options' => ['placeholder' => 'Enter File Name...', 'maxlength' => 100]],

        ]

    ]);

    echo Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'),
        ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
    );
    ActiveForm::end(); ?>

</div>
