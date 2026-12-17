<?php

use common\models\Event;
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $event->title ?: Yii::t('backend', 'Event #{id}', ['id' => $event->id]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Registration events'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$active = (int) $event->is_active === Event::IS_ACTIVE_ENABLED;
?>

<div class="d-flex flex-wrap align-items-center mb-3">
    <?= Html::a(Yii::t('backend', 'Edit schedule'), ['update', 'id' => $event->id], ['class' => 'btn btn-primary mr-2']) ?>
    <?php if (!$active && !$hasApplicants): ?>
        <?= Html::beginForm(['delete', 'id' => $event->id], 'post', ['id' => 'event-delete']) ?>
        <?= Html::hiddenInput('expectedVersion', (string) $event->verlock) ?>
        <?= Html::submitButton(Yii::t('backend', 'Delete event'), [
            'class' => 'btn btn-danger',
            'data-confirm' => Yii::t('backend', 'Remove this event from the list?'),
        ]) ?>
        <?= Html::endForm() ?>
    <?php endif; ?>
</div>

<?= DetailView::widget([
    'model' => $event,
    'attributes' => [
        ['attribute' => 'title', 'label' => Yii::t('backend', 'Event name')],
        ['label' => Yii::t('backend', 'Start (WIB)'), 'value' => $schedule->date_start],
        ['label' => Yii::t('backend', 'End (WIB)'), 'value' => $schedule->date_end],
        ['label' => Yii::t('backend', 'Event status'), 'value' => $active ? Yii::t('backend', 'Active') : Yii::t('backend', 'Inactive')],
        ['label' => Yii::t('backend', 'Current registration'), 'value' => $event->isRegistrationOpen() ? Yii::t('backend', 'Open') : Yii::t('backend', 'Closed')],
        ['label' => Yii::t('backend', 'Applicant history'), 'value' => $hasApplicants, 'format' => 'boolean'],
    ],
]) ?>
