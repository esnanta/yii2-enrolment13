<?php

use common\models\RegistrationDocuments;
use common\widgets\ActionColumn;
use rmrevin\yii\fontawesome\FAS;
use yii\bootstrap4\LinkPager;
use yii\grid\GridView;
use yii\grid\SerialColumn;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('frontend', 'Document');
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
            'attribute' => 'document_id',
            'label' => Yii::t('frontend', 'Document type'),
            'value' => static fn ($row) => $options['document_id'][$row->document_id] ?? null,
        ],
        [
            'class' => ActionColumn::class,
            'header' => Yii::t('frontend', 'Actions'),
            'template' => '{view} {update} {download}',
            'contentOptions' => ['class' => 'text-nowrap'],
            'urlCreator' => static fn ($action, $row) => Url::to([
                $action, 'id' => $applicant->id, 'detailId' => $row->id,
            ]),
            'visibleButtons' => [
                'update' => $editable,
                'download' => static fn ($row) => RegistrationDocuments::isManaged($row->file_name),
            ],
            'buttons' => [
                'download' => static fn ($url) => Html::a(FAS::icon('download'), $url, [
                    'class' => 'btn btn-primary btn-xs',
                    'title' => Yii::t('frontend', 'Download'),
                    'aria-label' => Yii::t('frontend', 'Download'),
                ]),
            ],
        ],
    ],
]) ?>
<?php $this->endContent(); ?>
