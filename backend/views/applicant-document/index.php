<?php

// @generator-preserve: retains project-specific Applicant behavior.

use yii\helpers\Html;
use rmrevin\yii\fontawesome\FAS;
use yii\grid\GridView;

/**
 * @var yii\web\View $this
 * @var backend\models\search\ApplicantDocumentSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var array $options
 */

$this->title = Yii::t('backend', 'Applicant Documents');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-document-index">
    <div class="card">
        <div class="card-header">
            <?php if (Yii::$app->user->can('applicantDocument.create')): ?>            <?php echo Html::a(FAS::icon('user-plus').' '.Yii::t('backend', 'Add New {modelClass}', ['modelClass' => Yii::t('backend', 'Applicant Document')]), ['create'], ['class' => 'btn btn-success']); ?>
            <?php endif; ?>        </div>

        <div class="card-body p-0">
                <details class="p-3" <?php echo Yii::$app->request->get($searchModel->formName()) !== null ? 'open' : '' ?>>
                <summary><?php echo \yii\helpers\Html::encode(Yii::t('backend', 'Search')) ?></summary>
                <?php echo $this->render('_search', ['model' => $searchModel, 'options' => $options ?? []]); ?>
            </details>

            <?php echo GridView::widget([
                'layout' => "{items}\n<div class=\"p-2\">{pager}</div>",
                'options' => [
                    'class' => ['gridview', 'w-100'],
                ],
                'tableOptions' => [
                    'class' => ['table', 'table-striped', 'table-bordered', 'mb-0', 'table-sm', 'w-100', 'text-wrap', 'text-break'],
                    'style' => 'table-layout: fixed;',
                ],
                'dataProvider' => $dataProvider,
                'columns' => [
                    [
                        'class' => 'yii\grid\SerialColumn',
                        'options' => ['style' => 'width: 6%;'],
                    ],

                    [
    'attribute' => 'applicant_id',
],
                    [
    'attribute' => 'document_id',
],
                    [
    'attribute' => 'title',
],
                    [
    'attribute' => 'quantity',
],
                    [
    'attribute' => 'document_status',
],

                    [
                        'class' => \common\widgets\ActionColumn::class,
                        'contentOptions' => ['class' => 'text-nowrap'],
                        'buttons' => [
                            'delete' => static fn ($url, $model) => Html::a(
                                FAS::icon('trash', ['aria' => ['hidden' => true], 'class' => ['fa-fw']]),
                                $url,
                                [
                                    'class' => ['btn', 'btn-danger', 'btn-xs', 'text-wrap', 'text-break', 'mw-100', 'mb-1'],
                                    'title' => Yii::t('yii', 'Delete'),
                                    'aria-label' => Yii::t('yii', 'Delete'),
                                    'data-pjax' => '0',
                                    'data-method' => 'post',
                                    'data-confirm' => Yii::t('yii', 'Are you sure you want to delete this item?'),
                                    'data-params' => ['expectedVersion' => $model->verlock],
                                ]
                            ),
                        ],
                        'visibleButtons' => [
                            'view' => static fn ($model) => Yii::$app->user->can('applicantDocument.view', ['model' => $model]),
                            'update' => static fn ($model) => !$model->applicant?->isFinalized() && Yii::$app->user->can('applicantDocument.update', ['model' => $model]),
                            'delete' => static fn ($model) => !$model->applicant?->isFinalized() && Yii::$app->user->can('applicantDocument.delete', ['model' => $model]),
                        ],
                        'options' => ['style' => 'width: 12%;'],
                    ],
                ],
            ]); ?>

        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
    </div>

</div>
