<?php

use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = Yii::t('backend', 'Transportation');
$this->params['breadcrumbs'][] = $this->title;
?>
<h1><?= Html::encode($this->title) ?></h1>

<?php if (Yii::$app->user->can('transportation.create')): ?>
    <p><?= Html::a(Yii::t('backend', 'Create'), ['create'], ['class' => 'btn btn-primary']) ?></p>
<?php endif ?>

<?= $this->render('_search', ['model' => $searchModel]) ?>

<div class="table-responsive">
<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        'id',
        'title',
        [
            'class' => ActionColumn::class,
            'template' => '{view} {update}',
            'visibleButtons' => [
                'view' => static fn ($model): bool => Yii::$app->user->can('transportation.view', ['model' => $model]),
                'update' => static fn ($model): bool => Yii::$app->user->can('transportation.update', ['model' => $model]),
            ],
        ],
    ],
]) ?>
</div>
