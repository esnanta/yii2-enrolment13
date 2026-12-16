<?php

use common\models\Event;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Event pendaftaran';
$this->params['breadcrumbs'][] = $this->title;
?>
<p><?= Html::a('Tambah event', ['create'], ['class' => 'btn btn-primary']) ?></p>
<div class="table-responsive">
<?= GridView::widget([
    'dataProvider' => $provider,
    'columns' => [
        'title:text:Nama event',
        ['attribute' => 'date_start', 'label' => 'Mulai (WIB)', 'value' => static fn (Event $row) => $row->date_start
            ? (new DateTimeImmutable($row->date_start, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Asia/Jakarta'))->format('d-m-Y')
            : null],
        ['attribute' => 'date_end', 'label' => 'Selesai (WIB)', 'value' => static fn (Event $row) => $row->date_end
            ? (new DateTimeImmutable($row->date_end, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Asia/Jakarta'))->format('d-m-Y')
            : null],
        [
            'label' => 'Status',
            'value' => static fn (Event $row): string => (int) $row->is_active === Event::IS_ACTIVE_ENABLED
                ? ($row->isRegistrationOpen() ? 'Aktif · Pendaftaran dibuka' : 'Aktif · Pendaftaran ditutup')
                : 'Tidak aktif',
        ],
        [
            'label' => 'Aksi',
            'format' => 'raw',
            'value' => static function (Event $row): string {
                $active = (int) $row->is_active === Event::IS_ACTIVE_ENABLED;
                return Html::a('Detail', ['view', 'id' => $row->id], ['class' => 'btn btn-outline-primary btn-sm mr-2'])
                    . Html::a('Ubah jadwal', ['update', 'id' => $row->id], ['class' => 'btn btn-primary btn-sm mr-2'])
                    . Html::beginForm([$active ? 'deactivate' : 'activate', 'id' => $row->id], 'post', ['class' => 'd-inline'])
                    . Html::hiddenInput('expectedVersion', (string) $row->verlock)
                    . Html::submitButton($active ? 'Nonaktifkan' : 'Aktifkan', [
                        'class' => 'btn btn-secondary btn-sm',
                        'data-confirm' => $active ? 'Nonaktifkan event ini?' : 'Jadikan event ini sebagai event aktif?',
                    ])
                    . Html::endForm();
            },
        ],
    ],
]) ?>
</div>
