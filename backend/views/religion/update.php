<?php

$this->title = Yii::t('backend', 'Update {modelClass}', ['modelClass' => Yii::t('backend', 'Religion')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Religion'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?= $this->render('_form', ['model' => $model]) ?>
