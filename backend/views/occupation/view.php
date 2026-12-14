<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->title ?: (string) $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Occupation'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<h1><?= Html::encode($this->title) ?></h1>

<?php if (Yii::$app->user->can('occupation.update', ['model' => $model])): ?>
    <p><?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?></p>
<?php endif ?>

<?php if (Yii::$app->user->can('occupation.delete', ['model' => $model])): ?>
    <?= Html::beginForm(['delete', 'id' => $model->id], 'post') ?>
    <?= Html::hiddenInput('expectedVersion', (string) $model->verlock) ?>
    <?= Html::submitButton(Yii::t('backend', 'Delete'), ['class' => 'btn btn-danger', 'data-confirm' => Yii::t('backend', 'Delete this record?')]) ?>
    <?= Html::endForm() ?>
<?php endif ?>

<?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id',
        'title',
        'sequence',
        'description',
    ],
]) ?>
