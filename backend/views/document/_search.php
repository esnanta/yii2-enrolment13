<?php

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

?>
<div class="card card-body">
    <?php $form = ActiveForm::begin(['action' => ['index'], 'method' => 'get']); ?>
    <?= $form->field($model, 'title')->textInput() ?>
    <?= $form->field($model, 'quantity')->textInput() ?>
    <?= $form->field($model, 'sequence')->textInput() ?>
    <div class="form-group">
        <?= Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('backend', 'Reset'), ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
