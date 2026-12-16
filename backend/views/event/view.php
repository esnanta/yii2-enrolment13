<?php

use common\models\Event;
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $event->title ?: 'Event #' . $event->id;
$this->params['breadcrumbs'][] = ['label' => 'Event pendaftaran', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$active = (int) $event->is_active === Event::IS_ACTIVE_ENABLED;
?>

<div class="d-flex flex-wrap align-items-center mb-3">
    <?= Html::a('Ubah jadwal', ['update', 'id' => $event->id], ['class' => 'btn btn-primary mr-2']) ?>
    <?php if (!$active && !$hasApplicants): ?>
        <?= Html::beginForm(['delete', 'id' => $event->id], 'post', ['id' => 'event-delete']) ?>
        <?= Html::hiddenInput('expectedVersion', (string) $event->verlock) ?>
        <?= Html::submitButton('Hapus event', [
            'class' => 'btn btn-danger',
            'data-confirm' => 'Hapus event ini dari daftar?',
        ]) ?>
        <?= Html::endForm() ?>
    <?php endif; ?>
</div>

<?= DetailView::widget([
    'model' => $event,
    'attributes' => [
        ['attribute' => 'title', 'label' => 'Nama event'],
        ['label' => 'Mulai (WIB)', 'value' => $schedule->date_start],
        ['label' => 'Selesai (WIB)', 'value' => $schedule->date_end],
        ['label' => 'Status event', 'value' => $active ? 'Aktif' : 'Tidak aktif'],
        ['label' => 'Pendaftaran saat ini', 'value' => $event->isRegistrationOpen() ? 'Dibuka' : 'Ditutup'],
        ['label' => 'Riwayat pendaftar', 'value' => $hasApplicants, 'format' => 'boolean'],
    ],
]) ?>
