<?php

// @generator-preserve: retains project-specific Applicant behavior.

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

/** @var backend\models\search\ApplicantSearch $model */

$gridFields = ['record_number', 'title', 'event_id', 'final_status', 'approval_status'];
$values = $model->getAttributes([...$gridFields, 'date_final', 'date_approval']);
$open = array_filter($values, static fn ($value): bool => $value !== null && $value !== '') !== [];
?>

<details class="p-3" <?= $open ? 'open' : '' ?>>
    <summary><?= Html::encode(Yii::t('backend', 'Advanced search')) ?></summary>

    <?php $form = ActiveForm::begin(['action' => ['index'], 'method' => 'get', 'options' => ['class' => 'mt-3']]); ?>
    <?php foreach ($gridFields as $attribute): ?>
        <?php if (is_scalar($model->$attribute) && $model->$attribute !== ''): ?>
            <?= Html::activeHiddenInput($model, $attribute, ['id' => null]) ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <div class="row">
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'date_final')->input('date')->label(Yii::t('backend', 'Finalized Date')) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'date_approval')->input('date')->label(Yii::t('backend', 'Decision Date')) ?>
        </div>
    </div>
    <?= Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary']) ?>
    <?php ActiveForm::end(); ?>
</details>
