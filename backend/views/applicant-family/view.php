<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var common\models\ApplicantFamily $model
 */

$this->title = $model->title ?? (string) $model->getPrimaryKey();
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicant Families'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="applicant-family-view">
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center">
            <?php if (Yii::$app->user->can('applicantFamily.index')): ?>
                <?= Html::a(Yii::t('yii', 'Back'), ['index'], ['class' => 'btn btn-secondary mr-2 my-1']) ?>
            <?php endif; ?>
            <?php if (!$model->applicant?->isFinalized() && Yii::$app->user->can('applicantFamily.update', ['model' => $model])): ?>
                <?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], [
                    'class' => 'btn btn-primary mr-2 my-1',
                ]) ?>
            <?php endif; ?>
            <?php if (!$model->applicant?->isFinalized() && Yii::$app->user->can('applicantFamily.delete', ['model' => $model])): ?>
                <?= Html::beginForm(['delete', 'id' => $model->id], 'post', ['class' => 'd-inline-flex my-1']) ?>
                <?= Html::hiddenInput('expectedVersion', (string) $model->verlock) ?>
                <?= Html::submitButton(Yii::t('backend', 'Delete'), [
                    'class' => 'btn btn-danger',
                    'data-confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                ]) ?>
                <?= Html::endForm() ?>
            <?php endif; ?>
        </div>
        <div class="card-body table-responsive">
            <?= DetailView::widget([
                'model' => $model,
                'options' => ['class' => 'table table-striped table-bordered detail-view enrolment-crud-detail'],
                'attributes' => [
                    [
                        'attribute' => 'office_id',
                        'value' => $model->office?->title,
                    ],
                    [
                        'attribute' => 'applicant_id',
                        'value' => $model->applicant?->title,
                    ],
                    [
                        'attribute' => 'event_id',
                        'value' => $model->event?->title,
                    ],
                    [
                        'attribute' => 'family_type',
                        'value' => ([1 => \Yii::t('backend', 'Father'), 2 => \Yii::t('backend', 'Mother'), 3 => \Yii::t('backend', 'Guardian')])[$model->family_type] ?? null,
                    ],
                    'title',
                    'identity_number',
                    'birth_place',
                    'date_birth:datetime',
                    [
                        'attribute' => 'religion_id',
                        'value' => $model->religion?->title,
                    ],
                    [
                        'attribute' => 'educational_stage_id',
                        'value' => $model->educationalStage?->title,
                    ],
                    [
                        'attribute' => 'occupation_id',
                        'value' => $model->occupation?->title,
                    ],
                    [
                        'attribute' => 'income_id',
                        'value' => $model->income?->title,
                    ],
                    'phone_number',
                    'citizenship_status:integer',
                    'address_street',
                    'address_village',
                    'address_sub_district',
                    'address_city',
                    'address_province',
                    'description:ntext',
                ],
            ]) ?>
        </div>
    </div>
</div>
