<?php

echo "<?php\n";
?>

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

?>
<div class="card card-body">
    <?= '<?php $form = ActiveForm::begin([\'action\' => [\'index\'], \'method\' => \'get\']); ?>' . "\n" ?>
<?php foreach ($fields as $field => $column): ?>
<?php if ($field !== 'description'): ?>
    <?= '<?= $form->field($model, ' . var_export($field, true) . ')->textInput() ?>' . "\n" ?>
<?php endif ?>
<?php endforeach ?>
    <div class="form-group">
        <?= '<?= Html::submitButton(Yii::t(\'backend\', \'Search\'), [\'class\' => \'btn btn-primary\']) ?>' . "\n" ?>
        <?= '<?= Html::a(Yii::t(\'backend\', \'Reset\'), [\'index\'], [\'class\' => \'btn btn-secondary\']) ?>' . "\n" ?>
    </div>
    <?= '<?php ActiveForm::end(); ?>' . "\n" ?>
</div>
