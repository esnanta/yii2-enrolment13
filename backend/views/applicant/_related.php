<?php

use yii\data\ArrayDataProvider;
use yii\grid\GridView;
use yii\helpers\Html;

?>
<section class="card">
    <header class="card-header">
        <?= Html::tag('h2', Html::encode($heading), ['class' => 'card-title']) ?>
    </header>
    <div class="card-body p-0 table-responsive">
        <?= GridView::widget([
            'dataProvider' => new ArrayDataProvider(['allModels' => $models, 'pagination' => false]),
            'options' => ['class' => 'grid-view enrolment-crud-grid'],
            'tableOptions' => ['class' => 'table table-striped table-bordered table-sm'],
            'columns' => $columns,
            'layout' => '{items}',
            'emptyText' => Yii::t('backend', 'No records found.'),
        ]) ?>
    </div>
</section>
