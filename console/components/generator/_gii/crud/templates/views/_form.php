<?php

echo "<?php\n";
?>

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

?>
<div class="card card-body">
    <?php echo '<?php $form = ActiveForm::begin(); ?>' . "\n"; ?>
    <?php echo '<?php if (!$model->isNewRecord): ?>' . "\n"; ?>
        <?= '<?= Html::hiddenInput(\'expectedVersion\', (string) $model->verlock) ?>' . "\n" ?>
    <?php echo '<?php endif ?>' . "\n"; ?>
<?php foreach ($fields as $field => $column): ?>
<?php $input = match ($field) {
    'description' => "textarea(['rows' => 4])",
    'quantity', 'sequence' => "input('number', ['step' => 1])",
    default => 'textInput([\'maxlength\' => true])',
}; ?>
    <?= '<?= $form->field($model, ' . var_export($field, true) . ')->' . $input . ' ?>' . "\n" ?>
<?php endforeach ?>
    <div class="form-group">
        <?= '<?= Html::submitButton(Yii::t(\'backend\', \'Save\'), [\'class\' => \'btn btn-primary\']) ?>' . "\n" ?>
        <?= '<?= Html::a(Yii::t(\'backend\', \'Cancel\'), [\'index\'], [\'class\' => \'btn btn-secondary\']) ?>' . "\n" ?>
    </div>
    <?php echo '<?php ActiveForm::end(); ?>' . "\n"; ?>
</div>
