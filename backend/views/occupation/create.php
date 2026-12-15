<?php

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Occupation')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Occupation'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?= $this->render('_form', ['model' => $model]) ?>
