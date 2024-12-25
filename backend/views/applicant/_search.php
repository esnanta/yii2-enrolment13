<?php

use kartik\widgets\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var \common\models\ApplicantSearch $model
 * @var yii\widgets\ActiveForm $form
 */
?>

<div class="applicant-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'type' => ActiveForm::TYPE_HORIZONTAL
    ]); ?>

    <div class="row">
        <div class="col-md-8"><?= $form->field($model, 'title') ?></div>
        <div class="col-md-4"><div class="form-group"><?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?></div></div>
    </div>
    


    <div class="form-group">
        <?php Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?php Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
