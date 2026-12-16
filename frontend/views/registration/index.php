<?php

use yii\helpers\Html;

$this->title = Yii::t('frontend', 'Registration');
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
    <?= Html::submitButton(Yii::t('frontend', 'Start registration'), ['class' => 'btn btn-primary']) ?>
    <?= Html::endForm() ?>
<?php elseif (!$event?->isRegistrationOpen()): ?>
    <p><?= Html::encode(Yii::t('frontend', 'Registration is closed.')) ?></p>
<?php endif; ?>
<?php if ($applications === []): ?>
    <p><?= Html::encode(Yii::t('frontend', 'There are no registrations on your account yet.')) ?></p>
<?php else: ?>
    <ul class="list-group">
        <?php foreach ($applications as $application): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <?= Html::a(Html::encode($application->event?->title ?: Yii::t('frontend', 'Application')), ['view', 'id' => $application->id]) ?>
                <span><?= Html::encode($application->isFinalized() ? Yii::t('frontend', 'Finalized') : Yii::t('frontend', 'Draft')) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
