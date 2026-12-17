<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var common\models\ApplicantAlmamater $model
 */

$this->title = $model->title ?? (string) $model->getPrimaryKey();
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicant Almamaters'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="applicant-almamater-view">
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center">
            <?php if (Yii::$app->user->can('applicantAlmamater.index')): ?>
                <?= Html::a(Yii::t('yii', 'Back'), ['index'], ['class' => 'btn btn-secondary mr-2 my-1']) ?>
            <?php endif; ?>
            <?php if (!$model->applicant?->isFinalized() && Yii::$app->user->can('applicantAlmamater.update', ['model' => $model])): ?>
                <?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], [
                    'class' => 'btn btn-primary mr-2 my-1',
                ]) ?>
            <?php endif; ?>
            <?php if (!$model->applicant?->isFinalized() && Yii::$app->user->can('applicantAlmamater.delete', ['model' => $model])): ?>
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
                    'title',
                    'national_school_principal_number',
                    'national_registration_number',
                    'school_registration_number',
                    [
                        'attribute' => 'educational_stage_id',
                        'value' => $model->educationalStage?->title,
                    ],
                    'school_status:integer',
                    'phone_number',
                    'date_graduation:datetime',
                    'study_time_length:integer',
                    'tuition_payer:integer',
                    'certificate_serial_number',
                    'examination_serial_number',
                    'examination_card_number',
                    'address_street:ntext',
                    'address_village:ntext',
                    'address_sub_district:ntext',
                    'address_city:ntext',
                    'address_province:ntext',
                    [
                        'attribute' => 'residence_id',
                        'value' => $model->residence?->title,
                    ],
                    'distance:integer',
                    [
                        'attribute' => 'transportation_id',
                        'value' => $model->transportation?->title,
                    ],
                    'description:ntext',
                ],
            ]) ?>
        </div>
    </div>
</div>
