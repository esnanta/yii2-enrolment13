<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var common\models\Occupation $model
 */

$this->title = $model->title ?? (string) $model->getPrimaryKey();
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Occupations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="occupation-view">
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center">
            <?php if (Yii::$app->user->can('occupation.index')): ?>
                <?= Html::a(Yii::t('yii', 'Back'), ['index'], ['class' => 'btn btn-secondary mr-2 my-1']) ?>
            <?php endif; ?>
            <?php if (Yii::$app->user->can('occupation.update', ['model' => $model])): ?>
                <?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], [
                    'class' => 'btn btn-primary mr-2 my-1',
                ]) ?>
            <?php endif; ?>
            <?php if (Yii::$app->user->can('occupation.delete', ['model' => $model])): ?>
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
                    'title',
                    'sequence:integer',
                    'description:ntext',
                    'created_at:datetime',
                    [
                        'attribute' => 'created_by',
                        'value' => $model->createdBy?->username,
                    ],
                    'updated_at:datetime',
                    [
                        'attribute' => 'updated_by',
                        'value' => $model->updatedBy?->username,
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
