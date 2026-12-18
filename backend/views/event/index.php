<?php

use common\models\Event;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = Yii::t('backend', 'Registration events');
$this->params['breadcrumbs'][] = $this->title;
?>
<p><?= Html::a(Yii::t('backend', 'Add event'), ['create'], ['class' => 'btn btn-primary']) ?></p>
<div class="table-responsive">
<?= GridView::widget([
    'dataProvider' => $provider,
    'columns' => [
        ['attribute' => 'title', 'label' => Yii::t('backend', 'Event name')],
        ['attribute' => 'date_start', 'label' => Yii::t('backend', 'Start (WIB)'), 'value' => static fn (Event $row) => $row->date_start
            ? (new DateTimeImmutable($row->date_start, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Asia/Jakarta'))->format('d-m-Y')
            : null],
        ['attribute' => 'date_end', 'label' => Yii::t('backend', 'End (WIB)'), 'value' => static fn (Event $row) => $row->date_end
            ? (new DateTimeImmutable($row->date_end, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Asia/Jakarta'))->format('d-m-Y')
            : null],
        [
            'label' => Yii::t('backend', 'Status'),
            'value' => static fn (Event $row): string => (int) $row->is_active === Event::IS_ACTIVE_ENABLED
                ? ($row->isRegistrationOpen() ? Yii::t('backend', 'Active · Registration open') : Yii::t('backend', 'Active · Registration closed'))
                : Yii::t('backend', 'Inactive'),
        ],
        [
            'label' => Yii::t('backend', 'Actions'),
            'format' => 'raw',
            'value' => static function (Event $row): string {
                $active = (int) $row->is_active === Event::IS_ACTIVE_ENABLED;
                return Html::a(Yii::t('backend', 'Details'), ['view', 'id' => $row->id], ['class' => 'btn btn-outline-primary btn-sm mr-2'])
                    . Html::a(Yii::t('backend', 'Edit schedule'), ['update', 'id' => $row->id], ['class' => 'btn btn-primary btn-sm mr-2'])
                    . Html::beginForm([$active ? 'deactivate' : 'activate', 'id' => $row->id], 'post', ['class' => 'd-inline'])
                    . Html::hiddenInput('expectedVersion', (string) $row->verlock)
                    . Html::submitButton($active ? Yii::t('backend', 'Deactivate') : Yii::t('backend', 'Activate'), [
                        'class' => 'btn btn-secondary btn-sm',
                        'data-confirm' => $active ? Yii::t('backend', 'Deactivate this event?') : Yii::t('backend', 'Make this the active event?'),
                    ])
                    . Html::endForm();
            },
        ],
    ],
]) ?>
</div>
