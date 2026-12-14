<?php

echo "<?php\n";
?>

use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = Yii::t('backend', <?= var_export($title, true) ?>);
$this->params['breadcrumbs'][] = $this->title;
?>
<h1><?= '<?= Html::encode($this->title) ?>' ?></h1>

<?= "<?php if (Yii::\$app->user->can('$permission.create')): ?>\n" ?>
    <p><?= '<?= Html::a(Yii::t(\'backend\', \'Create\'), [\'create\'], [\'class\' => \'btn btn-primary\']) ?>' ?></p>
<?= '<?php endif ?>' . "\n" ?>

<?= '<?= $this->render(\'_search\', [\'model\' => $searchModel]) ?>' . "\n" ?>

<div class="table-responsive">
<?= '<?= GridView::widget([' . "\n" ?>
    'dataProvider' => $dataProvider,
    'columns' => [
        'id',
<?php foreach ($fields as $field => $column): ?>
<?php if ($field !== 'description'): ?>
        <?= var_export($field, true) ?>,
<?php endif ?>
<?php endforeach ?>
        [
            'class' => ActionColumn::class,
            'template' => '{view} {update}',
            'visibleButtons' => [
                'view' => static fn ($model): bool => Yii::$app->user->can('<?= $permission ?>.view', ['model' => $model]),
                'update' => static fn ($model): bool => Yii::$app->user->can('<?= $permission ?>.update', ['model' => $model]),
            ],
        ],
    ],
<?= ']) ?>' . "\n" ?>
</div>
