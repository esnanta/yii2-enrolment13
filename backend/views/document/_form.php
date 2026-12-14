<?php

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

?>
<div class="card card-body">
    <?php $form = ActiveForm::begin(); ?>
    <?php if (!$model->isNewRecord): ?>
        <?= Html::hiddenInput('expectedVersion', (string) $model->verlock) ?>
    <?php endif ?>
    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'quantity')->input('number', ['step' => 1]) ?>
    <?= $form->field($model, 'sequence')->input('number', ['step' => 1]) ?>
    <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>
    <div class="form-group">
        <?= Html::submitButton(Yii::t('backend', 'Save'), ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('backend', 'Cancel'), ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
