<?php

use yii\helpers\Html;

$this->title = Yii::t('backend', 'Create record');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Educational Stage'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<h1><?= Html::encode($this->title) ?></h1>
<?= $this->render('_form', ['model' => $model]) ?>
