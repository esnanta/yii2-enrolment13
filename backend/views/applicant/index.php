<?php

// @generator-preserve: retains project-specific Applicant behavior.

use common\widgets\ActionColumn;
use rmrevin\yii\fontawesome\FAS;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = Yii::t('backend', 'Applicants');
$this->params['breadcrumbs'][] = $this->title;
?>

<?php if (Yii::$app->user->can('applicant.create')): ?>
    <p><?= Html::a(
        FAS::icon('user-plus') . ' ' . Html::encode(Yii::t('backend', 'Add New Applicant')),
        ['create'],
        ['class' => 'btn btn-success'],
    ) ?></p>
<?php endif; ?>

<details class="card p-3" <?= Yii::$app->request->get($searchModel->formName()) !== null ? 'open' : '' ?>>
    <summary><?= Html::encode(Yii::t('backend', 'Search')) ?></summary>
    <?= $this->render('_search', compact('searchModel', 'events', 'statuses')) ?>
</details>

<div class="table-responsive">
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'emptyText' => Yii::t('backend', 'No applicants found.'),
        'columns' => [
            'record_number',
            ['attribute' => 'title', 'label' => Yii::t('backend', 'Name')],
            [
                'attribute' => 'event_id',
                'label' => Yii::t('backend', 'Event'),
                'value' => 'event.title',
            ],
            [
                'attribute' => 'final_status',
                'label' => Yii::t('backend', 'Finalization'),
                'value' => static fn ($row) => $statuses['final'][$row->final_status] ?? null,
            ],
            [
                'attribute' => 'approval_status',
                'label' => Yii::t('backend', 'Approval'),
                'value' => static fn ($row) => $statuses['approval'][$row->approval_status] ?? null,
            ],
            ['class' => ActionColumn::class, 'template' => '{view}'],
        ],
    ]) ?>
</div>
