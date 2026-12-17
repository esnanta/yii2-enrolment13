<?php

// @generator-preserve: retains project-specific Applicant behavior.

use common\widgets\ActionColumn;
use rmrevin\yii\fontawesome\FAS;
use yii\grid\GridView;
use yii\grid\SerialColumn;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\search\ApplicantSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var array $events
 * @var array $statuses
 */

$this->title = Yii::t('backend', 'Applicants');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="applicant-index">
    <div class="card">
        <div class="card-header">
            <?php if (Yii::$app->user->can('applicant.create')): ?>
                <?= Html::a(FAS::icon('plus') . ' ' . Html::encode(Yii::t('backend', 'Add New Applicant')), ['create'], [
                    'class' => 'btn btn-success',
                ]) ?>
            <?php endif; ?>
            <?= Html::a(Yii::t('backend', 'Reset'), ['index'], ['class' => 'btn btn-secondary']) ?>
        </div>
        <div class="card-body p-0">
            <?= $this->render('_search', ['model' => $searchModel]) ?>
            <?= Html::errorSummary($searchModel, ['class' => 'error-summary m-3']) ?>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'emptyText' => Yii::t('backend', 'No applicants found.'),
                'layout' => "<div class=\"table-responsive\">{items}</div>\n<div class=\"p-2\">{pager}</div>",
                'options' => ['class' => 'grid-view enrolment-crud-grid'],
                'tableOptions' => ['class' => 'table table-striped table-bordered table-sm'],
                'columns' => [
                    ['class' => SerialColumn::class],
                    'record_number',
                    ['attribute' => 'title', 'label' => Yii::t('backend', 'Name')],
                    [
                        'attribute' => 'event_id',
                        'label' => Yii::t('backend', 'Event'),
                        'value' => 'event.title',
                        'filter' => $events,
                    ],
                    [
                        'attribute' => 'final_status',
                        'label' => Yii::t('backend', 'Finalization'),
                        'value' => static fn ($row) => $statuses['final'][$row->final_status] ?? null,
                        'filter' => $statuses['final'],
                    ],
                    [
                        'attribute' => 'approval_status',
                        'label' => Yii::t('backend', 'Approval'),
                        'value' => static fn ($row) => $statuses['approval'][$row->approval_status] ?? null,
                        'filter' => $statuses['approval'],
                    ],
                    ['class' => ActionColumn::class, 'template' => '{view}'],
                ],
            ]) ?>
        </div>
        <div class="card-footer">
            <?= getDataProviderSummary($dataProvider) ?>
        </div>
    </div>
</div>
