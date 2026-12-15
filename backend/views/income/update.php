<?php

$this->title = Yii::t('backend', 'Update {modelClass}', ['modelClass' => Yii::t('backend', 'Income')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Income'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?= $this->render('_form', ['model' => $model]) ?>
