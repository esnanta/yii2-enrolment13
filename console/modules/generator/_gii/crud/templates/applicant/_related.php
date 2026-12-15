<?php

use yii\data\ArrayDataProvider;
use yii\grid\GridView;
use yii\helpers\Html;

?>
<section class="card">
    <header class="card-header">
        <?= Html::tag('h2', Html::encode($heading), ['class' => 'card-title']) ?>
    </header>
    <div class="card-body table-responsive">
        <?= GridView::widget([
            'dataProvider' => new ArrayDataProvider(['allModels' => $models, 'pagination' => false]),
            'columns' => $columns,
            'layout' => '{items}',
            'emptyText' => Yii::t('backend', 'No records found.'),
        ]) ?>
    </div>
</section>
