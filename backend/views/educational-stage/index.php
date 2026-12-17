<?php

use common\widgets\ActionColumn;
use rmrevin\yii\fontawesome\FAS;
use yii\grid\GridView;
use yii\grid\SerialColumn;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\search\EducationalStageSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = Yii::t('backend', 'Educational Stages');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="educational-stage-index">
    <div class="card">
        <div class="card-header">
            <?php if (Yii::$app->user->can('educationalStage.create')): ?>
                <?= Html::a(FAS::icon('plus') . ' ' . Yii::t('backend', 'Add New {modelClass}', ['modelClass' => Yii::t('backend', 'Educational Stage')]), ['create'], [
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
                'layout' => "<div class=\"table-responsive\">{items}</div>\n<div class=\"p-2\">{pager}</div>",
                'options' => ['class' => 'grid-view enrolment-crud-grid'],
                'tableOptions' => ['class' => 'table table-striped table-bordered table-sm'],
                'columns' => [
                    ['class' => SerialColumn::class],
                    'title',
                    [
                        'attribute' => 'sequence',
                        'format' => 'integer',
                        'filter' => Html::activeInput('number', $searchModel, 'sequence', ['class' => 'form-control', 'step' => '1']),
                    ],
                    [
                        'class' => ActionColumn::class,
                        'permissionPrefix' => 'educationalStage',
                        'versionAttribute' => 'verlock',
                        'versionField' => 'expectedVersion',
                        'contentOptions' => ['class' => 'text-nowrap'],
                    ],
                ],
            ]) ?>
        </div>
        <div class="card-footer">
            <?= getDataProviderSummary($dataProvider) ?>
        </div>
    </div>
</div>
