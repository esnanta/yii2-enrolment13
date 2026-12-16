<?php

use yii\helpers\Html;

$this->title = 'Pendaftaran saya';
$current = null;
foreach ($applications as $application) {
    if ($event !== null && (int) $application->event_id === (int) $event->id) {
        $current = $application;
        break;
    }
}
?>
<h1><?= Html::encode($this->title) ?></h1>
<?php if ($event?->isRegistrationOpen() && $current === null): ?>
    <?= Html::beginForm(['start'], 'post', ['class' => 'mb-3']) ?>
    <?= Html::hiddenInput('eventId', $event->id) ?>
    <?= Html::submitButton('Mulai pendaftaran', ['class' => 'btn btn-primary']) ?>
    <?= Html::endForm() ?>
<?php elseif (!$event?->isRegistrationOpen()): ?>
    <p>Pendaftaran sedang ditutup.</p>
<?php endif; ?>
<?php if ($applications === []): ?>
    <p>Belum ada pendaftaran pada akun Anda.</p>
<?php else: ?>
    <ul class="list-group">
        <?php foreach ($applications as $application): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <?= Html::a(Html::encode($application->event?->title ?: 'Pendaftaran'), ['view', 'id' => $application->id]) ?>
                <span><?= $application->isFinalized() ? 'Difinalisasi' : 'Draf' ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
