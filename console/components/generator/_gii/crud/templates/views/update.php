<?php

echo "<?php\n";
?>

use yii\helpers\Html;

$this->title = Yii::t('backend', 'Update record');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', <?= var_export($title, true) ?>), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<h1><?= '<?= Html::encode($this->title) ?>' ?></h1>
<?= '<?= $this->render(\'_form\', [\'model\' => $model]) ?>' . "\n" ?>
