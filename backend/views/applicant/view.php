<?php

// @generator-preserve: retains project-specific Applicant behavior.

use common\models\RegistrationDocuments;
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->title ?: Yii::t('backend', 'Applicant #{id}', ['id' => $model->id]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicants'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$actions = [
    ['approve', Yii::t('backend', 'Approve'), Yii::t('backend', 'Approve this application?'), 'success'],
    ['reject', Yii::t('backend', 'Reject'), Yii::t('backend', 'Reject this application?'), 'warning'],
];
if ($model->isFinalized()) {
    $actions[] = ['cancel-finalization', Yii::t('backend', 'Cancel finalization'),
        Yii::t('backend', 'Return this application to draft?'), 'danger'];
} else {
    $actions[] = ['delete', Yii::t('backend', 'Delete'),
        Yii::t('backend', 'Remove this application from the active list?'), 'danger'];
}
?>

<div class="applicant-view">
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center">
            <?= Html::a(Yii::t('yii', 'Back'), ['index'], ['class' => 'btn btn-secondary mr-2 my-1']) ?>
            <?php if (!$model->isFinalized()): ?>
                <?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary mr-2 my-1']) ?>
            <?php endif; ?>
            <?php foreach ($actions as [$action, $label, $confirmation, $style]): ?>
                <?= Html::beginForm([$action, 'id' => $model->id], 'post', ['id' => 'applicant-' . $action, 'class' => 'd-inline-flex mr-2 my-1']) ?>
                <?= Html::hiddenInput('expectedVersion', (string) $model->verlock) ?>
                <?= Html::submitButton($label, ['class' => 'btn btn-' . $style, 'data-confirm' => $confirmation]) ?>
                <?= Html::endForm() ?>
            <?php endforeach; ?>
        </div>
        <div class="card-body table-responsive">
            <?= DetailView::widget([
                'model' => $model,
                'options' => ['class' => 'table table-striped table-bordered detail-view enrolment-crud-detail'],
                'attributes' => [
                    'record_number',
                    ['attribute' => 'title', 'label' => Yii::t('backend', 'Name')],
                    'nick_name',
                    'event.title:text:' . Yii::t('backend', 'Event'),
                    'email:email',
                    'phone_number',
                    'birth_place',
                    'date_birth:date',
                    'religion.title:text:' . Yii::t('backend', 'Religion'),
                    'address_street',
                    'address_village',
                    'address_sub_district',
                    'address_city',
                    'address_province',
                    [
                        'attribute' => 'final_status',
                        'label' => Yii::t('backend', 'Finalization'),
                        'value' => $statuses['final'][$model->final_status] ?? null,
                    ],
                    'date_final:datetime:' . Yii::t('backend', 'Finalized Date'),
                    [
                        'attribute' => 'approval_status',
                        'label' => Yii::t('backend', 'Approval'),
                        'value' => $statuses['approval'][$model->approval_status] ?? null,
                    ],
                    'date_approval:datetime:' . Yii::t('backend', 'Decision Date'),
                    'approvedBy.username:text:' . Yii::t('backend', 'Decision by'),
                ],
            ]) ?>
        </div>
    </div>

    <?php if ($hasPortrait): ?>
        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><?= Html::encode(Yii::t('backend', 'Applicant photo')) ?></h2>
            </div>
            <div class="card-body">
                <?= Html::img(['portrait', 'id' => $model->id], [
                    'class' => 'img-fluid rounded border', 'width' => 215, 'height' => 215,
                    'alt' => Yii::t('backend', 'Applicant photo'),
                ]) ?>
            </div>
        </div>
    <?php endif; ?>

    <?= $this->render('_related', [
        'heading' => Yii::t('backend', 'Previous schools'),
        'models' => $model->applicantAlmamaters,
        'columns' => [
            ['attribute' => 'title', 'label' => Yii::t('backend', 'School')],
            'educationalStage.title:text:' . Yii::t('backend', 'Educational stage'),
            'national_school_principal_number',
            'date_graduation:date',
        ],
    ]) ?>

    <?= $this->render('_related', [
        'heading' => Yii::t('backend', 'Family'),
        'models' => $model->applicantFamilies,
        'columns' => [
            ['attribute' => 'title', 'label' => Yii::t('backend', 'Name')],
            [
                'attribute' => 'family_type',
                'label' => Yii::t('backend', 'Relationship'),
                'value' => static fn ($row) => $familyTypes[$row->family_type] ?? null,
            ],
            'occupation.title:text:' . Yii::t('backend', 'Occupation'),
            'phone_number',
        ],
    ]) ?>

    <?= $this->render('_related', [
        'heading' => Yii::t('backend', 'Documents'),
        'models' => $model->applicantDocuments,
        'columns' => [
            [
                'label' => Yii::t('backend', 'Document'),
                'value' => static fn ($row) => $row->document?->title ?? $row->title,
            ],
            'quantity',
            [
                'label' => Yii::t('backend', 'File recorded'),
                'format' => 'boolean',
                'value' => static fn ($row): bool => $row->file_name !== null && $row->file_name !== '',
            ],
            [
                'label' => Yii::t('backend', 'Download'),
                'format' => 'raw',
                'value' => static fn ($row) => RegistrationDocuments::isManaged($row->file_name)
                    && Yii::$app->user->can('applicantDocument.view', ['model' => $row])
                    ? Html::a(Yii::t('backend', 'Download'), ['/registration-document/download', 'id' => $row->id])
                    : null,
            ],
        ],
    ]) ?>

    <?= $this->render('_related', [
        'heading' => Yii::t('backend', 'Grades'),
        'models' => $model->applicantGrades,
        'columns' => [
            'semester.title:text:' . Yii::t('backend', 'Semester'),
            [
                'label' => Yii::t('backend', 'Course'),
                'value' => static fn ($row) => $row->course?->title ?? $row->title,
            ],
            'grade',
        ],
    ]) ?>
</div>
