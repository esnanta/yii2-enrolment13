<?php

echo "<?php\n";
?>

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->title ?: (string) $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', <?= var_export($title, true) ?>), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<h1><?= '<?= Html::encode($this->title) ?>' ?></h1>

<?= "<?php if (Yii::\$app->user->can('$permission.update', ['model' => \$model])): ?>\n" ?>
    <p><?= '<?= Html::a(Yii::t(\'backend\', \'Update\'), [\'update\', \'id\' => $model->id], [\'class\' => \'btn btn-primary\']) ?>' ?></p>
<?= '<?php endif ?>' . "\n" ?>

<?= "<?php if (Yii::\$app->user->can('$permission.delete', ['model' => \$model])): ?>\n" ?>
    <?= '<?= Html::beginForm([\'delete\', \'id\' => $model->id], \'post\') ?>' . "\n" ?>
    <?= '<?= Html::hiddenInput(\'expectedVersion\', (string) $model->verlock) ?>' . "\n" ?>
    <?= '<?= Html::submitButton(Yii::t(\'backend\', \'Delete\'), [\'class\' => \'btn btn-danger\', \'data-confirm\' => Yii::t(\'backend\', \'Delete this record?\')]) ?>' . "\n" ?>
    <?= '<?= Html::endForm() ?>' . "\n" ?>
<?= '<?php endif ?>' . "\n" ?>

<?= '<?= DetailView::widget([' . "\n" ?>
    'model' => $model,
    'attributes' => [
        'id',
<?php foreach ($fields as $field => $column): ?>
        <?= var_export($field, true) ?>,
<?php endforeach ?>
    ],
<?= ']) ?>' . "\n" ?>
