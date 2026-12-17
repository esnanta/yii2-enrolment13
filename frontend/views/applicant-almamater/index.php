<?php

use common\widgets\ActionColumn;
use yii\bootstrap4\LinkPager;
use yii\grid\GridView;
use yii\grid\SerialColumn;
use yii\helpers\Url;

$this->title = Yii::t('frontend', 'Almamater');
$this->params['breadcrumbs'] = [$this->title];
?>
<?= $this->render('/registration/_context', $context) ?>
<?php $this->beginContent('@frontend/views/registration/_gridCard.php', compact('applicant', 'editable', 'dataProvider')); ?>
<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'layout' => '<div class="table-responsive">{items}</div>{pager}',
    'pager' => ['class' => LinkPager::class, 'maxButtonCount' => 5, 'options' => ['class' => 'p-2']],
    'options' => ['class' => 'grid-view enrolment-crud-grid'],
    'tableOptions' => ['class' => 'table table-striped table-bordered table-sm'],
    'emptyText' => Yii::t('frontend', 'No data yet.'),
    'columns' => [
        ['class' => SerialColumn::class],
        [
            'attribute' => 'educational_stage_id',
            'label' => Yii::t('frontend', 'Education level'),
            'value' => static fn ($row) => $options['educational_stage_id'][$row->educational_stage_id] ?? null,
        ],
        ['attribute' => 'title', 'label' => Yii::t('frontend', 'School name')],
        [
            'attribute' => 'date_graduation',
            'label' => Yii::t('frontend', 'Graduation date'),
            'format' => 'date',
            'headerOptions' => ['class' => 'd-none d-sm-table-cell'],
            'contentOptions' => ['class' => 'd-none d-sm-table-cell'],
        ],
        [
            'class' => ActionColumn::class,
            'header' => Yii::t('frontend', 'Actions'),
            'template' => '{view} {update}',
            'contentOptions' => ['class' => 'text-nowrap'],
            'urlCreator' => static fn ($action, $row) => Url::to([
                $action, 'id' => $applicant->id, 'detailId' => $row->id,
            ]),
            'visibleButtons' => [
                'update' => $editable,
            ],
        ],
    ],
]) ?>
<?php $this->endContent(); ?>
