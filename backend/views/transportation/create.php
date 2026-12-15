<?php

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Transportation')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Transportation'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?= $this->render('_form', ['model' => $model]) ?>
