<?php

// @generator-preserve: retains project-specific Applicant behavior.

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

$form = ActiveForm::begin(['action' => ['index'], 'method' => 'get']);
?>
<?= $form->errorSummary($searchModel) ?>
<div class="row">
    <div class="col-md-6 col-xl-4"><?= $form->field($searchModel, 'record_number') ?></div>
    <div class="col-md-6 col-xl-4"><?= $form->field($searchModel, 'title')->label(Yii::t('backend', 'Name')) ?></div>
    <div class="col-md-6 col-xl-4"><?= $form->field($searchModel, 'event_id')->dropDownList($events, ['prompt' => '']) ?></div>
    <div class="col-md-6 col-xl-4"><?=
        $form->field($searchModel, 'final_status')->dropDownList($statuses['final'], ['prompt' => ''])
    ?></div>
    <div class="col-md-6 col-xl-4"><?=
        $form->field($searchModel, 'approval_status')->dropDownList($statuses['approval'], ['prompt' => ''])
    ?></div>
</div>
<div class="form-group">
    <?= Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary']) ?>
    <?= Html::a(Yii::t('backend', 'Reset'), ['index'], ['class' => 'btn btn-secondary']) ?>
</div>
<?php ActiveForm::end() ?>
