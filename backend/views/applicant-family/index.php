<?php

use common\widgets\ActionColumn;
use kartik\select2\Select2;
use rmrevin\yii\fontawesome\FAS;
use yii\grid\GridView;
use yii\grid\SerialColumn;
use yii\helpers\Html;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 * @var backend\models\search\ApplicantFamilySearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var array $options
 */

$this->title = Yii::t('backend', 'Applicant Families');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="applicant-family-index">
    <div class="card">
        <div class="card-header">
            <?php if (Yii::$app->user->can('applicantFamily.create')): ?>
                <?= Html::a(FAS::icon('plus') . ' ' . Yii::t('backend', 'Add New {modelClass}', ['modelClass' => Yii::t('backend', 'Applicant Family')]), ['create'], [
                    'class' => 'btn btn-success',
                ]) ?>
            <?php endif; ?>
            <?= Html::a(Yii::t('backend', 'Reset'), ['index'], ['class' => 'btn btn-secondary']) ?>
        </div>

        <div class="card-body p-0">
            <?= $this->render('_search', ['model' => $searchModel, 'options' => $options]) ?>
            <?= Html::errorSummary($searchModel, ['class' => 'error-summary m-3']) ?>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'layout' => "<div class=\"table-responsive\">{items}</div>\n<div class=\"p-2\">{pager}</div>",
                'options' => ['class' => 'grid-view enrolment-crud-grid'],
                'tableOptions' => ['class' => 'table table-striped table-bordered table-sm'],
                'columns' => [
                    ['class' => SerialColumn::class],
                    [
                        'attribute' => 'applicant_id',
                        'value' => static fn (\common\models\ApplicantFamily $model) => $model->applicant?->title,
                        'filter' => Select2::widget([
                            'model' => $searchModel,
                            'attribute' => 'applicant_id',
                            'data' => $options['applicant_id'],
                            'options' => ['placeholder' => Yii::t('backend', 'Select an option')],
                            'pluginOptions' => [
                                'allowClear' => true,
                                'minimumInputLength' => 2,
                                'ajax' => [
                                    'url' => Url::to(['lookup', 'attribute' => 'applicant_id']),
                                    'dataType' => 'json',
                                    'delay' => 250,
                                ],
                            ],
                        ]),
                    ],
                    'title',
                    [
                        'attribute' => 'family_type',
                        'value' => static fn (\common\models\ApplicantFamily $model) => ([1 => \Yii::t('backend', 'Father'), 2 => \Yii::t('backend', 'Mother'), 3 => \Yii::t('backend', 'Guardian')])[$model->family_type] ?? null,
                        'filter' => [1 => \Yii::t('backend', 'Father'), 2 => \Yii::t('backend', 'Mother'), 3 => \Yii::t('backend', 'Guardian')],
                    ],
                    [
                        'attribute' => 'date_birth',
                        'format' => 'datetime',
                        'filter' => false,
                    ],
                    [
                        'class' => ActionColumn::class,
                        'permissionPrefix' => 'applicantFamily',
                        'versionAttribute' => 'verlock',
                        'versionField' => 'expectedVersion',
                        'contentOptions' => ['class' => 'text-nowrap'],
                        'visibleButtons' => [
                            'update' => static fn ($model): bool => !$model->applicant?->isFinalized()
                                && Yii::$app->user->can('applicantFamily.update', ['model' => $model]),
                            'delete' => static fn ($model): bool => !$model->applicant?->isFinalized()
                                && Yii::$app->user->can('applicantFamily.delete', ['model' => $model]),
                        ],
                    ],
                ],
            ]) ?>
        </div>
        <div class="card-footer">
            <?= getDataProviderSummary($dataProvider) ?>
        </div>
    </div>
</div>
