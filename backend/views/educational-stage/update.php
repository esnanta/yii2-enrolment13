<?php

$this->title = Yii::t('backend', 'Update {modelClass}', ['modelClass' => Yii::t('backend', 'Educational Stage')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Educational Stage'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?= $this->render('_form', ['model' => $model]) ?>
