<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var common\models\ApplicantGrade $model
 */

$this->title = $model->title ?? (string) $model->getPrimaryKey();
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicant Grades'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="applicant-grade-view">
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center">
            <?php if (Yii::$app->user->can('applicantGrade.index')): ?>
                <?= Html::a(Yii::t('yii', 'Back'), ['index'], ['class' => 'btn btn-secondary mr-2 my-1']) ?>
            <?php endif; ?>
            <?php if (!$model->applicant?->isFinalized() && Yii::$app->user->can('applicantGrade.update', ['model' => $model])): ?>
                <?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], [
                    'class' => 'btn btn-primary mr-2 my-1',
                ]) ?>
            <?php endif; ?>
            <?php if (!$model->applicant?->isFinalized() && Yii::$app->user->can('applicantGrade.delete', ['model' => $model])): ?>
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
                        'attribute' => 'course_id',
                        'value' => $model->course?->title,
                    ],
                    'title',
                    [
                        'attribute' => 'semester_id',
                        'value' => $model->semester?->title,
                    ],
                    [
                        'attribute' => 'grade',
                        'format' => ['decimal', 2],
                    ],
                    'description:ntext',
                ],
            ]) ?>
        </div>
    </div>
</div>
