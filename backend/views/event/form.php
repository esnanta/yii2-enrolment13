<?php

use common\models\Event;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

$this->title = $event->isNewRecord ? 'Tambah event' : 'Ubah jadwal event';
$this->params['breadcrumbs'][] = ['label' => 'Event pendaftaran', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php $form = ActiveForm::begin(['id' => 'event-schedule-form']); ?>
<div class="card">
    <div class="card-body">
        <?= $form->errorSummary($model) ?>
        <?php if (!$event->isNewRecord): ?>
            <?= Html::hiddenInput('expectedVersion', (string) $event->verlock) ?>
        <?php endif; ?>
        <?= $form->field($model, 'title')->textInput(['maxlength' => true])->label('Nama event') ?>
        <?= $form->field($model, 'date_start')->input('date')->label('Tanggal mulai (WIB)') ?>
        <?= $form->field($model, 'date_end')->input('date')->label('Tanggal selesai (WIB)') ?>
        <?= $form->field($model, 'is_open_registration')->dropDownList([
            Event::IS_OPEN_REGISTRATION_DISABLED => 'Ditutup',
            Event::IS_OPEN_REGISTRATION_ENABLED => 'Dibuka sesuai periode',
        ])->label('Pendaftaran') ?>
    </div>
    <div class="card-footer">
        <?= Html::submitButton('Simpan jadwal', ['class' => 'btn btn-primary']) ?>
    </div>
</div>
<?php ActiveForm::end(); ?>
