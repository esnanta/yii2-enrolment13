<?php

use yii\widgets\DetailView;

$this->title = $model->title ?: Yii::t('backend', 'Applicant #{id}', ['id' => $model->id]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicants'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= DetailView::widget([
    'model' => $model,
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
        'date_final:datetime',
        [
            'attribute' => 'approval_status',
            'label' => Yii::t('backend', 'Approval'),
            'value' => $statuses['approval'][$model->approval_status] ?? null,
        ],
        'date_approval:datetime',
        'approvedBy.username:text:' . Yii::t('backend', 'Decision by'),
    ],
]) ?>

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
