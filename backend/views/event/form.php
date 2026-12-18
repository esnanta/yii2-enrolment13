<?php

use common\models\Event;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

$this->title = $event->isNewRecord ? Yii::t('backend', 'Add event') : Yii::t('backend', 'Edit event schedule');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Registration events'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php $form = ActiveForm::begin(['id' => 'event-schedule-form']); ?>
<div class="card">
    <div class="card-body">
        <?= $form->errorSummary($model) ?>
        <?php if (!$event->isNewRecord): ?>
            <?= Html::hiddenInput('expectedVersion', (string) $event->verlock) ?>
        <?php endif; ?>
        <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'date_start')->input('date') ?>
        <?= $form->field($model, 'date_end')->input('date') ?>
        <?= $form->field($model, 'is_open_registration')->dropDownList([
            Event::IS_OPEN_REGISTRATION_DISABLED => Yii::t('backend', 'Closed'),
            Event::IS_OPEN_REGISTRATION_ENABLED => Yii::t('backend', 'Open during the scheduled period'),
        ]) ?>
    </div>
    <div class="card-footer">
        <?= Html::submitButton(Yii::t('backend', 'Save schedule'), ['class' => 'btn btn-primary']) ?>
    </div>
</div>
<?php ActiveForm::end(); ?>
