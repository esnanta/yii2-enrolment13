<?php

use common\widgets\ActionColumn;
use yii\bootstrap4\LinkPager;
use yii\grid\GridView;
use yii\grid\SerialColumn;
use yii\helpers\Url;
use yii\helpers\Html;

$this->title = $options['course_id'][$courseId] ?? Yii::t('frontend', 'Grade');
$this->params['breadcrumbs'] = [$this->title];
?>
<?= $this->render('/registration/_context', $context) ?>
<?php $this->beginContent('@frontend/views/registration/_gridCard.php', compact('applicant', 'editable', 'dataProvider') + ['allowCreate' => false]); ?>
<?php if ($editable && $missing): ?>
    <div class="p-3">
        <?= Html::beginForm(['initialize', 'id' => $applicant->id, 'courseId' => $courseId], 'post', ['id' => 'registration-grade-initialize']) ?>
        <?= Html::hiddenInput('expectedVersion', (string) $applicant->verlock) ?>
        <?= Html::submitButton(Yii::t('frontend', 'Initialize grades'), ['class' => 'btn btn-outline-primary']) ?>
        <?= Html::endForm() ?>
    </div>
<?php endif; ?>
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
            'attribute' => 'semester_id',
            'label' => Yii::t('frontend', 'Semester'),
            'value' => static fn ($row) => $options['semester_id'][$row->semester_id] ?? null,
        ],
        [
            'attribute' => 'grade',
            'label' => Yii::t('frontend', 'Grade'),
            'format' => ['decimal', 2],
            'value' => static fn ($row) => $row->grade === null ? null : $row->grade,
            'contentOptions' => ['class' => 'text-nowrap'],
        ],
        [
            'visible' => $editable,
            'class' => ActionColumn::class,
            'header' => Yii::t('frontend', 'Actions'),
            'template' => '{update}',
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
