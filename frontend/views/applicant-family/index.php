<?php

use common\widgets\ActionColumn;
use yii\bootstrap4\LinkPager;
use yii\grid\GridView;
use yii\grid\SerialColumn;
use yii\helpers\Url;

$this->title = Yii::t('frontend', 'Family');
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
            'attribute' => 'family_type',
            'label' => Yii::t('frontend', 'Family relationship'),
            'value' => static fn ($row) => $options['family_type'][$row->family_type] ?? null,
        ],
        ['attribute' => 'title', 'label' => Yii::t('frontend', 'Full name')],
        [
            'attribute' => 'date_birth',
            'label' => Yii::t('frontend', 'Date of birth'),
            'format' => 'date',
            'headerOptions' => ['class' => 'd-none d-sm-table-cell'],
            'contentOptions' => ['class' => 'd-none d-sm-table-cell'],
        ],
        [
            'attribute' => 'phone_number',
            'label' => Yii::t('frontend', 'Phone number'),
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
